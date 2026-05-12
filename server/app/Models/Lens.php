<?php
require_once 'DB.php';

class Lens {
    private $db;

    public function __construct() {
        $this->db = new DB();
    }

    public function getAll() {
        return $this->db->select("SELECT * FROM lenses");
    }

    public function getById($id) {
        return $this->db->select("SELECT * FROM lenses WHERE id = ?", [$id]);
    }

    public function create($data) {
        return $this->db->insert("lenses", $data);
    }

    public function update($data) {
        $id = $data['id'];
        unset($data['id']);
        return $this->db->update("lenses", $data, "id = ?", [$id]);
    }

    public function delete($id) {
        return $this->db->delete("lenses", "id = ?", [$id]);
    }
}
?>