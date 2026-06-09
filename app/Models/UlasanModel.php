<?php
namespace App\Models;
use CodeIgniter\Model;

class UlasanModel extends Model
{
    protected $table = 'ulasan';
    protected $primaryKey = 'id';
    protected $useTimestamps = false; 
    // user_id dihapus, diganti nama_reviewer
    protected $allowedFields = ['laundry_id', 'nama_reviewer', 'komentar', 'rating', 'tanggal']; 
}