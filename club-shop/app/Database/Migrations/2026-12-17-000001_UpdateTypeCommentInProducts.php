<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateTypeCommentInProducts extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('products') && $this->db->fieldExists('type', 'products')) {
            $this->forge->modifyColumn('products', [
                'type' => [
                    'type'    => 'INT',
                    'null'    => true,
                    'default' => null,
                    'comment' => "0 - Product\n1 - Activity\n2 - Sample Kit",
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('products') && $this->db->fieldExists('type', 'products')) {
            $this->forge->modifyColumn('products', [
                'type' => [
                    'type'    => 'INT',
                    'null'    => true,
                    'default' => null,
                    'comment' => "0 - Product\n1 - Activity",
                ],
            ]);
        }
    }
}

