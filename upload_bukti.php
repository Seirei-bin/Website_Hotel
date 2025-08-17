<?php
header('Content-Type: application/json');
include 'db.php';

// Cek apakah form sudah dikirim dan file ada
if(isset($_POST['booking_email']) && isset($_FILES['bukti'])){

    $email = $_POST['booking_email'];

    // Direktori upload
    $uploadDir = 'uploads/';
    if(!is_dir($uploadDir)){
        mkdir($uploadDir, 0777, true);
    }

    // Buat nama file unik
    $fileName = basename($_FILES['bukti']['name']);
    $targetFile = $uploadDir . time() . '_' . $fileName;

    // Pindahkan file ke folder uploads
    if(move_uploaded_file($_FILES['bukti']['tmp_name'], $targetFile)){

        // Update database: set bukti + status LUNAS
        $stmt = $conn->prepare("UPDATE bookings SET bukti=?, status='LUNAS' WHERE email=?");
        if(!$stmt){
            echo json_encode(['success'=>false, 'message'=>'Prepare failed: '.$conn->error]);
            exit;
        }

        $stmt->bind_param("ss", $targetFile, $email);

        if($stmt->execute()){
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal update database.']);
        }
        $stmt->close();

    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal upload file.']);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Email atau file bukti tidak ada.']);
}

$conn->close();
?>
