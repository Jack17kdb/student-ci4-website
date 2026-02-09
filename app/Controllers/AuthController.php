<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AuthController extends Controller{
	protected $userModel;

	public function __construct(){
		$this->userModel = new UserModel();
	}

	public function login(){
		return view('/auth/login');
	}

	public function register(){
		return view('/auth/register');
	}

	public function registerPost(){
		$data = $this->request->getPost();

		$data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

		if(!$this->userModel->insert($data)){
			return redirect()
				->back()
				->withInput()
				->with('errors', $this->userModel->errors());
		}

		return redirect()
			->to('/login')
			->with('success', 'User registered successfully. Please Login');
	}

	public function loginPost(){
		$email = $this->request->getPost('email');
		$password = $this->request->getPost('password');

		$user = $this->userModel->where('email', $email)->first();

		if(!$user || !password_verify($password, $user['password'])){
			return redirect()
				->back()
				->with('errors', 'Invalid login credentials');
		}

		session()->set([
			'user_id' => $user['id'],
			'user_name' => $user['name'],
			'isLoggedIn' => true,
			'role' => $user['role']
		]);

		return redirect()
			->to('/students')
			->with('success', 'Logged in successfully');
	}

	public function logout(){
		session()->destroy();
		return redirect()->to('/login');
	}
}
