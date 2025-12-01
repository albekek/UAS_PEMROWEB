<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Basement-Main</title>
    <link rel="stylesheet" href="Home.css"/>
</head>

<body>
    <nav class="top">
        <div class="logo">Basement Kegelapan</div>
        <ul class="top-links">
            <li><a href="tambah_barang.php">Tambah Barang</a></li>
            <li><a href="list_barang.php">List</a></li>
            <li><a href="login.php" class="logout-link">Log Out</a></li> <!-- Backend ini-->
        </ul>
    </nav>

    <section class="back">
        <h1>Cari Barang digudang</h1>
        <p>Ketik nama barang Yang ingin dicari</p>
        <div class="search-box">
            <form class="search-form" action="list_barang.php" method="GET">
                <input type="text" name="search_query" placeholder="Nama Barang" value="" required />
                <button type="submit" name="search">Cari</button>
            </form>
        </div>
    </section>

    <section class="flights-results">
        <?php if (!empty($searchResults)): ?>
            <h2>Barang tersedia</h2>
            <?php foreach ($searchResults as $flight): ?> <!--Backend-->
                <div class="flight-card">
                    <div class="flight-info">
                        <h3><!-- Buatkan kode barangnya disini --></h3>
                        <p>Nama: </p>
                        <p>Harga: </p>
                        <p>Jumlah: </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php elseif (isset($_GET['search'])): ?>        
        <?php endif; ?>
            <section class="destinations">
                <h2>Admin Gudang</h2>
                <div class="destination-grid">
                    <div class="destination-card">
                        <img src="Aditod.jpeg" alt="Nitos similikitiw" />
                        <div class="card-info">
                            <h3>Nitos similikitiw</h3>
                            <p>Admin grup</p>
                        </div>
                    </div>
                    <div class="destination-card">
                        <img src="Rofi racing.jpeg" alt="Pembalap handal" />
                        <div class="card-info">
                            <h3>Rofi racing</h3>
                            <p>Anak imm</p>
                        </div>
                    </div>
                    <div class="destination-card">
                        <img src="Gambar Lama.jpg" alt="Madrid" />
                        <div class="card-info">
                            <h3>Madrid</h3>
                            <p>Spanyol</p>
                        </div>
                    </div>
                    <div class="destination-card">
                        <img src="bali-pagoda-sunrise-indonesia.jpg" alt="Bali" />
                        <div class="card-info">
                            <h3>Bali</h3>
                            <p>Indonesia</p>
                        </div>
                    </div>
                </div>
            </section>
    </section>
    
    <footer class="footer" style="text-align:center; padding:1rem; background:#555555; color:white; margin-top:2rem;">
        <p>&copy; 2025 Basement Kegelapan. All rights reserved.</p>
    </footer>

</body>

</html>