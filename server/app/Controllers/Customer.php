<?php
require_once __DIR__ . '/../models/CustomerModel.php';

class Customer {
    private $model;

    public function __construct() {
        $this->model = new CustomerModel();
    }

    public function getAll() {
        $data = $this->model->getAll();
        return ['status' => 200, 'result' => $data];
    }

    public function getById($data) {
        $id = $data['id'];
        $result = $this->model->getById($id);
        return ['status' => 200, 'result' => $result];
    }

    public function create($data) {
        $this->model->create($data);
        return ['status' => 200, 'message' => '新增成功'];
    }

    public function update($data) {
        $this->model->update($data);
        return ['status' => 200, 'message' => '更新成功'];
    }

    public function delete($data) {
        $id = $data['id'];
        $this->model->delete($id);
        return ['status' => 200, 'message' => '刪除成功'];
    }
}
?>