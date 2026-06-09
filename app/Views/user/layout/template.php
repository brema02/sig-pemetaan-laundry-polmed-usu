<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Web SIG Laundry POLMED' ?></title>
    
    <?= $this->renderSection('head') ?>
    
    <style>
        :root {
            --color-primary: #2596be;
            --color-secondary: #25a5be;
            --color-dark: #2587be;
            --bg-light: #f4f4f9;
        }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 0; background-color: var(--bg-light); color: #333; }
        
        /* Navbar */
        .navbar {
            background-color: var(--color-primary);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0; width: 100%; box-sizing: border-box; z-index: 9999;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar h2 { margin: 0; color: white; font-size: 22px; }
        .nav-links { display: flex; align-items: center; gap: 15px; }
        .nav-links a { color: white; text-decoration: none; font-weight: bold; padding: 8px 12px; border-radius: 5px; transition: 0.3s; }
        .nav-links a:hover { background-color: var(--color-dark); }
        
        /* Tombol Admin Khusus */
        .btn-admin { background-color: rgba(255,255,255,0.2); }
        .btn-admin:hover { background-color: rgba(255,255,255,0.3); }

        /* Container Utama */
        .main-content {
            margin-top: 80px; 
            padding: 20px;
            min-height: 80vh;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <h2>Cari Laundry</h2>
        <div class="nav-links">
            <a href="/user">Home</a>
            <a href="/user/maps">Maps</a>
            <a href="/user/tentang">Tentang</a>
            <a href="/user/about">Profil Developer</a>
            <a href="/login" class="btn-admin"><i class="fas fa-lock"></i> Admin</a>
        </div>
    </nav>

    <div class="main-content">
        <?= $this->renderSection('content') ?>
    </div>

    <?= $this->renderSection('script') ?>

</body>
</html>