<?php namespace App\Controllers;

use App\Models\GenreModel;
use CodeIgniter\RESTful\ResourceController;

class Genre extends ResourceController
{
    protected $modelName = 'App\Models\GenreModel';
    protected $format    = 'json';

    public function index() {
        return $this->respond($this->model->findAll());
    }

    public function create() {
        $data = $this->request->getJSON();
        $this->model->insert($data);
        return $this->respondCreated($data);
    }

    public function update($id = null) {
        $data = $this->request->getJSON();
        $this->model->update($id, $data);
        return $this->respond($data);
    }

    public function delete($id = null) {
        $this->model->delete($id);
        return $this->respondDeleted(['id' => $id]);
    }
}
