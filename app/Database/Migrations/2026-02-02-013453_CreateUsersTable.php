<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
		'id' => [
			'type' => 'INT',
			'constraint' => 11,
			'auto_increment' => true,
			'unsigned' => true
		],
		'name' => [
			'type' => 'VARCHAR',
			'constraint' => 150,
		],
		'email' => [
			'type' => 'VARCHAR',
			'unique' => true,
			'constraint' => 150
		],
		'password' => [
			'type' => 'VARCHAR',
			'constraint' => 255,
		],
		'created_at' => [
			'type' => 'DATETIME',
			'null' => true
		],
		'updated_at' => [
			'type' => 'DATETIME',
			'null' => true
		],
	]);

	$this->forge->addKey('id', true);
	$this->forge->createTable('users');
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}
