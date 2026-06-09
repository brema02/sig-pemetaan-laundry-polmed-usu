<?php /** @var int $total_laundry */ /** @var float $avg_rating */ /** @var int $min_price */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIG Laundry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            /* Menggunakan warna Biru lama kamu */
            --sidebar-bg: #2596be; 
            --main-bg: #f4f7f6;
            --accent: #1e7a9a; 
            --text-main: #333;
        }

        body { margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; display: flex; background: var(--main-bg); color: var(--text-main); }

        /* SIDEBAR WARNA BIRU */
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); color: white; position: fixed; display: flex; flex-direction: column; padding: 20px; box-sizing: border-box; box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
        .logo { font-size: 22px; font-weight: bold; margin-bottom: 40px; display: flex; align-items: center; gap: 10px; color: white; }
        
        .nav-menu { list-style: none; padding: 0; margin: 0; flex-grow: 1; }
        .nav-item { margin-bottom: 10px; }
        .nav-link { display: flex; align-items: center; gap: 12px; padding: 12px 15px; text-decoration: none; color: rgba(255,255,255,0.8); border-radius: 10px; transition: 0.3s; font-weight: 500;}
        .nav-link:hover, .nav-link.active { background: rgba(0,0,0,0.15); color: white; }

        /* MAIN CONTENT */
        .content { margin-left: 260px; width: calc(100% - 260px); padding: 40px; box-sizing: border-box; }
        .header { margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 28px; color: #2596be; }
        .header p { margin: 5px 0 0 0; color: #666; }

        /* STAT CARDS */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); display: flex; flex-direction: column; gap: 10px; border-left: 5px solid var(--sidebar-bg); }
        .stat-label { font-size: 13px; font-weight: bold; color: #888; text-transform: uppercase; letter-spacing: 1px; display: flex; align-items: center; gap: 8px; }
        .stat-value { font-size: 32px; font-weight: bold; color: #333; }
        
        /* TABLE SECTION */
        .section-box { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); overflow: hidden; }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .btn-add { background: var(--sidebar-bg); color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 14px; transition: 0.3s; }
        .btn-add:hover { background: var(--accent); }

        table { width: 100%; border-collapse: collapse; }
        
        /* HEADER TABEL BIRU SEPERTI LAMA */
        th { background-color: var(--sidebar-bg); color: white; text-align: left; padding: 15px; font-size: 14px; font-weight: bold; }
        th:first-child { border-top-left-radius: 8px; }
        th:last-child { border-top-right-radius: 8px; }
        
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 15px; }
        tr:hover { background-color: #f9f9f9; }
        
        .rating-badge { background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 6px; font-weight: bold; font-size: 13px; border: 1px solid #ffeeba; }
        
        /* TOMBOL AKSI KEMBALI KE KUNING & MERAH */
        .btn-action { padding: 8px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; color: white; display: inline-block; margin-right: 5px; transition: 0.2s;}
        .btn-edit { background: #ffc107; color: #000; }
        .btn-edit:hover { background: #e0a800; }
        .btn-delete { background: #dc3545; }
        .btn-delete:hover { background: #c82333; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-map-marked-alt"></i> SIG Laundry
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="/admin/dashboard" class="nav-link active">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="/admin/create" class="nav-link">
                    <i class="fas fa-plus-circle"></i> Tambah Laundry
                </a>
            </li>
            <li class="nav-item">
                <a href="/user" class="nav-link" target="_blank">
                    <i class="fas fa-globe"></i> Lihat Website
                </a>
            </li>
        </ul>
        <a href="/logout" class="nav-link" style="margin-top: auto; background: rgba(0,0,0,0.2);">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>

    <div class="content">
        <div class="header">
            <h1>Dashboard Admin</h1>
            <p>Selamat datang di panel manajemen SIG Laundry</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label"><i class="fas fa-store"></i> TOTAL LAUNDRY</div>
                <div class="stat-value"><?= $total_laundry ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label"><i class="fas fa-star"></i> AVG RATING</div>
                <div class="stat-value"><?= $avg_rating ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label"><i class="fas fa-tag"></i> HARGA TERENDAH</div>
                <div class="stat-value">Rp <?= number_format($min_price, 0, ',', '.') ?></div>
            </div>
        </div>

        <div class="section-box">
            <div class="section-header">
                <h3 style="margin:0; color: #333;"><i class="fas fa-list"></i> Daftar Lokasi Laundry</h3>
                <a href="/admin/create" class="btn-add"><i class="fas fa-plus"></i> Tambah Laundry Baru</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nama Laundry</th>
                        <th>Alamat</th>
                        <th>Harga / Kg</th>
                        <th>Rating</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($laundries)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #999;">Belum ada data laundry.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($laundries as $l): ?>
                        <tr>
                            <td><strong><?= esc($l['nama_laundry']) ?></strong></td>
                            <td style="color: #666; font-size: 14px;"><?= esc($l['alamat']) ?></td>
                            <td><strong>Rp <?= number_format($l['harga_per_kg'], 0, ',', '.') ?></strong></td>
                            <td><span class="rating-badge">⭐ <?= esc($l['rating']) ?></span></td>
                            <td>
                                <a href="/admin/edit/<?= $l['id'] ?>" class="btn-action btn-edit"><i class="fas fa-edit"></i> Edit</a>
                                <a href="/admin/delete/<?= $l['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data laundry ini?')"><i class="fas fa-trash"></i> Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>