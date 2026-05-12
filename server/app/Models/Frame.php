<?php
require_once 'DB.php';

class Frame {
    private $db;

    public function __construct() {
        $this->db = new DB();
    }

    public function getAll() {
        return $this->db->select("SELECT * FROM frames");
    }

    public function getById($id) {
        return $this->db->select("SELECT * FROM frames WHERE id = ?", [$id]);
    }

    public function create($data) {
        return $this->db->insert("frames", $data);
    }

    public function update($data) {
        $id = $data['id'];
        unset($data['id']);
        return $this->db->update("frames", $data, "id = ?", [$id]);
    }

    public function delete($id) {
        return $this->db->delete("frames", "id = ?", [$id]);
    }
}
?>