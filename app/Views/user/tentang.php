<?= $this->extend('user/layout/template'); ?>

<?= $this->section('content'); ?>
<div style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); max-width: 800px; margin: 50px auto; border-top: 4px solid #25a5be;">
    <h2 style="color: #2596be; margin-top: 0; font-size: 28px;">Tentang Website Ini</h2>
    <p style="line-height: 1.7; font-size: 16px; color: #555;">Web SIG Laundry POLMED adalah sebuah platform pemetaan berbasis web yang dirancang untuk membantu mahasiswa dan masyarakat sekitar area Padang Bulan (khususnya area Politeknik Negeri Medan dan USU) dalam menemukan layanan jasa laundry terdekat dengan mudah.</p>
    <p style="line-height: 1.7; font-size: 16px; color: #555;">Sistem ini dilengkapi dengan titik koordinat akurat, informasi harga per kilogram, rating tempat, foto lokasi, serta integrasi rute langsung menggunakan Google Maps Direction.</p>
</div>
<?= $this->endSection(); ?>