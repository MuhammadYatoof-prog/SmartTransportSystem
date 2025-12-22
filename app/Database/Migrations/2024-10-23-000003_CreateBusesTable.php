<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBusesTable extends Migration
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
            'plate_number' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'unique' => true,
            ],
            'model' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'capacity' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'year' => [
                'type' => 'INT',
                'constraint' => 4,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['active', 'inactive', 'maintenance'],
                'default' => 'active',
            ],
            'fuel_type' => [
                'type' => 'ENUM',
                'constraint' => ['diesel', 'petrol', 'cng', 'electric'],
                'default' => 'diesel',
            ],
            'assigned_route' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],
            'assigned_driver' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'last_maintenance' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'next_maintenance' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'mileage' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'fuel_efficiency' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],
            'condition' => [
                'type' => 'ENUM',
                'constraint' => ['excellent', 'good', 'fair', 'needs repair'],
                'default' => 'good',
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
        $this->forge->addUniqueKey('plate_number');
        $this->forge->createTable('buses');
    }

    public function down()
    {
        $this->forge->dropTable('buses');
    }
}
