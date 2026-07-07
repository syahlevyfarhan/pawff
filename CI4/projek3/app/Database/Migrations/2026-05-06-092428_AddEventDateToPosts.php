<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEventDateToPosts extends Migration
{
    public function up()
    {
        $this->forge->addColumn('posts', [
            'tanggal_acara' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('posts', 'tanggal_acara');
    }
}