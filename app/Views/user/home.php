<?= $this->extend('user/layout/template'); ?>

<!-- Menyisipkan CSS dan Icon FontAwesome khusus untuk halaman Home -->
<?= $this->section('head'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Hero Section */
    .hero-section {
        text-align: center;
        padding: 60px 20px;
        background: linear-gradient(135deg, rgba(37, 150, 190, 0.1) 0%, rgba(244, 244, 249, 1) 100%);
        border-radius: 15px;
        margin-bottom: 50px;
    }
    .hero-section h1 {
        color: var(--color-dark);
        font-size: 3.2em;
        margin-bottom: 15px;
        font-weight: 800;
    }
    .hero-section p {
        font-size: 1.2em;
        color: #555;
        max-width: 650px;
        margin: 0 auto 35px auto;
        line-height: 1.6;
    }
    .btn-hero {
        padding: 15px 35px;
        background-color: var(--color-primary);
        color: white;
        text-decoration: none;
        border-radius: 30px;
        font-size: 1.1em;
        font-weight: bold;
        box-shadow: 0 4px 15px rgba(37, 150, 190, 0.3);
        transition: all 0.3s ease;
        display: inline-block;
    }
    .btn-hero:hover {
        background-color: var(--color-dark);
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(37, 150, 190, 0.4);
    }

    /* Section Judul */
    .section-title {
        text-align: center;
        color: var(--color-dark);
        font-size: 2em;
        margin-bottom: 30px;
    }

    /* Grid Fitur */
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        max-width: 1100px;
        margin: 0 auto 50px auto;
    }
    .feature-card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
        border-bottom: 4px solid var(--color-secondary);
    }
    .feature-card:hover {
        transform: translateY(-5px);
    }
    .feature-icon {
        font-size: 3em;
        color: var(--color-primary);
        margin-bottom: 15px;
    }
    .feature-card h3 {
        color: var(--color-dark);
        margin-bottom: 10px;
    }
    .feature-card p {
        color: #666;
        line-height: 1.5;
        font-size: 0.95em;
    }
</style>
<?= $this->endSection(); ?>

<!-- ISI KONTEN HOME -->
<?= $this->section('content'); ?>

<!-- 1. Hero Section -->
<div class="hero-section">
    <h1>Solusi Cerdas Mencari Laundry</h1>
    <p>Temukan jasa laundry terdekat, termurah, dan terpercaya di sekitar kampus Politeknik Negeri Medan (POLMED) dan Universitas Sumatera Utara (USU) dalam hitungan detik.</p>
    <a href="/user/maps" class="btn-hero"><i class="fas fa-map-marked-alt"></i> Buka Peta Sekarang</a>
</div>

<h2 class="section-title">Mengapa Menggunakan Web Ini?</h2>

<!-- 2. Fitur Unggulan -->
<div class="features-grid">
    <div class="feature-card">
        <i class="fas fa-map-pin feature-icon"></i>
        <h3>Pemetaan Akurat</h3>
        <p>Sistem Informasi Geografis (SIG) kami menggunakan koordinat yang tepat untuk menampilkan lokasi laundry di peta interaktif.</p>
    </div>
    
    <div class="feature-card">
        <i class="fas fa-tags feature-icon"></i>
        <h3>Transparansi Harga</h3>
        <p>Lihat langsung informasi harga per kilogram dan rating pelayanan sebelum Anda memutuskan untuk berkunjung.</p>
    </div>

    <div class="feature-card">
        <i class="fas fa-route feature-icon"></i>
        <h3>Rute Langsung</h3>
        <p>Terintegrasi langsung dengan Google Maps Direction. Cukup satu klik, dan Anda akan dituntun menuju lokasi tujuan.</p>
    </div>
</div>

<?= $this->endSection(); ?>