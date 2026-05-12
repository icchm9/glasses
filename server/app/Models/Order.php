<?php
require_once 'DB.php';

class Order {
    private $db;

    public function __construct() {
        $this->db = new DB();
    }

    public function getAll() {
        return $this->db->select("SELECT * FROM orders");
    }

    public function getById($id) {
        return $this->db->select("SELECT * FROM orders WHERE id = ?", [$id]);
    }

    public function create($data) {
        return $this->db->insert("orders", $data);
    }

    public function update($data) {
        $id = $data['id'];
        unset($data['id']);
        return $this->db->update("orders", $data, "id = ?", [$id]);
    }

    public function delete($id) {
        return $this->db->delete("orders", "id = ?", [$id]);
    }
}
?>