<?php
// Mulai session untuk menyimpan data sementara
session_start();

// Hubungkan ke file config database
require_once 'config.php';

// Inisialisasi variabel
$search_results = [];
$hotels = [];
$villas = [];
$history = [];

// Ambil data hotel dari database
$sql_hotels = "SELECT * FROM hotels ORDER BY id DESC LIMIT 6";
$result_hotels = $conn->query($sql_hotels);

if ($result_hotels->num_rows > 0) {
    while($row = $result_hotels->fetch_assoc()) {
        $hotels[] = $row;
    }
}

// Ambil data villa dari database
$sql_villas = "SELECT * FROM villas ORDER BY id DESC LIMIT 6";
$result_villas = $conn->query($sql_villas);

if ($result_villas->num_rows > 0) {
    while($row = $result_villas->fetch_assoc()) {
        $villas[] = $row;
    }
}

// Ambil riwayat pencarian dari database
$sql_history = "SELECT * FROM search_history ORDER BY search_date DESC LIMIT 10";
$result_history = $conn->query($sql_history);

if ($result_history->num_rows > 0) {
    while($row = $result_history->fetch_assoc()) {
        $history[] = $row;
    }
}

// Proses pencarian jika form dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['search'])) {
    $search_query = $_POST['search_query'];
    $search_type = $_POST['search_type'];
    
    // Simpan ke riwayat pencarian
    $stmt = $conn->prepare("INSERT INTO search_history (search_query, search_type) VALUES (?, ?)");
    $stmt->bind_param("ss", $search_query, $search_type);
    $stmt->execute();
    
    // Cari di database berdasarkan tipe
    if ($search_type == 'hotel') {
        $sql = "SELECT * FROM hotels WHERE name LIKE ? OR location LIKE ?";
    } else {
        $sql = "SELECT * FROM villas WHERE name LIKE ? OR location LIKE ?";
    }
    
    $stmt = $conn->prepare($sql);
    $search_term = "%$search_query%";
    $stmt->bind_param("ss", $search_term, $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $search_results[] = $row;
        }
    }
    
    $_SESSION['search_results'] = $search_results;
    $_SESSION['search_type'] = $search_type;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelStay - Tempat Menginap Terbaik</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <h1 class="logo"><i class="fas fa-umbrella-beach"></i> TravelStay</h1>
            <p class="tagline">Temukan tempat menginap impianmu!</p>
        </header>

        <!-- Navigasi -->
        <nav class="navbar">
            <div class="nav-scroll_wrapper">
                
            <div class="nav-container">
                <a href="#" class="nav-link active" data-tab="home">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <a href="#" class="nav-link" data-tab="search">
                    <i class="fas fa-search"></i> Search
                </a>
                <a href="#" class="nav-link" data-tab="hotel">
                    <i class="fas fa-hotel"></i> Hotel
                </a>
                <a href="#" class="nav-link" data-tab="villa">
                    <i class="fas fa-house-user"></i> Villa
                </a>
                <a href="#" class="nav-link" data-tab="car-rental">
                    <i class="fas fa-car"></i> Car Rental
                </a>
                <a href="#" class="nav-link" data-tab="history">
                    <i class="fas fa-history"></i> History
                </a>
                <a href="#" class="nav-link" data-tab="favorite">
                    <i class="fas fa-heart"></i> Favorite
                </a>
                <a href="#" class="nav-link" data-tab="messages">
                    <i class="fas fa-envelope"></i> Messages
                    <span class="badge" id="message-count">0</span>
                </a>
                <a href="#" class="nav-link" data-tab="profile">
                    <i class="fas fa-user"></i> Profile
                </a>
                <a href="#" class="nav-link" data-tab="payment">
                    <i class="fas fa-credit-card"></i> Payment
                </a>
            </div>
            </div>

    <button class="nav-scroll-btn nav-scroll-left">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="nav-scroll-btn nav-scroll-right">
        <i class="fas fa-chevron-right"></i>
    </button>
        </nav>

        <!-- Konten Utama -->
        <main class="main-content">
            <!-- Halaman Beranda -->
            <section id="home" class="tab-content active">
                <div class="hero">
                    <h2>Selamat Datang di TravelStay!</h2>
                    <p>Cari dan temukan hotel atau villa terbaik untuk liburanmu.</p>
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Tempat Menginap" class="hero-image">
                </div>
                
                <div class="quick-info">
                    <div class="info-card">
                        <i class="fas fa-hotel fa-3x"></i>
                        <h3><?php echo count($hotels); ?> Hotel</h3>
                        <p>Tersedia untuk dipesan</p>
                    </div>
                    <div class="info-card">
                        <i class="fas fa-house-user fa-3x"></i>
                        <h3><?php echo count($villas); ?> Villa</h3>
                        <p>Tersedia untuk dipesan</p>
                    </div>
                    <div class="info-card">
                        <i class="fas fa-history fa-3x"></i>
                        <h3><?php echo count($history); ?> Pencarian</h3>
                        <p>Dalam riwayat</p>
                    </div>
                </div>
                
                <div class="how-to">
                    <h3>Cara Menggunakan:</h3>
                    <ol>
                        <li>Klik <strong>Search</strong> untuk mencari hotel/villa</li>
                        <li>Klik <strong>Hotel</strong> untuk melihat semua hotel</li>
                        <li>Klik <strong>Villa</strong> untuk melihat semua villa</li>
                        <li>Klik <strong>History</strong> untuk melihat riwayat pencarian</li>
                    </ol>
                </div>
            </section>

            <!-- Halaman Search -->
            <section id="search" class="tab-content">
                <h2><i class="fas fa-search"></i> Cari Tempat Menginap</h2>
                <form method="POST" class="search-form">
                    <div class="form-group">
                        <input type="text" name="search_query" placeholder="Cari hotel atau villa..." required>
                    </div>
                    <div class="form-group">
                        <label for="search_type">Cari di:</label>
                        <select name="search_type" id="search_type">
                            <option value="hotel">Hotel</option>
                            <option value="villa">Villa</option>
                        </select>
                    </div>
                    <button type="submit" name="search" class="btn">Cari Sekarang</button>
                </form>
                
                <?php if (!empty($search_results)): ?>
                <div class="results">
                    <h3>Hasil Pencarian untuk "<?php echo htmlspecialchars($_POST['search_query']); ?>"</h3>
                    <div class="cards">
                        <?php foreach($search_results as $result): ?>
                        <div class="card">
                            <div class="card-image">
                                <i class="fas <?php echo ($_SESSION['search_type'] == 'hotel') ? 'fa-hotel' : 'fa-house-user'; ?> fa-3x"></i>
                            </div>
                            <div class="card-content">
                                <h4><?php echo htmlspecialchars($result['name']); ?></h4>
                                <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($result['location']); ?></p>
                                <p><i class="fas fa-money-bill-wave"></i> Rp <?php echo number_format($result['price'], 0, ',', '.'); ?>/malam</p>
                                <p><i class="fas fa-star"></i> Rating: <?php echo $result['rating']; ?>/5</p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php elseif ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
                <div class="no-results">
                    <p>Tidak ditemukan hasil untuk "<?php echo htmlspecialchars($_POST['search_query']); ?>"</p>
                </div>
                <?php endif; ?>
            </section>

            <!-- Halaman Hotel -->
            <section id="hotel" class="tab-content">
                <h2><i class="fas fa-hotel"></i> Daftar Hotel</h2>
                <div class="cards">
                    <?php if (!empty($hotels)): ?>
                        <?php foreach($hotels as $hotel): ?>
                        <div class="card">
                            <div class="card-image">
                                <i class="fas fa-hotel fa-3x"></i>
                            </div>
                            <div class="card-content">
                                <h4><?php echo htmlspecialchars($hotel['name']); ?></h4>
                                <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($hotel['location']); ?></p>
                                <p><i class="fas fa-money-bill-wave"></i> Rp <?php echo number_format($hotel['price'], 0, ',', '.'); ?>/malam</p>
                                <p><i class="fas fa-star"></i> Rating: <?php echo $hotel['rating']; ?>/5</p>
                                <p><i class="fas fa-bed"></i> Tersedia: <?php echo $hotel['rooms']; ?> kamar</p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="no-data">Belum ada data hotel. Tambahkan data melalui database.</p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Halaman Villa -->
            <section id="villa" class="tab-content">
                <h2><i class="fas fa-house-user"></i> Daftar Villa</h2>
                <div class="cards">
                    <?php if (!empty($villas)): ?>
                        <?php foreach($villas as $villa): ?>
                        <div class="card">
                            <div class="card-image">
                                <i class="fas fa-house-user fa-3x"></i>
                            </div>
                            <div class="card-content">
                                <h4><?php echo htmlspecialchars($villa['name']); ?></h4>
                                <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($villa['location']); ?></p>
                                <p><i class="fas fa-money-bill-wave"></i> Rp <?php echo number_format($villa['price'], 0, ',', '.'); ?>/malam</p>
                                <p><i class="fas fa-star"></i> Rating: <?php echo $villa['rating']; ?>/5</p>
                                <p><i class="fas fa-users"></i> Kapasitas: <?php echo $villa['capacity']; ?> orang</p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="no-data">Belum ada data villa. Tambahkan data melalui database.</p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Halaman History -->
            <section id="history" class="tab-content">
                <h2><i class="fas fa-history"></i> Riwayat Pencarian</h2>
                <?php if (!empty($history)): ?>
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kata Kunci</th>
                                <th>Tipe</th>
                                <th>Tanggal Pencarian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1; ?>
                            <?php foreach($history as $item): ?>
                            <tr>
                                <td><?php echo $counter++; ?></td>
                                <td><?php echo htmlspecialchars($item['search_query']); ?></td>
                                <td>
                                    <span class="type-badge <?php echo $item['search_type']; ?>">
                                        <?php echo ucfirst($item['search_type']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d-m-Y H:i', strtotime($item['search_date'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="no-data">Belum ada riwayat pencarian.</p>
                <?php endif; ?>
                
                <div class="database-info">
                    <h3><i class="fas fa-database"></i> Info Database</h3>
                    <p>Aplikasi ini menyimpan data di database MySQL dengan 3 tabel:</p>
                    <ul>
                        <li><strong>hotels</strong> - Menyimpan data hotel</li>
                        <li><strong>villas</strong> - Menyimpan data villa</li>
                        <li><strong>search_history</strong> - Menyimpan riwayat pencarian</li>
                    </ul>
                    <p>Data akan tetap tersimpan meski browser ditutup (karena disimpan di server).</p>
                </div>
            </section>
        </main>

        <!-- CAR RENTAL -->
<section id="car-rental" class="tab-content">
    <h2><i class="fas fa-car"></i> Sewa Mobil</h2>
    <div class="filter-section">
        <div class="filter-group">
            <label for="car-type">Tipe Mobil:</label>
            <select id="car-type" class="filter-select">
                <option value="">Semua</option>
                <option value="MPV">MPV</option>
                <option value="SUV">SUV</option>
                <option value="City Car">City Car</option>
            </select>
        </div>
        <div class="filter-group">
            <label for="transmission">Transmisi:</label>
            <select id="transmission" class="filter-select">
                <option value="">Semua</option>
                <option value="Automatic">Automatic</option>
                <option value="Manual">Manual</option>
            </select>
        </div>
        <button class="btn filter-btn" onclick="filterCars()">
            <i class="fas fa-filter"></i> Filter
        </button>
    </div>
    
    <div class="cards" id="cars-container">
        <?php
        $sql_cars = "SELECT * FROM cars WHERE available = TRUE";
        $result_cars = $conn->query($sql_cars);
        
        if ($result_cars->num_rows > 0):
            while($car = $result_cars->fetch_assoc()):
        ?>
        <div class="card car-card" data-type="<?php echo $car['type']; ?>" data-transmission="<?php echo $car['transmission']; ?>">
            <div class="card-image">
                <i class="fas fa-car fa-3x"></i>
                <?php if($car['available']): ?>
                <span class="availability available">Tersedia</span>
                <?php else: ?>
                <span class="availability not-available">Tidak Tersedia</span>
                <?php endif; ?>
            </div>
            <div class="card-content">
                <h4><?php echo htmlspecialchars($car['name']); ?></h4>
                <p><i class="fas fa-car"></i> <?php echo htmlspecialchars($car['type']); ?></p>
                <p><i class="fas fa-cogs"></i> <?php echo htmlspecialchars($car['transmission']); ?></p>
                <p><i class="fas fa-users"></i> <?php echo $car['seats']; ?> Kursi</p>
                <p><i class="fas fa-money-bill-wave"></i> Rp <?php echo number_format($car['price_per_day'], 0, ',', '.'); ?>/hari</p>
                <div class="card-actions">
                    <button class="btn-small" onclick="rentCar(<?php echo $car['id']; ?>)">
                        <i class="fas fa-calendar-plus"></i> Sewa
                    </button>
                    <button class="btn-small btn-outline" onclick="addToFavorite('car', <?php echo $car['id']; ?>)">
                        <i class="fas fa-heart"></i> Favorit
                    </button>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
        <p class="no-data">Tidak ada mobil yang tersedia saat ini.</p>
        <?php endif; ?>
    </div>
</section>

<!-- FAVORITE -->
<section id="favorite" class="tab-content">
    <h2><i class="fas fa-heart"></i> Favorit Saya</h2>
    <div class="favorite-tabs">
        <button class="favorite-tab active" data-favorite-type="hotel">Hotel</button>
        <button class="favorite-tab" data-favorite-type="villa">Villa</button>
        <button class="favorite-tab" data-favorite-type="car">Mobil</button>
    </div>
    
    <div class="favorite-content">
        <div id="favorite-hotels" class="favorite-items active">
            <h3>Hotel Favorit</h3>
            <div class="cards">
                <!-- Hotel favorit akan ditampilkan di sini -->
            </div>
        </div>
        <div id="favorite-villas" class="favorite-items">
            <h3>Villa Favorit</h3>
            <div class="cards">
                <!-- Villa favorit akan ditampilkan di sini -->
            </div>
        </div>
        <div id="favorite-cars" class="favorite-items">
            <h3>Mobil Favorit</h3>
            <div class="cards">
                <!-- Mobil favorit akan ditampilkan di sini -->
            </div>
        </div>
    </div>
</section>

<!-- MESSAGES -->
<section id="messages" class="tab-content">
    <h2><i class="fas fa-envelope"></i> Pesan</h2>
    <div class="messages-container">
        <div class="contacts-list">
            <div class="contact active">
                <div class="contact-avatar">
                    <i class="fas fa-hotel"></i>
                </div>
                <div class="contact-info">
                    <h4>Hotel Grand Luxury</h4>
                    <p>Apakah kamar masih tersedia untuk...</p>
                </div>
                <div class="contact-time">10:30</div>
            </div>
            <div class="contact">
                <div class="contact-avatar">
                    <i class="fas fa-house-user"></i>
                </div>
                <div class="contact-info">
                    <h4>Villa Pantai Indah</h4>
                    <p>Terima kasih atas pemesanan!</p>
                </div>
                <div class="contact-time">Kemarin</div>
            </div>
        </div>
        
        <div class="chat-container">
            <div class="chat-header">
                <h3>Hotel Grand Luxury</h3>
                <button class="btn-small">
                    <i class="fas fa-phone"></i> Telepon
                </button>
            </div>
            <div class="chat-messages">
                <div class="message received">
                    <div class="message-content">
                        Halo! Ada yang bisa kami bantu?
                    </div>
                    <div class="message-time">10:00</div>
                </div>
                <div class="message sent">
                    <div class="message-content">
                        Apakah kamar masih tersedia untuk tanggal 25 Desember?
                    </div>
                    <div class="message-time">10:05</div>
                </div>
                <div class="message received">
                    <div class="message-content">
                        Iya, masih tersedia. Mau pesan berapa kamar?
                    </div>
                    <div class="message-time">10:30</div>
                </div>
            </div>
            <div class="chat-input">
                <input type="text" placeholder="Ketik pesan..." id="message-input">
                <button class="btn" onclick="sendMessage()">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- PROFILE -->
<section id="profile" class="tab-content">
    <h2><i class="fas fa-user"></i> Profil Saya</h2>
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fas fa-user-circle fa-5x"></i>
                <button class="btn-small" onclick="changeAvatar()">
                    <i class="fas fa-camera"></i> Ganti Foto
                </button>
            </div>
            <div class="profile-info">
                <h3 id="profile-name">Pengguna TravelStay</h3>
                <p id="profile-email">user@travelstay.com</p>
                <p><i class="fas fa-calendar"></i> Bergabung: Januari 2023</p>
            </div>
        </div>
        
        <div class="profile-form">
            <h3>Edit Profil</h3>
            <form id="profile-form">
                <div class="form-group">
                    <label for="full_name">Nama Lengkap</label>
                    <input type="text" id="full_name" name="full_name" placeholder="Masukkan nama lengkap">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan email">
                </div>
                <div class="form-group">
                    <label for="phone">Nomor Telepon</label>
                    <input type="tel" id="phone" name="phone" placeholder="Masukkan nomor telepon">
                </div>
                <button type="submit" class="btn">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </form>
        </div>
        
        <div class="profile-stats">
            <div class="stat-card">
                <i class="fas fa-history fa-2x"></i>
                <h4>Total Pencarian</h4>
                <p id="total-searches">12</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-heart fa-2x"></i>
                <h4>Favorit</h4>
                <p id="total-favorites">5</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-check fa-2x"></i>
                <h4>Pemesanan</h4>
                <p id="total-bookings">3</p>
            </div>
        </div>
    </div>
</section>

<!-- PAYMENT -->
<section id="payment" class="tab-content">
    <h2><i class="fas fa-credit-card"></i> Pembayaran</h2>
    <div class="payment-container">
        <div class="payment-methods">
            <h3>Metode Pembayaran</h3>
            <div class="method-cards">
                <div class="method-card active" data-method="credit-card">
                    <i class="fas fa-credit-card fa-2x"></i>
                    <span>Kartu Kredit</span>
                </div>
                <div class="method-card" data-method="bank-transfer">
                    <i class="fas fa-university fa-2x"></i>
                    <span>Transfer Bank</span>
                </div>
                <div class="method-card" data-method="e-wallet">
                    <i class="fas fa-wallet fa-2x"></i>
                    <span>E-Wallet</span>
                </div>
                <div class="method-card" data-method="virtual-account">
                    <i class="fas fa-mobile-alt fa-2x"></i>
                    <span>Virtual Account</span>
                </div>
            </div>
        </div>
        
        <div class="payment-form">
            <h3>Informasi Pembayaran</h3>
            <form id="payment-form">
                <div id="credit-card-form" class="payment-method-form active">
                    <div class="form-group">
                        <label for="card-number">Nomor Kartu</label>
                        <input type="text" id="card-number" placeholder="1234 5678 9012 3456" maxlength="19">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="expiry-date">Masa Berlaku</label>
                            <input type="text" id="expiry-date" placeholder="MM/YY">
                        </div>
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="password" id="cvv" placeholder="123" maxlength="3">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="card-name">Nama di Kartu</label>
                        <input type="text" id="card-name" placeholder="Nama Lengkap">
                    </div>
                </div>
                
                <div id="bank-transfer-form" class="payment-method-form">
                    <p>Transfer ke rekening berikut:</p>
                    <div class="bank-info">
                        <p><strong>Bank:</strong> BCA</p>
                        <p><strong>Nomor Rekening:</strong> 1234567890</p>
                        <p><strong>Atas Nama:</strong> TravelStay Indonesia</p>
                    </div>
                    <div class="form-group">
                        <label for="transfer-proof">Upload Bukti Transfer</label>
                        <input type="file" id="transfer-proof" accept="image/*">
                    </div>
                </div>
                
                <div id="e-wallet-form" class="payment-method-form">
                    <div class="form-group">
                        <label for="ewallet-type">Pilih E-Wallet</label>
                        <select id="ewallet-type">
                            <option value="gopay">GoPay</option>
                            <option value="ovo">OVO</option>
                            <option value="dana">DANA</option>
                            <option value="linkaja">LinkAja</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="ewallet-number">Nomor Telepon</label>
                        <input type="tel" id="ewallet-number" placeholder="08xxx">
                    </div>
                </div>
                
                <div class="payment-summary">
                    <h4>Ringkasan Pembayaran</h4>
                    <div class="summary-item">
                        <span>Hotel Grand Luxury (2 malam)</span>
                        <span>Rp 3.000.000</span>
                    </div>
                    <div class="summary-item">
                        <span>Pajak & Layanan</span>
                        <span>Rp 300.000</span>
                    </div>
                    <div class="summary-item total">
                        <span>Total Pembayaran</span>
                        <span>Rp 3.300.000</span>
                    </div>
                </div>
                
                <button type="submit" class="btn payment-btn">
                    <i class="fas fa-lock"></i> Bayar Sekarang
                </button>
            </form>
        </div>
    </div>
</section>

        <!-- Footer -->
        <footer class="footer">
            <p>Dibuat dengan <i class="fas fa-heart"></i> untuk Project Database</p>
            <p class="copyright">&copy; 2025 TravelStay - Semua hak dilindungi</p>
        </footer>
    </div>

    <script src="script.js"></script>
</body>
</html>