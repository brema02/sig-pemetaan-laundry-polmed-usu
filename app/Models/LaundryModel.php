<?php
namespace App\Models;
use CodeIgniter\Model;

class LaundryModel extends Model
{
    protected $table = 'laundry';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_laundry','deskripsi', 'alamat', 'latitude', 'longitude', 'rating', 'harga_per_kg', 'gambar'];
}