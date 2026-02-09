<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model{
	protected $table = 'users';
	protected $primaryKey = 'id';

	protected $allowedFields = [
		'name',
		'email',
		'password',
		'role'
	];

	protected $useTimestamps = true;

	protected $validationRules = [
		'name' => 'required|min_length[3]',
		'email' => 'required|valid_email|is_unique[users.email,id,{id}]',
		'password' => 'required|min_length[6]'
	];

	protected $validationMessages = [];
}
