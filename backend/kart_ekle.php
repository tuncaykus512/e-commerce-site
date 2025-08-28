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

$kart_adi = trim($_POST['kart_adi'] ?? '');
$kart_numarasi = trim($_POST['kart_numarasi'] ?? '');
$son_kullanma_tarihi = trim($_POST['son_kullanma_tarihi'] ?? '');
$cvv = trim($_POST['cvv'] ?? '');
$kart_tipi = trim($_POST['kart_tipi'] ?? '');


if (!$kart_adi || !$kart_numarasi || !$son_kullanma_tarihi || !$cvv || !$kart_tipi) {
    die("Tüm alanları eksiksiz doldurmanız gerekiyor.");
}

$kart_hash = password_hash($kart_numarasi, PASSWORD_DEFAULT);
$cvv_hash = password_hash($cvv, PASSWORD_DEFAULT);

$olusturulma_tarihi = date('Y-m-d H:i:s');

$stmt = $conn->prepare("INSERT INTO kartlar (kullanici_id, kart_adi, kart_numarasi, son_kullanma_tarihi, kart_tipi, oluşturulma_tarihi, cvv_hash) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssss", $kullanici_id, $kart_adi, $kart_hash, $son_kullanma_tarihi, $kart_tipi, $olusturulma_tarihi, $cvv_hash);

if ($stmt->execute()) {
    header("Location: ../pages/profil.php?msg=Kart başarıyla eklendi");
    exit;
} else {
    echo "Kart eklenirken hata oluştu: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
