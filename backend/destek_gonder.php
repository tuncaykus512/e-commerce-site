<?php
session_start();

if (!isset($_SESSION['kullanici_id'])) {
    header("Location: ../pages/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kullanici_id = intval($_SESSION['kullanici_id']);
    $konu = trim($_POST['konu']);
    $mesaj = trim($_POST['mesaj']);

    if (empty($konu) || empty($mesaj)) {
        echo "Lütfen konu ve mesajı boş bırakmayın.";
        exit;
    }

    $conn = new mysqli("127.0.0.1", "root", "51eticaret51", "e-ticaret_sitesi");
    if ($conn->connect_error) {
        die("Veritabanı bağlantı hatası: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO destek_mesajlari (kullanici_id, konu, mesaj) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $kullanici_id, $konu, $mesaj);

    if ($stmt->execute()) {
        header("Location: ../pages/profil.php?mesaj=destek_gonderildi");
        exit;
    } else {
        echo "Mesaj gönderilemedi.";
    }

    $stmt->close();
    $conn->close();
}
?>