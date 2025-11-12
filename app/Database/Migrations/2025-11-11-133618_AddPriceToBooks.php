<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPriceToBooks extends Migration
{
    public function up()
    {
        $fields = [
            'price' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'author', // optional
            ]
        ];

        $this->forge->addColumn('books', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('books', ['price']);
    }
}
