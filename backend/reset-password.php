<?php
$servername = "127.0.0.1";
$username = "root";
$password = "51eticaret51";
$dbname = "e-ticaret_sitesi";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

$eposta = $_POST['eposta'];
$ad = $_POST['ad'];
$soyad = $_POST['soyad'];
$telefon = $_POST['telefon'];
$yeni_şifre = $_POST['yeni_şifre'];


$hashed_password = password_hash($yeni_şifre, PASSWORD_DEFAULT);


$sql = "SELECT * FROM kullanicilar WHERE eposta = ? AND ad = ? AND soyad = ? AND telefon = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $eposta, $ad, $soyad, $telefon);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $update_sql = "UPDATE kullanicilar SET şifre = ? WHERE eposta = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ss", $hashed_password, $eposta);
    
    if ($update_stmt->execute()) {
        echo "Şifreniz başarıyla güncellendi.";
    } else {
        echo "Şifre güncellenemedi. Lütfen tekrar deneyin.";
    }
} else {
    echo "Bilgiler eşleşmedi. Lütfen doğru bilgileri girin.";
}

$conn->close();
?>