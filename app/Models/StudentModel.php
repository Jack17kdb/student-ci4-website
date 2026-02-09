<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model{
	protected $table = 'students';
	protected $primaryKey = 'id';

	protected $allowedFields = [
		'name',
		'email',
		'age',
		'course'
	];

	protected $validationRules = [
		'id' => 'permit_empty|is_natural_no_zero',
		'name' => 'required|min_length[3]|max_length[150]',
		'email' => 'required|valid_email|is_unique[students.email,id,{id}]',
		'course' => 'required|min_length[2]|max_length[150]'
	];

	protected $validationMessages = [
		'email' => [
			'is_unique' => 'This email is already registered.'
		]
	];

	protected $useTimestamps = true;
}
