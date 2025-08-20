<?php
class LeaveModel {
  private $db;
  public function __construct($db) { $this->db = $db; }

  public function all($employeeId = null) {
    if ($employeeId) {
      $stmt = $this->db->prepare("SELECT * FROM leaves WHERE employee_id = ? ORDER BY id DESC");
      $stmt->execute([$employeeId]);
    } else {
      $stmt = $this->db->query("SELECT * FROM leaves ORDER BY id DESC");
    }
    return $stmt->fetchAll();
  }

  public function create($data) {
    $sql = "INSERT INTO leaves (employee_id, from_date, to_date, reason, status) VALUES (?,?,?,?,?)";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
      $data['employee_id'],
      $data['from_date'],
      $data['to_date'],
      $data['reason'] ?? null,
      $data['status'] ?? 'pending',
    ]);
    $id = $this->db->lastInsertId();
    return $this->find($id);
  }

  public function find($id) {
    $stmt = $this->db->prepare("SELECT * FROM leaves WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
  }

  public function delete($id) {
    $stmt = $this->db->prepare("DELETE FROM leaves WHERE id = ?");
    return $stmt->execute([$id]);
  }

  public function setStatus($id, $status) {
    $stmt = $this->db->prepare("UPDATE leaves SET status=? WHERE id=?");
    return $stmt->execute([$status, $id]);
  }
}
