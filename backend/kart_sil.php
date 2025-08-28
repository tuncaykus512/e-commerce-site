<?php
session_start();

if (!isset($_SESSION['kullanici_id'])) {
    header("Location: ../pages/login.html");
    exit;
}

$servername = "127.0.0.1";
$username = "root";
$password = "51eticaret51";
$dbname = "e-ticaret_sitesi";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Veritabanı bağlantı hatası: " . $conn->connect_error);
}

$kullanici_id = intval($_SESSION['kullanici_id']);
$kart_id = intval($_POST['kart_id'] ?? 0);

if ($kart_id > 0) {
    $stmt = $conn->prepare("DELETE FROM kartlar WHERE kart_id = ? AND kullanici_id = ?");
    $stmt->bind_param("ii", $kart_id, $kullanici_id);
    if ($stmt->execute()) {
        header("Location: ../pages/profil.php?msg=Kart silindi");
    } else {
        echo "Kart silinirken hata oluştu.";
    }
    $stmt->close();
} else {
    echo "Geçersiz kart ID.";
}

$conn->close();
?>