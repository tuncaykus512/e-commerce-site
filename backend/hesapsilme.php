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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_password'])) {
    $girilen_şifre = $_POST['confirm_password'];

    $sql = "SELECT şifre FROM kullanicilar WHERE kullanici_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $kullanici_id);
    $stmt->execute();
    $stmt->bind_result($hashlenmis_şifre);
    $stmt->fetch();
    $stmt->close();

    if (!$hashlenmis_şifre) {
        die("Kullanıcı bulunamadı.");
    }

    if (password_verify($girilen_şifre, $hashlenmis_şifre)) {
        $sql = "DELETE FROM kullanici_log WHERE kullanici_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $kullanici_id);
        $stmt->execute();
        $stmt->close();
        
        $sql = "DELETE FROM kullanicilar WHERE kullanici_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $kullanici_id);
        if ($stmt->execute()) {
            $stmt->close();
            session_destroy();
            header("Location: ../index.html");
            exit;
        } else {
            echo "Hesap silme sırasında hata oluştu.";
        }
        $stmt->close();
    } else {
        echo "Şifre yanlış.";
    }
} else {
    header("Location: ../pages/profil.php");
    exit;
}

$conn->close();
?>