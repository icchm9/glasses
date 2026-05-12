<?php
require_once 'DB.php';

class Customer {
    private $db;

    public function __construct() {
        $this->db = new DB();
    }

    public function getAll() {
        return $this->db->select("SELECT * FROM customers");
    }

    public function getById($id) {
        return $this->db->select("SELECT * FROM customers WHERE id = ?", [$id]);
    }

    public function create($data) {
        return $this->db->insert("customers", $data);
    }

    public function update($data) {
        $id = $data['id'];
        unset($data['id']);
        return $this->db->update("customers", $data, "id = ?", [$id]);
    }

    public function delete($id) {
        return $this->db->delete("customers", "id = ?", [$id]);
    }
}
?>