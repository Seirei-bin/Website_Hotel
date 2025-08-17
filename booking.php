<?php
include 'db.php';

// Set header JSON
header('Content-Type: application/json');

// Ambil data dari form
$nama = $_POST['nama'] ?? '';
$email = $_POST['email'] ?? '';
$telepon = $_POST['telepon'] ?? '';
$checkin = $_POST['checkin'] ?? '';
$checkout = $_POST['checkout'] ?? '';
$tipe_kamar = $_POST['tipe_kamar'] ?? '';
$jumlah_malam = $_POST['jumlah_malam'] ?? 0;
$total_harga = $_POST['total_harga'] ?? 0;
$metode_pembayaran = $_POST['metode_pembayaran'] ?? '';

// Prepare query
$sql = "INSERT INTO bookings (nama, email, telepon, checkin, checkout, tipe_kamar, jumlah_malam, total_harga, metode_pembayaran) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => "Prepare failed: " . $conn->error]);
    exit;
}

$stmt->bind_param("ssssssids", $nama, $email, $telepon, $checkin, $checkout, $tipe_kamar, $jumlah_malam, $total_harga, $metode_pembayaran);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Booking berhasil']);
} else {
    echo json_encode(['success' => false, 'message' => "Booking gagal: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
