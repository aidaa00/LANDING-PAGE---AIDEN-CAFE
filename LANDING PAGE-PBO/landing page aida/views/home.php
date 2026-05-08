<?php $menu = $menu ?? []; ?>

<!-- HERO SECTION -->
<section class="hero" id="home">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>Reog Ponorogo</h1>
        <p>Warisan Budaya Luhur Nusantara</p>
        <div class="hero-btn">
            <a href="#menu" class="btn-secondary">Lihat Galeri</a>
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section class="about">
    <h2>Sejarah Singkat</h2>
    <p>Reog adalah tarian tradisional dari Ponorogo, Jawa Timur. Kesenian ini menggambarkan pertempuran antara Singo Barong (Singa) dan Warok (Manusia).</p>
</section>

<!-- MENU / GALERI SECTION -->
<section class="menu" id="menu">
    <h2>Galeri Tari Reog</h2>
    <div class="grid">
        <?php foreach($menu as $m): ?>
        <div class="card">
            <div class="card-img">
                <!-- Memanggil gambar berdasarkan nama di array Menu.php -->
                <img src="assets/images/<?= $m['gambar']; ?>" alt="<?= $m['nama']; ?>">
            </div>
            <div class="card-body">
                <h3><?= $m['nama']; ?></h3>
                <p>Harga Tiket: <?= $m['harga']; ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- BOOKING SECTION -->
<section class="booking" id="booking">
    <div class="booking-container">
        <div class="booking-text">
            <h2>Reservasi Pertunjukan</h2>
            <p>Nikmati keindahan Tari Reog secara langsung. Pesan tiket anda sekarang!</p>
        </div>
        <form class="booking-form">
            <input type="text" placeholder="Nama Lengkap" required>
            <input type="email" placeholder="Email" required>
            <input type="date" required>
            <input type="time" required>
            <input type="number" placeholder="Jumlah Tiket" required>
            <button type="submit">Pesan Sekarang</button>
        </form>
    </div>
</section>