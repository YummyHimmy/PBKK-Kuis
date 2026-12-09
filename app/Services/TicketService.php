<?php

namespace App\Services;

use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\ETicketModel;
use App\Models\TicketCategoryModel;

class TicketService
{
    private BookingItemModel $items;
    private ETicketModel $tickets;
    private TicketCategoryModel $ticketCategories;

    public function __construct()
    {
        $this->items           = new BookingItemModel();
        $this->tickets         = new ETicketModel();
        $this->ticketCategories = new TicketCategoryModel();
    }

    /**
     * Issue e-tickets for all items in a paid booking, moving reserved -> sold.
     * Idempotent: skips items that already have tickets.
     */
    public function issueForBooking(int $bookingId): void
    {
        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            // Attendee as entered on the booking form; older bookings fall back to the customer.
            $booking  = (new BookingModel())->withRelations()->where('bookings.id', $bookingId)->first();
            $attendee = [
                'name'  => $booking['attendee_name'] ?: ($booking['customer_name'] ?? 'Peserta'),
                'email' => $booking['attendee_email'] ?: ($booking['customer_email'] ?? null),
            ];

            $items = $this->items->where('booking_id', $bookingId)->findAll();
            foreach ($items as $item) {
                $exists = $this->tickets->where('booking_item_id', $item['id'])->first();
                if ($exists) {
                    continue;
                }

                for ($i = 0; $i < $item['quantity']; $i++) {
                    $this->tickets->insert([
                        'booking_item_id' => $item['id'],
                        'ticket_code'     => 'TKT-' . strtoupper(bin2hex(random_bytes(4))),
                        'attendee_name'   => $attendee['name'],
                        'attendee_email'  => $attendee['email'],
                        'qr_token'        => bin2hex(random_bytes(32)),
                        'status'          => 'valid',
                        'issued_at'       => date('Y-m-d H:i:s'),
                        'created_at'      => date('Y-m-d H:i:s'),
                    ]);
                }

                $category = $this->ticketCategories->find($item['ticket_category_id']);
                if ($category) {
                    $this->ticketCategories->update($category['id'], [
                        'reserved_qty' => max(0, $category['reserved_qty'] - $item['quantity']),
                        'sold_qty'     => $category['sold_qty'] + $item['quantity'],
                    ]);
                }
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Ticket issuance failed: ' . $e->getMessage());
        }
    }
}