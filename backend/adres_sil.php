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

if (isset($_POST['adres_sil'])) {
    $sql = "UPDATE kullanicilar SET adres = NULL WHERE kullanici_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $kullanici_id);
    if ($stmt->execute()) {
        header("Location: ../pages/profil.php");
        exit;
    } else {
        echo "Adres silinirken hata oluştu.";
    }
    $stmt->close();
}

$conn->close();
?>