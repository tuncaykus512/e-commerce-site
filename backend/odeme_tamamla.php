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

try {
    $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}

$kullanici_id     = $_SESSION['kullanici_id'];
$siparis_id       = $_POST['siparis_id'] ?? null;
$odeme_yontemi    = $_POST['odeme_yontemi'] ?? null;
$islem_numarasi   = $_POST['islem_numarasi'] ?? '';
$kart_id          = $_POST['kart_id'] ?? '';
$kart_adi         = $_POST['kart_adi'] ?? null;
$kart_numarasi    = $_POST['kart_numarasi'] ?? null;
$son_kullanma_tarihi = $_POST['son_kullanma_tarihi'] ?? null;
$cvv              = $_POST['cvv'] ?? null;
$kart_tipi        = $_POST['kart_tipi'] ?? null;

$valid_yontemler = ['kredi kartı', 'paypal', 'banka havalesi'];
if (!$siparis_id || !$odeme_yontemi || !in_array($odeme_yontemi, $valid_yontemler)) {
    die("Geçersiz ödeme bilgileri.");
}

try {
    $db->beginTransaction();

    if ($odeme_yontemi === 'kredi kartı') {
        if ($kart_id !== '') {
            $stmtKart = $db->prepare("SELECT kart_id FROM kartlar WHERE kart_id = :kart_id AND kullanici_id = :kullanici_id");
            $stmtKart->execute(['kart_id' => $kart_id, 'kullanici_id' => $kullanici_id]);
            if (!$stmtKart->fetch()) {
                throw new Exception("Seçilen kayıtlı kart bulunamadı.");
            }

            if (!$cvv) {
                throw new Exception("CVV bilgisi eksik.");
            }

            $cvv_hash = password_hash($cvv, PASSWORD_DEFAULT);


            $stmtUpdate = $db->prepare("UPDATE kartlar SET cvv_hash = :cvv_hash WHERE kart_id = :kart_id");
            $stmtUpdate->execute([
                'cvv_hash' => $cvv_hash,
                'kart_id'  => $kart_id
            ]);

        } else {
            if (!$kart_adi || !$kart_numarasi || !$son_kullanma_tarihi || !$cvv || !$kart_tipi) {
                throw new Exception("Yeni kart bilgileri eksik.");
            }

            $kart_numarasi_hash = password_hash($kart_numarasi, PASSWORD_DEFAULT);
            $cvv_hash = password_hash($cvv, PASSWORD_DEFAULT);

            $stmtInsert = $db->prepare("INSERT INTO kartlar 
                (kullanici_id, kart_adi, kart_numarasi, son_kullanma_tarihi, kart_tipi, cvv_hash) 
                VALUES 
                (:kullanici_id, :kart_adi, :kart_numarasi, :son_kullanma_tarihi, :kart_tipi, :cvv_hash)");

            $stmtInsert->execute([
                'kullanici_id' => $kullanici_id,
                'kart_adi' => $kart_adi,
                'kart_numarasi' => $kart_numarasi_hash,
                'son_kullanma_tarihi' => $son_kullanma_tarihi,
                'kart_tipi' => $kart_tipi, 
                'cvv_hash' => $cvv_hash
            ]);

            $kart_id = $db->lastInsertId();
        }
    } else {
        $cvv_hash = null;
        $kart_id = null;
    }

    $stmtOdeme = $db->prepare("INSERT INTO odemeler 
        (odeme_yontemi, odeme_durumu, islem_numarasi, oluşturulma_tarihi, siparis_id, cvv_hash) 
        VALUES 
        (:odeme_yontemi, 'tamamlandı', :islem_numarasi, NOW(), :siparis_id, :cvv_hash)");

    $stmtOdeme->execute([
        'odeme_yontemi' => $odeme_yontemi,
        'islem_numarasi' => $islem_numarasi,
        'siparis_id' => $siparis_id,
        'cvv_hash' => $cvv_hash
    ]);

    $stmtSiparis = $db->prepare("UPDATE siparisler SET durum = 'beklemede' WHERE siparis_id = :siparis_id");
    $stmtSiparis->execute(['siparis_id' => $siparis_id]);

    $db->commit();

    echo "<script>alert('Ödeme başarılı! Sipariş tamamlandı.'); window.location.href='../pages/profil.php';</script>";

} catch (Exception $e) {
    $db->rollBack();
    die("Ödeme işlemi başarısız: " . $e->getMessage());
}
?>