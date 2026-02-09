<?php

namespace App\Controllers;

use App\Models\StudentModel;
use CodeIgniter\Controller;

class StudentController extends Controller{
	protected $studentModel;

	public function __construct(){
		$this->studentModel = new StudentModel();
	}

	public function index(){
		$data['students'] = $this->studentModel
			->orderBy('created_at', 'DESC')
			->paginate(5);

		$data['pager'] = $this->studentModel->pager;

		return view('students/index', $data);
	}

	public function show($id){
		$data['student'] = $this->studentModel->find($id);

		if(!$data['student']){
			throw new \CodeIgnitor\Exceptions\PageNotFoundException("Student not found");
		}

		return view('students/show', $data);
	}

	public function create(){
		return view('students/create');
	}

	public function store(){
		if(!$this->studentModel->save($this->request->getPost())){
			return redirect()
				->back()
				->withInput()
				->with('errors', $this->studentModel->errors());
		}

		return redirect()
			->to('/students')
			->with('success', 'Student added successfully.');
	}

	public function edit($id){
		$data['student'] = $this->studentModel->find($id);

		if(!$data['student']){
			throw new \CodeIgnitor\Exceptions\PageNotFoundException("Student not found");
		}

		return view("students/edit", $data);
	}

	public function update($id){
		$data = $this->request->getPost();
		$data['id'] = $id;

		if(!$this->studentModel->save($data)){
			return redirect()
				->back()
				->withInputs()
				->with('errors', $this-studentModel->errors());
		}

		return redirect()
			->to('/students')
			->with('success', 'Student updated successfully.');
	}

	public function delete($id){
		$this->studentModel->delete($id);
		return redirect()->to("/students");
	}
}
