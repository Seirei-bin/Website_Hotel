<?php
include 'db.php';

// Cek apakah ada booking_id di URL
if (!isset($_GET['booking_id'])) {
    die("Booking ID tidak ditemukan.");
}

$booking_id = intval($_GET['booking_id']);

// Ambil data booking
$stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if (!$booking) {
    die("Booking tidak ditemukan.");
}

// Proses form upload bukti
if (isset($_POST['upload_bukti'])) {
    $metode = $_POST['metode_pembayaran'];
    
    if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] === 0) {
        $folder_upload = "uploads/";
        if (!is_dir($folder_upload)) {
            mkdir($folder_upload, 0777, true);
        }

        $filename = uniqid() . "_" . $_FILES['bukti']['name'];
        $filepath = $folder_upload . $filename;

        if (move_uploaded_file($_FILES['bukti']['tmp_name'], $filepath)) {
            // Simpan ke database
            $stmt2 = $conn->prepare("INSERT INTO payments (booking_id, metode, bukti) VALUES (?, ?, ?)");
            $stmt2->bind_param("iss", $booking_id, $metode, $filename);
            $stmt2->execute();

            // Update status booking menjadi lunas
            $stmt3 = $conn->prepare("UPDATE bookings SET status = 'lunas' WHERE id = ?");
            $stmt3->bind_param("i", $booking_id);
            $stmt3->execute();

            echo "<p>Bukti pembayaran berhasil diupload. Terima kasih!</p>";
        } else {
            echo "<p>Gagal mengupload file.</p>";
        }
    } else {
        echo "<p>Harap pilih file bukti pembayaran.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Bukti Pembayaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Upload Bukti Pembayaran</h2>
    <p>Booking: <strong><?php echo htmlspecialchars($booking['nama']); ?></strong> | Total: <strong>Rp <?php echo number_format($booking['total_harga']); ?></strong></p>

    <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
            <select class="form-select" name="metode_pembayaran" id="metode_pembayaran" required>
                <option value="">-- Pilih Metode --</option>
                <option value="BCA">Bank BCA</option>
                <option value="Mandiri">Bank Mandiri</option>
                <option value="OVO">E-Wallet OVO</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="bukti" class="form-label">Upload Bukti Pembayaran</label>
            <input type="file" class="form-control" name="bukti" id="bukti" required>
        </div>

        <button type="submit" name="upload_bukti" class="btn btn-primary">Upload Bukti</button>
    </form>
</div>
</body>
</html>
