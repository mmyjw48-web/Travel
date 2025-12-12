<?php
// Koneksi ke database MySQL (Laragon)
$servername = "localhost";
$username = "root";  // Username default Laragon
$password = "";      // Password default Laragon (kosong)
$dbname = "trav_db"; // Nama database yang dibuat

// Buat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

// Set charset ke UTF-8
$conn->set_charset("utf8");

// Jika tabel belum ada, buat tabel
function createTables($conn) {
    // Tabel hotels
    $sql_hotels = "CREATE TABLE IF NOT EXISTS hotels (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        location VARCHAR(100) NOT NULL,
        price INT(10) NOT NULL,
        rating DECIMAL(2,1) NOT NULL,
        rooms INT(4) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    // Tabel villas
    $sql_villas = "CREATE TABLE IF NOT EXISTS villas (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        location VARCHAR(100) NOT NULL,
        price INT(10) NOT NULL,
        rating DECIMAL(2,1) NOT NULL,
        capacity INT(4) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    // Tabel search_history
    $sql_history = "CREATE TABLE IF NOT EXISTS search_history (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        search_query VARCHAR(100) NOT NULL,
        search_type VARCHAR(10) NOT NULL,
        search_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";



// Tabel cars (untuk car rental)
$sql_cars = "CREATE TABLE IF NOT EXISTS cars (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type VARCHAR(50) NOT NULL,
    price_per_day INT(10) NOT NULL,
    transmission VARCHAR(20) NOT NULL,
    seats INT(2) NOT NULL,
    available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Tabel favorites (untuk menyimpan favorit)
$sql_favorites = "CREATE TABLE IF NOT EXISTS favorites (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(6),
    item_type VARCHAR(10) NOT NULL, -- hotel, villa, atau car
    item_id INT(6) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Tabel users (untuk profile)
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    profile_pic VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Tabel messages (untuk chat)
$sql_messages = "CREATE TABLE IF NOT EXISTS messages (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sender VARCHAR(100) NOT NULL,
    receiver VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    read_status BOOLEAN DEFAULT FALSE,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Tabel payments (untuk pembayaran)
$sql_payments = "CREATE TABLE IF NOT EXISTS payments (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(6),
    item_type VARCHAR(10) NOT NULL,
    item_id INT(6) NOT NULL,
    amount INT(10) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
    
    // Eksekusi query pembuatan tabel
    if ($conn->query($sql_hotels) === TRUE) {
        echo "<!-- Tabel hotels siap -->";
    }
    
    if ($conn->query($sql_villas) === TRUE) {
        echo "<!-- Tabel villas siap -->";
    }
    
    if ($conn->query($sql_history) === TRUE) {
        echo "<!-- Tabel search_history siap -->";
    }
    // Eksekusi semua query pembuatan tabel
$tables = [$sql_cars, $sql_favorites, $sql_users, $sql_messages, $sql_payments];
foreach ($tables as $sql) {
    $conn->query($sql);
}

// Tambahkan data contoh untuk cars jika kosong
$check_cars = $conn->query("SELECT COUNT(*) as count FROM cars");
$row = $check_cars->fetch_assoc();
if ($row['count'] == 0) {
    $car_samples = [
        "INSERT INTO cars (name, type, price_per_day, transmission, seats) VALUES ('Toyota Avanza', 'MPV', 350000, 'Automatic', 7)",
        "INSERT INTO cars (name, type, price_per_day, transmission, seats) VALUES ('Honda Brio', 'City Car', 250000, 'Manual', 5)",
        "INSERT INTO cars (name, type, price_per_day, transmission, seats) VALUES ('Toyota Fortuner', 'SUV', 650000, 'Automatic', 7)",
        "INSERT INTO cars (name, type, price_per_day, transmission, seats) VALUES ('Daihatsu Ayla', 'City Car', 200000, 'Manual', 5)",
        "INSERT INTO cars (name, type, price_per_day, transmission, seats) VALUES ('Mitsubishi Xpander', 'MPV', 500000, 'Automatic', 7)",
        "INSERT INTO cars (name, type, price_per_day, transmission, seats) VALUES ('Suzuki Ertiga', 'MPV', 400000, 'Manual', 7)"
    ];
    
    foreach ($car_samples as $sql) {
        $conn->query($sql);
    }
}

    // Cek jika tabel hotels kosong, tambahkan data contoh
    $check_hotels = $conn->query("SELECT COUNT(*) as count FROM hotels");
    $row = $check_hotels->fetch_assoc();
    if ($row['count'] == 0) {
        // Tambahkan data hotel contoh
        $hotel_samples = [
            "INSERT INTO hotels (name, location, price, rating, rooms) VALUES ('Hotel Grand Luxury', 'Bali', 1500000, 4.8, 50)",
            "INSERT INTO hotels (name, location, price, rating, rooms) VALUES ('Hotel Marina Bay', 'Jakarta', 1200000, 4.5, 120)",
            "INSERT INTO hotels (name, location, price, rating, rooms) VALUES ('Hotel Mountain View', 'Bandung', 800000, 4.2, 80)",
            "INSERT INTO hotels (name, location, price, rating, rooms) VALUES ('Hotel Sunset Beach', 'Lombok', 900000, 4.6, 60)",
            "INSERT INTO hotels (name, location, price, rating, rooms) VALUES ('Hotel City Center', 'Surabaya', 750000, 4.0, 100)",
            "INSERT INTO hotels (name, location, price, rating, rooms) VALUES ('Hotel Resort Paradise', 'Yogyakarta', 1100000, 4.7, 70)"
        ];
        
        foreach ($hotel_samples as $sql) {
            $conn->query($sql);
        }
    }
    
    // Cek jika tabel villas kosong, tambahkan data contoh
    $check_villas = $conn->query("SELECT COUNT(*) as count FROM villas");
    $row = $check_villas->fetch_assoc();
    if ($row['count'] == 0) {
        // Tambahkan data villa contoh
        $villa_samples = [
            "INSERT INTO villas (name, location, price, rating, capacity) VALUES ('Villa Pantai Indah', 'Bali', 2500000, 4.9, 8)",
            "INSERT INTO villas (name, location, price, rating, capacity) VALUES ('Villa Gunung Serenity', 'Bandung', 1800000, 4.7, 6)",
            "INSERT INTO villas (name, location, price, rating, capacity) VALUES ('Villa Danau Toba', 'Sumatera Utara', 2200000, 4.8, 10)",
            "INSERT INTO villas (name, location, price, rating, capacity) VALUES ('Villa Sawah Asri', 'Yogyakarta', 1500000, 4.5, 6)",
            "INSERT INTO villas (name, location, price, rating, capacity) VALUES ('Villa Kota Tua', 'Jakarta', 2000000, 4.6, 8)",
            "INSERT INTO villas (name, location, price, rating, capacity) VALUES ('Villa Bukit Hijau', 'Malang', 1300000, 4.4, 4)"
        ];
        
        foreach ($villa_samples as $sql) {
            $conn->query($sql);
        }
    }
}

// Panggil fungsi untuk membuat tabel
createTables($conn);
?>