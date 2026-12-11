<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddArticleFieldsToNewsTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('news', [
            'category_id' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => true,
            ],
            'image' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'default' => 'draft',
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
    }

    public function down()
    {
        $this->forge->dropColumn('news', [
            'category_id',
            'image',
            'status',
            'created_at',
            'updated_at',
        ]);
    }
}
