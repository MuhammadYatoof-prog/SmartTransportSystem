<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFuelEntriesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'date' => [
                'type' => 'DATE',
            ],
            'bus_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'bus_plate' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
            ],
            'quantity' => [
                'type' => 'DECIMAL',
                'constraint' => '8,2',
            ],
            'cost' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'odometer' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
            ],
            'efficiency' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
                'null' => true,
            ],
            'fuel_type' => [
                'type' => 'ENUM',
                'constraint' => ['diesel', 'petrol', 'cng', 'electric'],
                'default' => 'diesel',
            ],
            'station' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'attendant' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('bus_id');
        $this->forge->addKey('date');
        $this->forge->addForeignKey('bus_id', 'buses', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('fuel_entries');
    }

    public function down()
    {
        $this->forge->dropTable('fuel_entries');
    }
}
