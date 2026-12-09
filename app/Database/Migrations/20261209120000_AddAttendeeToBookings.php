<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Store the attendee entered on the booking form with the booking itself,
 * so e-tickets no longer depend on the customer's login session.
 */
class AddAttendeeToBookings extends Migration
{
    public function up()
    {
        $this->forge->addColumn('bookings', [
            'attendee_name'  => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'event_id'],
            'attendee_email' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'attendee_name'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('bookings', ['attendee_name', 'attendee_email']);
    }
}
