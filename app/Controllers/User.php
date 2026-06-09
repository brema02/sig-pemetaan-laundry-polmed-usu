<?php
namespace App\Controllers;
use App\Models\LaundryModel;

class User extends BaseController
{
    public function index()
    {
        $data['title'] = 'Home - SIG Laundry';
        return view('user/home', $data);
    }

    public function maps()
    {
        $laundryModel = new LaundryModel();
        $data = [
            'title' => 'Peta - SIG Laundry',
            'laundries' => $laundryModel->findAll()
        ];
        return view('user/maps', $data);
    }

    public function tentang()
    {
        $data['title'] = 'Tentang - SIG Laundry';
        return view('user/tentang', $data);
    }

    public function about()
    {
        $data['title'] = 'About - SIG Laundry';
        return view('user/about', $data);
    }

    public function getDetails($id)
    {
        $laundryModel = new \App\Models\LaundryModel();
        $laundry = $laundryModel->find($id);

        $db = \Config\Database::connect();
        // Query disederhanakan karena tidak perlu JOIN ke tabel user lagi
        $sql = 'SELECT * FROM ulasan WHERE laundry_id = ? ORDER BY tanggal DESC';
        $ulasan = $db->query($sql, [$id])->getResultArray();

        return $this->response->setJSON([
            'laundry' => $laundry,
            'ulasan' => $ulasan
        ]);
    }

    public function simpanUlasan()
    {
        $ulasanModel = new \App\Models\UlasanModel();
        $laundryModel = new \App\Models\LaundryModel();
        
        $laundry_id = $this->request->getPost('laundry_id');

        $ulasanModel->save([
            'laundry_id'    => $laundry_id,
            'nama_reviewer' => $this->request->getPost('nama_reviewer'), // Ambil nama dari inputan form
            'komentar'      => $this->request->getPost('komentar'),
            'rating'        => $this->request->getPost('rating')
        ]);

        $db = \Config\Database::connect();
        $query = $db->query("SELECT AVG(rating) as avg_rating FROM ulasan WHERE laundry_id = ?", [$laundry_id])->getRow();
        $rataRata = round($query->avg_rating, 1);

        $laundryModel->update($laundry_id, ['rating' => $rataRata]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Ulasan berhasil disimpan!',
            'new_rating' => $rataRata
        ]);
    }
}