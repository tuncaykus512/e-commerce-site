<?php
session_start();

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

if (!isset($_SESSION['kullanici_id'])) {
    echo "Giriş yapmadan sipariş veremezsiniz.";
    exit;
}

$kullanici_id = $_SESSION['kullanici_id'];

$ad      = $_POST['ad'] ?? null;
$soyad   = $_POST['soyad'] ?? null;
$adres   = $_POST['adres'] ?? null;
$sehir   = $_POST['sehir'] ?? null;
$telefon = $_POST['telefon'] ?? null;


if (!$ad || !$soyad || !$adres || !$sehir || !$telefon) {
    echo "Lütfen tüm kargo bilgilerini girin.";
    exit;
}

$stmt = $db->prepare("SELECT s.urun_id, s.adet, u.fiyat 
                      FROM sepet s 
                      JOIN urunler u ON s.urun_id = u.urun_id 
                      WHERE s.kullanici_id = :kullanici_id");
$stmt->execute(['kullanici_id' => $kullanici_id]);
$sepet_urunler = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($sepet_urunler)) {
    echo "Sepetiniz boş. Sipariş verilemez.";
    exit;
}

$toplam_fiyat = 0;
foreach ($sepet_urunler as $item) {
    $toplam_fiyat += $item['fiyat'] * $item['adet'];
}

try {
    $db->beginTransaction();

    $siparisEkle = $db->prepare("INSERT INTO siparisler 
        (kullanici_id, toplam_fiyat, durum, ad, soyad, adres, sehir, telefon) 
        VALUES 
        (:kullanici_id, :toplam_fiyat, 'beklemede', :ad, :soyad, :adres, :sehir, :telefon)");
    
    $siparisEkle->execute([
        'kullanici_id' => $kullanici_id,
        'toplam_fiyat' => $toplam_fiyat,
        'ad'           => $ad,
        'soyad'        => $soyad,
        'adres'        => $adres,
        'sehir'        => $sehir,
        'telefon'      => $telefon
    ]);

    $siparis_id = $db->lastInsertId();

    $ekleSiparisUrun = $db->prepare("INSERT INTO siparis_urunleri (siparis_id, urun_id, adet, fiyat) 
                                     VALUES (:siparis_id, :urun_id, :adet, :fiyat)");
    foreach ($sepet_urunler as $urun) {
        $ekleSiparisUrun->execute([
            'siparis_id' => $siparis_id,
            'urun_id'    => $urun['urun_id'],
            'adet'       => $urun['adet'],
            'fiyat'      => $urun['fiyat']
        ]);
    }

    $temizle = $db->prepare("DELETE FROM sepet WHERE kullanici_id = :kullanici_id");
    $temizle->execute(['kullanici_id' => $kullanici_id]);

    $db->commit();

    echo "<script>alert('Sipariş başarıyla oluşturuldu.'); window.location.href='../pages/odeme.php?siparis_id=$siparis_id';</script>";

} catch (PDOException $e) {
    $db->rollBack();
    die("Sipariş oluşturulurken hata oluştu: " . $e->getMessage());
}
?>