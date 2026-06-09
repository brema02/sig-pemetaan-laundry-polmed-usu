<?php /** @var array $laundry */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Laundry - Admin</title>
    <style>
        body { font-family: Arial; background-color: #f4f4f9; padding: 20px; }
        .card { background: white; padding: 30px; border-radius: 8px; max-width: 600px; margin: auto; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #2596be; font-weight: bold; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { padding: 10px 15px; background-color: #2596be; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn-back { background-color: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="color: #2596be;">Edit Data Laundry</h2>
        <form action="/admin/update/<?= $laundry['id'] ?>" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Laundry</label>
                <input type="text" name="nama_laundry" class="form-control" value="<?= $laundry['nama_laundry'] ?>" required>
            </div>
            <div class="form-group">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi" class="form-control" rows="2" required><?= $laundry['deskripsi'] ?></textarea>
            </div>
            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" rows="3" required><?= $laundry['alamat'] ?></textarea>
            </div>
            <div class="form-group">
                <label>Latitude (Garis Lintang)</label>
                <input type="text" name="latitude" class="form-control" value="<?= $laundry['latitude'] ?>" required>
            </div>
            <div class="form-group">
                <label>Longitude (Garis Bujur)</label>
                <input type="text" name="longitude" class="form-control" value="<?= $laundry['longitude'] ?>" required>
            </div>
            <div class="form-group">
                <label>Harga per Kg (Rp)</label>
                <input type="number" name="harga_per_kg" class="form-control" value="<?= $laundry['harga_per_kg'] ?>" required>
            </div>
            <div class="form-group">
                <label>Upload Gambar Baru (Kosongkan jika tidak ingin ganti)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
                <p style="font-size: 12px; color: #666;">Gambar saat ini: <?= $laundry['gambar'] ?></p>
            </div>
            <button type="submit" class="btn">Update Data</button>
            <a href="/admin/dashboard" class="btn-back">Kembali</a>
        </form>
    </div>
</body>
</html>