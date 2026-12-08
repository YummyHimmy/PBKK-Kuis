<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TiketinSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Roles
        $roles = [
            ['role_name' => 'admin', 'description' => 'Super Admin', 'created_at' => $now, 'updated_at' => $now],
            ['role_name' => 'organizer', 'description' => 'Event Organizer', 'created_at' => $now, 'updated_at' => $now],
            ['role_name' => 'officer', 'description' => 'Ticket Officer', 'created_at' => $now, 'updated_at' => $now],
            ['role_name' => 'customer', 'description' => 'Customer', 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('roles')->insertBatch($roles);

        $roleId = fn(string $name) => (int) $this->db->table('roles')->where('role_name', $name)->get()->getRow()->id;

        // Users
        $users = [
            ['role_id' => $roleId('admin'), 'name' => 'Administrator', 'email' => 'admin@tiketin.com', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'phone' => '08123', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['role_id' => $roleId('organizer'), 'name' => 'Org Nusantara', 'email' => 'organizer@tiketin.com', 'password' => password_hash('org123', PASSWORD_DEFAULT), 'phone' => '08124', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['role_id' => $roleId('officer'), 'name' => 'Petugas Satu', 'email' => 'officer@tiketin.com', 'password' => password_hash('officer123', PASSWORD_DEFAULT), 'phone' => '08125', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['role_id' => $roleId('customer'), 'name' => 'Budi Customer', 'email' => 'customer@tiketin.com', 'password' => password_hash('customer123', PASSWORD_DEFAULT), 'phone' => '08126', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('users')->insertBatch($users);
        $orgId = (int) $this->db->table('users')->where('email', 'organizer@tiketin.com')->get()->getRow()->id;
        $officerId = (int) $this->db->table('users')->where('email', 'officer@tiketin.com')->get()->getRow()->id;

        // Event categories
        $cats = [
            ['category_name' => 'Seminar & Workshop', 'description' => 'Seminar dan workshop', 'created_at' => $now, 'updated_at' => $now],
            ['category_name' => 'Konser & Pertunjukan', 'description' => 'Konser dan pertunjukan', 'created_at' => $now, 'updated_at' => $now],
            ['category_name' => 'Pendidikan', 'description' => 'Kegiatan pendidikan', 'created_at' => $now, 'updated_at' => $now],
            ['category_name' => 'Festival & Pameran', 'description' => 'Festival dan pameran', 'created_at' => $now, 'updated_at' => $now],
            ['category_name' => 'Komunitas', 'description' => 'Kegiatan komunitas', 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('event_categories')->insertBatch($cats);
        $catId = fn(int $i) => (int) $this->db->table('event_categories')->orderBy('id', 'ASC')->get()->getResultArray()[$i]['id'];

        $eventDate = date('Y-m-d', strtotime('+30 days'));
        $events = [
            ['organizer_id' => $orgId, 'category_id' => $catId(0), 'event_name' => 'Seminar Teknologi 2026', 'slug' => 'seminar-teknologi-2026', 'description' => 'Seminar teknologi terbaru bersama praktisi industri.', 'poster' => null, 'event_date' => $eventDate, 'start_time' => '09:00:00', 'end_time' => '17:00:00', 'venue' => 'Jakarta Convention Center', 'address' => 'Jl. Jend. Sudirman, Jakarta', 'status' => 'published', 'created_at' => $now, 'updated_at' => $now],
            ['organizer_id' => $orgId, 'category_id' => $catId(1), 'event_name' => 'Konser Musik Akbar', 'slug' => 'konser-musik-akbar', 'description' => 'Konser musik tahunan dengan bintang tamu.', 'poster' => null, 'event_date' => $eventDate, 'start_time' => '19:00:00', 'end_time' => '22:00:00', 'venue' => 'Istora Senayan', 'address' => 'Jl. Asia Afrika, Jakarta', 'status' => 'published', 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('events')->insertBatch($events);
        $allEvents = $this->db->table('events')->orderBy('id', 'ASC')->get()->getResultArray();
        $ev1 = (int) $allEvents[0]['id'];
        $ev2 = (int) $allEvents[1]['id'];

        // Ticket categories
        $tickets = [
            ['event_id' => $ev1, 'ticket_name' => 'Early Bird', 'price' => 100000, 'quota' => 50, 'reserved_qty' => 0, 'sold_qty' => 0, 'max_per_order' => 5, 'sale_start' => $now, 'sale_end' => null, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['event_id' => $ev1, 'ticket_name' => 'Regular', 'price' => 150000, 'quota' => 100, 'reserved_qty' => 0, 'sold_qty' => 0, 'max_per_order' => 10, 'sale_start' => $now, 'sale_end' => null, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['event_id' => $ev1, 'ticket_name' => 'VIP', 'price' => 250000, 'quota' => 20, 'reserved_qty' => 0, 'sold_qty' => 0, 'max_per_order' => 2, 'sale_start' => $now, 'sale_end' => null, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['event_id' => $ev2, 'ticket_name' => 'Regular', 'price' => 200000, 'quota' => 200, 'reserved_qty' => 0, 'sold_qty' => 0, 'max_per_order' => 10, 'sale_start' => $now, 'sale_end' => null, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['event_id' => $ev2, 'ticket_name' => 'VIP', 'price' => 500000, 'quota' => 30, 'reserved_qty' => 0, 'sold_qty' => 0, 'max_per_order' => 4, 'sale_start' => $now, 'sale_end' => null, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('ticket_categories')->insertBatch($tickets);

        // Assign officer to events
        $this->db->table('event_officers')->insertBatch([
            ['event_id' => $ev1, 'officer_id' => $officerId, 'assigned_at' => $now],
            ['event_id' => $ev2, 'officer_id' => $officerId, 'assigned_at' => $now],
        ]);
    }
}