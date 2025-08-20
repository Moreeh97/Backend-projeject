<?php
namespace app\controllers;
use app\core\App;
use app\core\Response;
use app\core\Helpers;
use app\models\Employee;

class EmployeeController {
  public function index() {
    Response::json(Employee::all());
  }

  public function store() {
    $data = Helpers::body();
    if (empty($data)) $data = $_POST;

    if (empty($data['name']) || empty($data['email'])) {
      Response::error('name and email are required', 422);
    }

    $created = Employee::create($data);
    Response::json(['success' => true, 'employee' => $created], 201);
  }

  public function delete($id) {
    Response::json(['success' => Employee::delete($id)]);
  }

  public function update($id) {
    $data = Helpers::body();
    if (empty($data)) $data = $_POST;

    if (empty($data['name']) || empty($data['email'])) {
      Response::error('name and email are required', 422);
    }

    $updated = Employee::update($id, $data);
    Response::json(['success' => true, 'employee' => $updated]);
  }
}