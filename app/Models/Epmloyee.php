<?php
namespace app\models;
use app\core\App;

class Employee {

  public function __construct($db) { 
    $this->db = $db;
  }

  public function all() {
    $stm=App::db()->prepare("SELECT * FROM employee");
    
    $stm->execute();
    
    return $stm->fetchAll();
  }
  

  public function trash() {
    $stmt = App::db->query("SELECT * FROM employees WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC");
    return $stmt->fetchAll();
  }

  public function find($id){
      $stm=App::db()->prepare("SELECT * FROM posts WHERE id=:id");
      $stm->execute(['id'=>$id]);
      $stm->fetchAll();
  }

    public function create($data) {
    $sql = "INSERT INTO employees (name,email,phone_number,education,department,base_salary,bonus,deductions,note,contract)
            VALUES (?,?,?,?,?,?,?,?,?,?)";
    $stmt = App::db()->prepare($sql);
    $stmt->execute([
      $data['name'] ?? null,
      $data['email'] ?? null,
      $data['phone_number'] ?? null,
      $data['education'] ?? null,
      $data['department'] ?? null,
      $data['base_salary'] ?? 0,
      $data['bonus'] ?? 0,
      $data['deductions'] ?? 0,
      $data['note'] ?? null,
      $data['contract'] ?? null
    ]);
    return $this->find(App::db->lastInsertId());
  }

  public function update($id, $data) {
    $sql = "UPDATE employees SET name=?, email=?, phone_number=?, education=?, department=?, base_salary=?, bonus=?, deductions=?, note=?, contract=? WHERE id=?";
    $stmt = App::db->prepare($sql);
    $stmt->execute([
      $data['name'] ?? null,
      $data['email'] ?? null,
      $data['phone_number'] ?? null,
      $data['education'] ?? null,
      $data['department'] ?? null,
      $data['base_salary'] ?? 0,
      $data['bonus'] ?? 0,
      $data['deductions'] ?? 0,
      $data['note'] ?? null,
      $data['contract'] ?? null,
      $id
    ]);
    return $this->find($id);
  }

  public function softDelete($id) {
    $stmt = App::db->prepare("UPDATE employees SET deleted_at = NOW() WHERE id = ?");
    return $stmt->execute([$id]);
  }

  public function restore($id) {
    $stmt = App::db->prepare("UPDATE employees SET deleted_at = NULL WHERE id = ?");
    return $stmt->execute([$id]);
  }

  public function forceDelete($id) {
    $stmt = App::db->prepare("DELETE FROM employees WHERE id = ?");
    return $stmt->execute([$id]);
  }

  public function summary() {
    $stmt = App::db->query("
      SELECT
        COUNT(*) AS count,
        COALESCE(SUM(base_salary),0) AS total_base,
        COALESCE(SUM(bonus),0) AS total_bonus,
        COALESCE(SUM(deductions),0) AS total_deductions,
        COALESCE(SUM(base_salary + bonus - deductions),0) AS total_net
      FROM employees WHERE deleted_at IS NULL
    ");
    return $stmt->fetch();
  }
}
