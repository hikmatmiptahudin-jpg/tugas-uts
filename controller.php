<?php
// Konfigurasi Database phpMyAdmin (MySQL)
$host   = 'localhost';
$dbname = 'bengkel_db';
$user   = 'root'; 
$pass   = '';     

$error = $success = $pdo = null;

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    $error = "Koneksi Gagal: " . $e->getMessage();
}

$action = $_GET['action'] ?? 'list';

// PROSES SIMPAN & UPDATE TRANSAKSI
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo && ($action === 'create' || $action === 'edit')) {
    $id        = $_POST['id'] ?? null;
    $jenis     = $_POST['type'] ?? 'in';
    $nama      = $_POST['itemName'] ?? '';
    $harga     = $_POST['price'] ?? 0;
    $jumlah    = $_POST['qty'] ?? 0;
    $tanggal   = $_POST['date'] ?? date('Y-m-d');
    $catatan   = $_POST['note'] ?? '';

    try {
        if ($action === 'edit' && $id) {
            $stmt = $pdo->prepare("UPDATE transaksi SET jenis=?, nama_barang=?, harga=?, jumlah=?, tanggal=?, catatan=? WHERE id=?");
            $stmt->execute([$jenis, $nama, $harga, $jumlah, $tanggal, $catatan, $id]);
            $success = "Transaksi berhasil diperbarui!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO transaksi (jenis, nama_barang, harga, jumlah, tanggal, catatan) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$jenis, $nama, $harga, $jumlah, $tanggal, $catatan]);
            $success = "Transaksi berhasil ditambahkan!";
        }
        // Redirect agar tidak double post saat refresh
        header("Location: index.php?success=" . urlencode($success));
        exit;
    } catch (PDOException $e) { 
        $error = "Gagal simpan: " . $e->getMessage(); 
    }
}

// PROSES AMBIL DATA UNTUK EDIT
$edit_data = [];
if ($action === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $edit_data = $stmt->fetch();
}

// PROSES HAPUS
if ($action === 'delete' && isset($_GET['id']) && $pdo) {
    try {
        $stmt = $pdo->prepare("DELETE FROM transaksi WHERE id=?");
        $stmt->execute([$_GET['id']]);
        header("Location: index.php?success=Data dihapus");
        exit;
    } catch (PDOException $e) { 
        $error = "Gagal hapus: " . $e->getMessage(); 
    }
}

// AMBIL DAFTAR TRANSAKSI
$transaksi_list = [];
if ($pdo) {
    $stmt = $pdo->query("SELECT * FROM transaksi ORDER BY tanggal DESC, id DESC");
    $transaksi_list = $stmt->fetchAll();
}

// Cek pesan sukses dari redirect
if (isset($_GET['success'])) $success = $_GET['success'];
?>