<?php
namespace app\controllers;
use app\core\App;
use app\core\Response;
use app\core\Helpers;

class LeaveController {
  public function index() {
    $employeeId = isset($_GET['employee_id']) ? (int)$_GET['employee_id'] : null;
    Response::json(Leave::all($employeeId));
  }

  public function store() {
    $data = Helpers::body();
    if (empty($data)) $data = $_POST;

    if (empty($data['employee_id']) || empty($data['from_date']) || empty($data['to_date'])) {
      Response::error('employee_id, from_date, to_date are required', 422);
    }

    $created = Leave::create($data);
    Response::json(['success'=>true, 'leave'=>$created], 201);
  }

  public function delete($id) { Response::json(['success'=>Leave::delete($id)]); }

  public function setStatus($id) {
    $data = Helpers::body();
    $status = $data['status'] ?? null;
    if (!in_array($status, ['pending','approved','rejected'])) {
      Response::error('Invalid status', 422);
    }
    Response::json(['success'=>Leave::setStatus($id, $status)]);
  }
}
