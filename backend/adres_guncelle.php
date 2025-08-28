<?php
session_start();
if (!isset($_SESSION['kullanici_id'])) {
    header("Location: ../pages/login.html");
    exit;
}

$kullanici_id = intval($_SESSION['kullanici_id']);

$il = $_POST['il'] ?? '';
$ilce = $_POST['ilce'] ?? '';
$mahalle = $_POST['mahalle'] ?? '';
$acik_adres = $_POST['acik_adres'] ?? '';
$posta_kodu = $_POST['posta_kodu'] ?? '';

if ($il && $ilce && $mahalle && $acik_adres && $posta_kodu) {
    $tam_adres = "$mahalle, $ilce, $il, $posta_kodu\n$acik_adres";

    $conn = new mysqli("127.0.0.1", "root", "51eticaret51", "e-ticaret_sitesi");
    if ($conn->connect_error) {
        die("Bağlantı hatası: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("UPDATE kullanicilar SET adres = ? WHERE kullanici_id = ?");
    $stmt->bind_param("si", $tam_adres, $kullanici_id);

    if ($stmt->execute()) {
        header("Location: ../pages/profil.php?durum=adres_guncellendi");
    } else {
        echo "Adres güncellenemedi.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Lütfen tüm alanları doldurun.";
}
?>
