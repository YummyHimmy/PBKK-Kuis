<?php

namespace App\Services;

use App\Models\BookingModel;
use App\Models\BookingItemModel;
use App\Models\TicketCategoryModel;
use App\Models\EventModel;
use App\Models\ActivityLogModel;

class BookingService
{
    private BookingModel $bookings;
    private BookingItemModel $items;
    private TicketCategoryModel $tickets;

    public function __construct()
    {
        $this->bookings = new BookingModel();
        $this->items    = new BookingItemModel();
        $this->tickets  = new TicketCategoryModel();
    }

    /**
     * Create a booking and reserve stock atomically.
     *
     * @param array $data user_id, event_id, ticket_category_id, quantity, attendee_name, attendee_email
     * @return array{0: bool, 1: array|string}
     */
    public function create(array $data): array
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $ticket = $this->tickets->find((int) $data['ticket_category_id']);
            // The ticket category must be active and belong to the event being booked.
            if (!$ticket || $ticket['status'] !== 'active' || (int) $ticket['event_id'] !== (int) $data['event_id']) {
                $db->transRollback();
                return [false, 'Kategori tiket tidak tersedia.'];
            }

            // Only published events can be booked (FR-016).
            $event = (new EventModel())->find((int) $data['event_id']);
            if (!$event || $event['status'] !== 'published') {
                $db->transRollback();
                return [false, 'Acara ini tidak tersedia untuk dipesan.'];
            }

            // Tickets can only be bought within their sales period (FR-021).
            $now = date('Y-m-d H:i:s');
            if (!empty($ticket['sale_start']) && $now < $ticket['sale_start']) {
                $db->transRollback();
                return [false, 'Penjualan tiket ' . $ticket['ticket_name'] . ' belum dimulai (mulai ' . date('d M Y H:i', strtotime($ticket['sale_start'])) . ').'];
            }
            if (!empty($ticket['sale_end']) && $now > $ticket['sale_end']) {
                $db->transRollback();
                return [false, 'Penjualan tiket ' . $ticket['ticket_name'] . ' sudah berakhir.'];
            }

            $qty = (int) $data['quantity'];
            if ($qty < 1 || $qty > $ticket['max_per_order']) {
                $db->transRollback();
                return [false, 'Jumlah tiket melebihi batas pembelian (maks ' . $ticket['max_per_order'] . ').'];
            }

            // Lock the row to prevent overselling.
            $locked = $db->query(
                'SELECT * FROM ticket_categories WHERE id = ? FOR UPDATE',
                [$ticket['id']]
            )->getRowArray();

            $available = $locked['quota'] - $locked['reserved_qty'] - $locked['sold_qty'];
            if ($available < $qty) {
                $db->transRollback();
                return [false, 'Stok tiket tidak mencukupi. Tersisa ' . max(0, $available) . ' tiket.'];
            }

            $subtotal  = $locked['price'] * $qty;
            $adminFee  = 5000;
            $total     = $subtotal + $adminFee;
            $code      = 'BK-' . strtoupper(bin2hex(random_bytes(4)));
            $expiredAt = date('Y-m-d H:i:s', time() + 15 * 60);

            $this->bookings->insert([
                'booking_code' => $code,
                'user_id'      => $data['user_id'],
                'event_id'     => $data['event_id'],
                'attendee_name'  => $data['attendee_name'],
                'attendee_email' => $data['attendee_email'],
                'booking_date' => date('Y-m-d H:i:s'),
                'subtotal'     => $subtotal,
                'admin_fee'    => $adminFee,
                'discount'     => 0,
                'total_amount' => $total,
                'status'       => 'pending',
                'expired_at'   => $expiredAt,
            ]);
            $bookingId = $this->bookings->getInsertID();

            $this->items->insert([
                'booking_id'         => $bookingId,
                'ticket_category_id' => $locked['id'],
                'quantity'           => $qty,
                'unit_price'         => $locked['price'],
                'subtotal'           => $subtotal,
                'created_at'         => date('Y-m-d H:i:s'),
            ]);
            $itemId = $this->items->getInsertID();

            $this->tickets->update($locked['id'], ['reserved_qty' => $locked['reserved_qty'] + $qty]);

            $db->transCommit();

            (new ActivityLogModel())->insert([
                'user_id'     => $data['user_id'],
                'activity'    => 'booking_create',
                'description' => 'Booking ' . $code,
                'ip_address'  => service('request')->getIPAddress(),
                'created_at'  => date('Y-m-d H:i:s'),
            ]);

            return [true, ['booking_id' => $bookingId, 'booking_item_id' => $itemId, 'booking_code' => $code]];
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Booking failed: ' . $e->getMessage());
            return [false, 'Terjadi kesalahan saat membuat booking.'];
        }
    }

    public function cancelExpired(): int
    {
        $db = \Config\Database::connect();
        $count = 0;
        $expired = $this->bookings
            ->where('status', 'pending')
            ->where('expired_at <', date('Y-m-d H:i:s'))
            ->findAll();

        foreach ($expired as $booking) {
            $db->transBegin();
            try {
                // Re-check the booking under a row lock so two requests running
                // at the same time never release the same stock twice.
                $current = $db->query(
                    'SELECT status FROM bookings WHERE id = ? FOR UPDATE',
                    [$booking['id']]
                )->getRowArray();
                if (!$current || $current['status'] !== 'pending') {
                    $db->transRollback();
                    continue;
                }

                $items = $this->items->where('booking_id', $booking['id'])->findAll();
                foreach ($items as $item) {
                    $ticket = $db->query(
                        'SELECT * FROM ticket_categories WHERE id = ? FOR UPDATE',
                        [$item['ticket_category_id']]
                    )->getRowArray();
                    if ($ticket) {
                        $this->tickets->update($ticket['id'], [
                            'reserved_qty' => max(0, $ticket['reserved_qty'] - $item['quantity']),
                        ]);
                    }
                }
                $this->bookings->update($booking['id'], ['status' => 'expired']);
                $db->transCommit();
                $count++;
            } catch (\Throwable $e) {
                $db->transRollback();
                log_message('error', 'Cancel expired booking failed: ' . $e->getMessage());
            }
        }
        return $count;
    }
}