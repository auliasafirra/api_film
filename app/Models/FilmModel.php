<?php namespace App\Models;

use CodeIgniter\Model;

class FilmModel extends Model
{
    protected $table      = 'film';
    protected $primaryKey = 'id';
    protected $allowedFields = ['judul', 'tahun', 'rating', 'genre_id'];
    protected $returnType = 'array';
}
