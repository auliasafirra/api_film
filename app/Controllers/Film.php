<?php

namespace App\Controllers;
use App\Models\FilmModel;
use CodeIgniter\RESTful\ResourceController;

class Film extends ResourceController
{
    protected $modelName = 'App\Models\FilmModel';
    protected $format = 'json';

    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    public function create()
    {
        $data = $this->request->getJSON(true);

        if (!$data || !isset($data['judul'], $data['tahun'], $data['rating'], $data['genre_id'])) {
            return $this->failValidationError('Data tidak lengkap');
        }

        $this->model->insert($data);
        return $this->respondCreated($data);
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);

        if (!$data || !isset($data['judul'], $data['tahun'], $data['rating'], $data['genre_id'])) {
            return $this->failValidationError('Data tidak lengkap');
        }

        $this->model->update($id, $data);
        return $this->respond($data);
    }

    public function delete($id = null)
    {
        $this->model->delete($id);
        return $this->respondDeleted(['id' => $id]);
    }
}
