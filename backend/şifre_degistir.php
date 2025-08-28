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
$eski_şifre = $_POST['eski_şifre'] ?? '';
$yeni_şifre = $_POST['yeni_şifre'] ?? '';
$yeni_şifre_tekrar = $_POST['yeni_şifre_tekrar'] ?? '';

if ($yeni_şifre !== $yeni_şifre_tekrar) {
    die("Yeni şifreler uyuşmuyor.");
}

$sql = "SELECT şifre FROM kullanicilar WHERE kullanici_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $kullanici_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $mevcut_şifre_hashli = $row['şifre'];

    if (!password_verify($eski_şifre, $mevcut_şifre_hashli)) {
        die("Eski şifreniz hatalı.");
    }

    $yeni_şifre_hashli = password_hash($yeni_şifre, PASSWORD_DEFAULT);

    $update = $conn->prepare("UPDATE kullanicilar SET şifre = ? WHERE kullanici_id = ?");
    $update->bind_param("si", $yeni_şifre_hashli, $kullanici_id);
    if ($update->execute()) {
        echo "Şifre başarıyla değiştirildi.";
    } else {
        echo "Bir hata oluştu. Lütfen tekrar deneyin.";
    }
    $update->close();
} else {
    echo "Kullanıcı bulunamadı.";
}

$stmt->close();
$conn->close();
?>