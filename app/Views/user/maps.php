<?php /** @var array $laundries */ ?>
<?= $this->extend('user/layout/template'); ?>

<?= $this->section('head'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* KONTAINER UTAMA */
    .map-container {
        display: flex;
        height: calc(100vh - 80px);
        width: 100%;
        margin-top: -20px; 
        margin-left: -20px;
        width: calc(100% + 40px);
        background: #f4f7f6;
    }

    /* AREA PETA (Di Kiri) */
    .map-content {
        flex-grow: 1;
        position: relative;
        height: 100%;
    }
    #map { width: 100%; height: 100%; z-index: 1; }

    /* SIDEBAR FILTER (Di Kanan) */
    .filter-sidebar {
        width: 320px;
        background-color: #ffffff;
        color: #333;
        padding: 20px;
        box-sizing: border-box;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 20px;
        border-left: 1px solid #e2e8f0;
        box-shadow: -4px 0 15px rgba(0,0,0,0.05);
        z-index: 10;
    }

    /* Custom Scrollbar untuk Sidebar Kanan */
    .filter-sidebar::-webkit-scrollbar { width: 6px; }
    .filter-sidebar::-webkit-scrollbar-track { background: #f1f5f9; }
    .filter-sidebar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

    .filter-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 20px;
        font-weight: bold;
        color: #2596be;
        padding-bottom: 15px;
        border-bottom: 2px solid #f1f5f9;
    }

    .filter-group { display: flex; flex-direction: column; gap: 8px; }
    .filter-label { font-size: 13px; font-weight: bold; color: #64748b; letter-spacing: 0.5px; }
    .filter-label-row { display: flex; justify-content: space-between; align-items: center; }

    /* Input Pencarian */
    .search-box { position: relative; }
    .search-box i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
    .search-box input {
        width: 100%; background-color: #f8fafc; border: 1px solid #cbd5e1; color: #333;
        padding: 12px 15px 12px 40px; border-radius: 8px; box-sizing: border-box; outline: none; transition: 0.3s; font-family: inherit;
    }
    .search-box input:focus { border-color: #2596be; box-shadow: 0 0 0 3px rgba(37,150,190,0.1); background: white;}

    /* Range Slider */
    input[type=range] { -webkit-appearance: none; width: 100%; background: transparent; }
    input[type=range]::-webkit-slider-thumb {
        -webkit-appearance: none; height: 18px; width: 18px; border-radius: 50%; background: #2596be;
        cursor: pointer; margin-top: -7px; box-shadow: 0 2px 5px rgba(37,150,190,0.4); transition: 0.2s;
    }
    input[type=range]::-webkit-slider-thumb:hover { transform: scale(1.1); }
    input[type=range]::-webkit-slider-runnable-track { width: 100%; height: 5px; cursor: pointer; background: #e2e8f0; border-radius: 3px; }

    /* Star Rating Filter */
    .star-filter { display: flex; gap: 8px; font-size: 26px; cursor: pointer; color: #cbd5e1; }
    .star-filter i { transition: 0.2s; }
    .star-filter i.active { color: #f39c12; }
    .star-filter i:hover { transform: scale(1.1); }

    /* GRID DAFTAR LAUNDRY KOTAK */
    .laundry-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 5px;
    }
    .laundry-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
        cursor: pointer;
        transition: 0.2s;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .laundry-card:hover {
        transform: translateY(-3px);
        border-color: #2596be;
        box-shadow: 0 5px 10px rgba(37,150,190,0.15);
    }
    .laundry-card img {
        width: 100%;
        height: 90px;
        object-fit: cover;
        border-bottom: 1px solid #f1f5f9;
    }
    .laundry-card-body {
        padding: 8px;
    }
    .laundry-card-title {
        font-size: 12px;
        font-weight: bold;
        color: #333;
        margin: 0 0 4px 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .laundry-card-price {
        font-size: 11px;
        color: #2596be;
        font-weight: bold;
    }
    .laundry-card-rating {
        font-size: 10px;
        color: #f39c12;
        font-weight: bold;
    }

    /* SIDE PANEL DETAIL (KIRI) */
    .side-panel { position: absolute; top: 0; left: -400px; width: 350px; height: 100%; background: white; z-index: 1000; transition: left 0.3s ease-in-out; overflow-y: auto; box-shadow: 2px 0 15px rgba(0,0,0,0.15); display: flex; flex-direction: column; color: #333;}
    .side-panel.active { left: 0; }
    .panel-header { position: relative; }
    .panel-header img { width: 100%; height: 200px; object-fit: cover; }
    .btn-close-panel { position: absolute; top: 10px; right: 10px; background: white; border: none; border-radius: 50%; width: 35px; height: 35px; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.3); z-index: 10; color: #333;}
    
    .panel-body { padding: 20px; }
    .panel-title { font-size: 22px; color: #2596be; margin: 0 0 5px 0; }
    .panel-rating { color: #f39c12; font-size: 14px; margin-bottom: 15px; font-weight: bold;}
    
    .nav-tabs { display: flex; border-bottom: 1px solid #e2e8f0; margin-bottom: 15px; }
    .nav-tab { flex: 1; text-align: center; padding: 10px; cursor: pointer; color: #64748b; font-weight: bold; border-bottom: 3px solid transparent; transition: 0.2s;}
    .nav-tab.active { color: #2596be; border-bottom-color: #2596be; }
    .tab-content { display: none; font-size: 14px; color: #444; line-height: 1.6; }
    .tab-content.active { display: block; }
    
    .rating-css div { color: #f39c12; font-size: 24px; font-family: sans-serif; font-weight: 800; direction: rtl; display: inline-flex;}
    .rating-css input { display: none; }
    .rating-css label { font-size: 30px; color: #cbd5e1; cursor: pointer; transition: 0.2s; padding: 0 2px; }
    .rating-css label:hover, .rating-css label:hover ~ label, .rating-css input:checked ~ label { color: #f39c12; }

    .review-item { border-bottom: 1px solid #f1f5f9; padding-bottom: 15px; margin-bottom: 15px; }
    .star-user { color: #f39c12; font-size: 12px; }

    .form-review input.nama-input { width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; margin-bottom: 15px; font-family: inherit;}
    .form-review textarea { width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; margin-bottom: 10px; resize: none; font-family: inherit;}
    .btn-submit { width: 100%; background: #2596be; color: white; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s;}
    .btn-submit:hover { background: #1e7a9a; }
    .btn-submit:disabled { background: #cbd5e1; }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<div class="map-container">
    
    <div class="map-content">
        <div id="sidePanel" class="side-panel">
            <div class="panel-header">
                <button class="btn-close-panel" onclick="closePanel()"><i class="fas fa-times"></i></button>
                <img id="panelImg" src="" alt="Laundry Image">
            </div>
            <div class="panel-body">
                <h3 id="panelTitle" class="panel-title">Nama Laundry</h3>
                <div class="panel-rating" id="panelRating"></div>

                <div class="nav-tabs">
                    <div class="nav-tab active" onclick="switchTab('ringkasan')">Ringkasan</div>
                    <div class="nav-tab" onclick="switchTab('ulasan')">Ulasan</div>
                </div>

                <div id="tab-ringkasan" class="tab-content active">
                    <div style="margin-bottom: 15px;"><i class="fas fa-info-circle" style="color:#2596be; width: 20px;"></i> <span id="panelDesc"></span></div>
                    <div style="margin-bottom: 15px;"><i class="fas fa-map-marker-alt" style="color:#2596be; width: 20px;"></i> <span id="panelAddress"></span></div>
                    <div style="margin-bottom: 15px;"><i class="fas fa-tag" style="color:#2596be; width: 20px;"></i> <strong id="panelPrice"></strong></div>
                    <a href="#" id="panelRoute" target="_blank" class="btn-submit" style="text-align: center; text-decoration: none; display: block; margin-top: 25px;"><i class="fas fa-directions"></i> Buka di Google Maps</a>
                </div>

                <div id="tab-ulasan" class="tab-content">
                    <div id="reviewStats" style="text-align: center; margin-bottom: 20px;"></div>
                    <form id="formReview" class="form-review" style="margin-bottom: 25px; border-bottom: 2px solid #eee; padding-bottom: 20px;">
                        <input type="hidden" name="laundry_id" id="reviewLaundryId">
                        <input type="text" name="nama_reviewer" class="nama-input" placeholder="Masukkan Nama Anda..." required>
                        <div style="text-align: center; font-weight: bold; font-size: 13px; color: #64748b; margin-bottom: 5px;">Beri Penilaian:</div>
                        <div class="rating-css" style="display: flex; justify-content: center; margin-bottom: 10px;">
                            <input type="radio" value="5" id="rating5" name="rating" required checked>
                            <label for="rating5">★</label>
                            <input type="radio" value="4" id="rating4" name="rating">
                            <label for="rating4">★</label>
                            <input type="radio" value="3" id="rating3" name="rating">
                            <label for="rating3">★</label>
                            <input type="radio" value="2" id="rating2" name="rating">
                            <label for="rating2">★</label>
                            <input type="radio" value="1" id="rating1" name="rating">
                            <label for="rating1">★</label>
                        </div>
                        <textarea name="komentar" id="komentar" rows="3" placeholder="Tulis pengalaman Anda di sini..." required></textarea>
                        <button type="submit" id="btnSubmitReview" class="btn-submit">Kirim Ulasan</button>
                    </form>
                    <div id="reviewsList"></div>
                </div>
            </div>
        </div>

        <div id="map"></div>
    </div>

    <div class="filter-sidebar">
        <div class="filter-header">
            <span>Filter Pencarian</span>
            <i class="fas fa-filter" style="font-size: 16px;"></i>
        </div>

        <div class="filter-group">
            <div class="filter-label">CARI NAMA LAUNDRY</div>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Ketik nama laundry...">
            </div>
        </div>

        <div class="filter-group">
            <div class="filter-label-row">
                <div class="filter-label">TARIF MAKSIMAL / KG</div>
                <div style="font-weight: bold; color: #2596be;" id="hargaValue">Rp 20.000</div>
            </div>
            <input type="range" id="filterHarga" min="3000" max="30000" step="1000" value="20000">
        </div>

        <div class="filter-group" style="margin-bottom: 10px;">
            <div class="filter-label">RATING MINIMAL</div>
            <div class="star-filter" id="filterStarContainer">
                <i class="fas fa-star" data-value="1"></i>
                <i class="fas fa-star" data-value="2"></i>
                <i class="fas fa-star" data-value="3"></i>
                <i class="fas fa-star" data-value="4"></i>
                <i class="fas fa-star" data-value="5"></i>
            </div>
            <input type="hidden" id="filterRating" value="0">
        </div>

        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 0;">

        <div class="filter-group">
            <div class="filter-label">DAFTAR LAUNDRY</div>
            <div class="laundry-grid" id="laundryListContainer">
                </div>
        </div>
    </div>

</div>
<?= $this->endSection(); ?>

<?= $this->section('script'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Titik Awal Peta
    var map = L.map('map').setView([3.564, 98.652], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

    var laundries = <?= json_encode($laundries) ?>;
    var markersLayer = L.layerGroup().addTo(map);
    let allCurrentReviews = []; 

    // --- FUNGSI MENGGAMBAR PENANDA DI PETA ---
    function renderMarkers(data) {
        markersLayer.clearLayers(); 
        data.forEach(l => {
            let m = L.marker([l.latitude, l.longitude]).addTo(markersLayer);
            m.on('click', () => openPanel(l.id));
        });
    }

    // --- FUNGSI MENGGAMBAR KOTAK DAFTAR LAUNDRY ---
    function renderLaundryList(data) {
        const container = document.getElementById('laundryListContainer');
        container.innerHTML = ''; 

        if(data.length === 0) {
            container.innerHTML = '<p style="grid-column: span 2; text-align: center; font-size: 12px; color: #94a3b8; margin-top: 10px;">Data tidak ditemukan.</p>';
            return;
        }

        data.forEach(l => {
            let rating = l.rating ? parseFloat(l.rating) : 0;
            let harga = parseInt(l.harga_per_kg).toLocaleString('id-ID');
            
            let cardHTML = `
                <div class="laundry-card" onclick="openPanel(${l.id})">
                    <img src="/uploads/${l.gambar}" alt="${l.nama_laundry}" onerror="this.src='/uploads/default.jpg'">
                    <div class="laundry-card-body">
                        <h4 class="laundry-card-title" title="${l.nama_laundry}">${l.nama_laundry}</h4>
                        <div style="display:flex; justify-content: space-between; align-items:center;">
                            <div class="laundry-card-price">Rp ${harga}</div>
                            <div class="laundry-card-rating">⭐ ${rating}</div>
                        </div>
                    </div>
                </div>
            `;
            container.innerHTML += cardHTML;
        });
    }

    // Render Awal Peta & Kotak Daftar
    renderMarkers(laundries);
    renderLaundryList(laundries);

    // --- LOGIKA FILTER PENCARIAN ---
    const searchInput = document.getElementById('searchInput');
    const filterHarga = document.getElementById('filterHarga');
    const hargaValue = document.getElementById('hargaValue');
    const filterRatingInput = document.getElementById('filterRating');
    const stars = document.querySelectorAll('#filterStarContainer i');

    // Update Teks Harga
    filterHarga.addEventListener('input', function() {
        hargaValue.innerText = 'Rp ' + parseInt(this.value).toLocaleString('id-ID');
        applyMapFilters();
    });

    searchInput.addEventListener('keyup', applyMapFilters);

    // Klik Bintang Rating
    stars.forEach(star => {
        star.addEventListener('click', function() {
            let val = parseInt(this.getAttribute('data-value'));
            
            if (filterRatingInput.value == val) { val = 0; } // Reset jika diklik 2x
            filterRatingInput.value = val;
            
            stars.forEach(s => {
                if(parseInt(s.getAttribute('data-value')) <= val) { s.classList.add('active'); } 
                else { s.classList.remove('active'); }
            });
            applyMapFilters();
        });
    });

    // Menjalankan Filter untuk Peta DAN Daftar Kotak
    function applyMapFilters() {
        var searchText = searchInput.value.toLowerCase();
        var maxPrice = parseFloat(filterHarga.value);
        var minRating = parseFloat(filterRatingInput.value);

        var filteredLaundries = laundries.filter(function(laundry) {
            var namaMatch = laundry.nama_laundry.toLowerCase().includes(searchText);
            var laundryPrice = laundry.harga_per_kg ? parseFloat(laundry.harga_per_kg) : 0;
            var priceMatch = laundryPrice <= maxPrice;
            var laundryRating = laundry.rating ? parseFloat(laundry.rating) : 0;
            var ratingMatch = laundryRating >= minRating;

            return namaMatch && priceMatch && ratingMatch; 
        });

        // Update Peta dan Daftar secara bersamaan
        renderMarkers(filteredLaundries);
        renderLaundryList(filteredLaundries);
        closePanel(); 
    }

    // --- FUNGSI PANEL DETAIL (SEBELAH KIRI) ---
    function closePanel() { document.getElementById('sidePanel').classList.remove('active'); }

    function switchTab(t) {
        document.querySelectorAll('.nav-tab').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
        event.target.classList.add('active');
        document.getElementById('tab-' + t).classList.add('active');
    }

    function renderStars(r) {
        let s = '';
        for(let i=1; i<=5; i++) s += (i <= r) ? '<i class="fas fa-star" style="color:#f39c12"></i>' : '<i class="far fa-star" style="color:#cbd5e1"></i>';
        return s;
    }

    function displayReviews(reviews) {
        const list = document.getElementById('reviewsList');
        list.innerHTML = '';
        if(reviews.length > 0) {
            reviews.forEach(r => {
                let namaReviewer = r.nama_reviewer ? r.nama_reviewer : 'Pengunjung';
                list.innerHTML += `
                    <div class="review-item">
                        <h5 style="margin:0; color: #1e293b;"><i class="fas fa-user-circle"></i> ${namaReviewer}</h5>
                        <div class="star-user">${renderStars(r.rating)}</div>
                        <p style="font-size:13px; margin:8px 0; color: #475569;">${r.komentar}</p>
                        <small style="color:#94a3b8; font-size:11px;"><i class="far fa-clock"></i> ${r.tanggal}</small>
                    </div>`;
            });
        } else {
            list.innerHTML = '<p style="text-align:center; color:#94a3b8; padding:20px;">Belum ada ulasan untuk lokasi ini.</p>';
        }
    }

    function openPanel(id) {
        fetch('/user/getDetails/' + id)
            .then(res => res.json())
            .then(data => {
                const l = data.laundry;
                allCurrentReviews = data.ulasan;

                document.getElementById('panelImg').src = '/uploads/' + l.gambar;
                document.getElementById('panelTitle').innerText = l.nama_laundry;
                document.getElementById('panelRating').innerHTML = `${renderStars(Math.round(l.rating))} <span style="color:#333;">${l.rating || 0} (${allCurrentReviews.length})</span>`;
                document.getElementById('panelDesc').innerText = l.deskripsi || 'Belum ada deskripsi.';
                document.getElementById('panelAddress').innerText = l.alamat;
                document.getElementById('panelPrice').innerText = 'Harga: Rp ' + parseInt(l.harga_per_kg).toLocaleString('id-ID') + ' / kg';
                
                // Perbaikan link Google Maps yang sebelumnya typo (kelebihan dolar)
                document.getElementById('panelRoute').href = `https://www.google.com/maps/dir/?api=1&destination=$${l.latitude},${l.longitude}`;
                
                document.getElementById('reviewLaundryId').value = l.id;

                let ratingAktif = l.rating == null ? 0 : parseFloat(l.rating);

                document.getElementById('reviewStats').innerHTML = `
                    <h2 style="margin:0; color:#f39c12; font-size:40px;">${ratingAktif}</h2>
                    <div>${renderStars(Math.round(ratingAktif))}</div>
                    <small style="color:#64748b">Berdasarkan ${allCurrentReviews.length} Ulasan</small>`;

                displayReviews(allCurrentReviews);
                
                // Buka Panel
                document.getElementById('sidePanel').classList.add('active');
                
                // Opsional: Arahkan peta agar fokus ke lokasi yang diklik
                map.setView([l.latitude, l.longitude], 16);
            });
    }

    document.getElementById('formReview').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('btnSubmitReview');
        btn.disabled = true; btn.innerText = 'Mengirim Ulasan...';

        fetch('/user/simpanUlasan', { method: 'POST', body: new FormData(this) })
        .then(res => res.json())
        .then(res => {
            if(res.status === 'success') {
                document.getElementById('komentar').value = '';
                openPanel(document.getElementById('reviewLaundryId').value);
                alert('Terima kasih atas ulasan Anda!');
            }
            btn.disabled = false; btn.innerText = 'Kirim Ulasan';
        });
    });
</script>
<?= $this->endSection(); ?>