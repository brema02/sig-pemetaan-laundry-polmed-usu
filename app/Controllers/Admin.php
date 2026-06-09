<?php
namespace App\Controllers;
use App\Models\LaundryModel;
use App\Models\UserModel;

class Admin extends BaseController
{
public function dashboard()
    {
        // Gembok keamanan
        if(!session()->get('admin_isLoggedIn')) return redirect()->to('/login');

        $laundryModel = new \App\Models\LaundryModel();
        
        // 1. Ambil data laundry untuk tabel (Urutkan yang terbaru)
        $data['laundries'] = $laundryModel->orderBy('id', 'DESC')->findAll();

        // 2. Hitung statistik untuk kartu
        $data['total_laundry'] = $laundryModel->countAll();
        
        // Ambil rata-rata rating
        $queryAvg = $laundryModel->selectAvg('rating')->get()->getRow();
        $data['avg_rating'] = round($queryAvg->rating, 1) ?? 0;

        // Ambil harga terendah
        $queryMin = $laundryModel->selectMin('harga_per_kg')->get()->getRow();
        $data['min_price'] = $queryMin->harga_per_kg ?? 0;

        return view('admin/dashboard', $data);
    }

    public function create()
    {
        if(!session()->get('admin_isLoggedIn')) return redirect()->to('/login');
        return view('admin/create_laundry');
    }

    public function store()
    {
        if(!session()->get('admin_isLoggedIn')) return redirect()->to('/login');

        $laundryModel = new LaundryModel();
        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = 'default.jpg';
        
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads', $namaGambar);
        }

        $laundryModel->save([
            'nama_laundry' => $this->request->getPost('nama_laundry'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'alamat'       => $this->request->getPost('alamat'),
            'latitude'     => $this->request->getPost('latitude'),
            'longitude'    => $this->request->getPost('longitude'),
            'harga_per_kg' => $this->request->getPost('harga_per_kg'),
            'rating'       => 0, 
            'gambar'       => $namaGambar
        ]);

        return redirect()->to('/admin/dashboard')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        if(!session()->get('admin_isLoggedIn')) return redirect()->to('/login');
        $laundryModel = new LaundryModel();
        $data['laundry'] = $laundryModel->find($id);
        return view('admin/edit_laundry', $data);
    }

    public function update($id)
    {
        if(!session()->get('admin_isLoggedIn')) return redirect()->to('/login');

        $laundryModel = new LaundryModel();
        $laundryLama = $laundryModel->find($id);
        
        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = $laundryLama['gambar']; 

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads', $namaGambar);
        }

        $laundryModel->update($id, [
            'nama_laundry' => $this->request->getPost('nama_laundry'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'alamat'       => $this->request->getPost('alamat'),
            'latitude'     => $this->request->getPost('latitude'),
            'longitude'    => $this->request->getPost('longitude'),
            'harga_per_kg' => $this->request->getPost('harga_per_kg'),
            'gambar'       => $namaGambar
        ]);

        return redirect()->to('/admin/dashboard')->with('success', 'Data berhasil diperbarui!');
    }

    public function delete($id)
    {
        if(!session()->get('admin_isLoggedIn')) return redirect()->to('/login');
        $laundryModel = new LaundryModel();
        $laundryModel->delete($id);
        return redirect()->to('/admin/dashboard')->with('success', 'Data Laundry berhasil dihapus!');
    }

    public function pantau_user()
    {
        if(!session()->get('admin_isLoggedIn')) return redirect()->to('/login');
        $userModel = new UserModel();
        $data['users'] = $userModel->findAll();
        return view('admin/pantau_user', $data);
    }
}