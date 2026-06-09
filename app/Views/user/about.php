<?= $this->extend('user/layout/template'); ?>

<?= $this->section('content'); ?>
<div style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); max-width: 850px; margin: 50px auto; border-top: 4px solid #25a5be;">
    
    <h2 style="color: #2596be; margin-top: 0; font-size: 28px; text-align: center; border-bottom: 2px dashed #eee; padding-bottom: 15px; margin-bottom: 30px;">Profil Developer</h2>
    
    <div style="display: flex; flex-wrap: wrap; gap: 30px; align-items: center; justify-content: center;">
        
        <div style="flex-shrink: 0; text-align: center;">
            <img src="/uploads/foto_brema.jpeg" alt="Foto Brema" onerror="this.src='https://via.placeholder.com/200?text=Foto+Brema'" style="width: 200px; height: 200px; object-fit: cover; border-radius: 50%; border: 4px solid #2596be; padding: 5px; box-shadow: 0 4px 10px rgba(37,150,190,0.2);">
        </div>

        <div style="flex-grow: 1; min-width: 300px;">
            <p style="line-height: 1.7; font-size: 16px; color: #555; margin-top: 0;">
                Website Sistem Informasi Geografis ini dikembangkan sebagai bagian dari project/tugas untuk program studi.
            </p>
            
            <table style="width: 100%; font-size: 17px; margin-top: 15px;">
                <tr>
                    <td style="padding: 10px 0; border-bottom: 1px solid #eee; font-weight: bold; width: 140px; color: #2587be;">Nama Lengkap</td>
                    <td style="padding: 10px 0; border-bottom: 1px solid #eee; color: #333;">: Brema Perwiranta Sembiring</td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; border-bottom: 1px solid #eee; font-weight: bold; color: #2587be;">NIM</td>
                    <td style="padding: 10px 0; border-bottom: 1px solid #eee; color: #333;">: 235181039</td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; border-bottom: 1px solid #eee; font-weight: bold; color: #2587be;">Kelas / Prodi</td>
                    <td style="padding: 10px 0; border-bottom: 1px solid #eee; color: #333;">: TRPL 6C</td>
                </tr>
            </table>
        </div>

    </div>
</div>
<?= $this->endSection(); ?>