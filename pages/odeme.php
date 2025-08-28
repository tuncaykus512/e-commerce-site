<?php
session_start();

if (!isset($_SESSION['kullanici_id'])) {
    header("Location: ../pages/login.html");
    exit;
}

$kullanici_id = $_SESSION['kullanici_id'];
$siparis_id = $_GET['siparis_id'] ?? null;

if (!$siparis_id) {
    die("Geçersiz sipariş ID.");
}

$servername = "127.0.0.1";
$username = "root";
$password = "51eticaret51";
$dbname = "e-ticaret_sitesi";

try {
    $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $db->prepare("SELECT kart_id, kart_adi, kart_numarasi, son_kullanma_tarihi, kart_tipi FROM kartlar WHERE kullanici_id = :kullanici_id");
    $stmt->execute(['kullanici_id' => $kullanici_id]);
    $kartlar = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Veritabanı hatası: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <title>Ödeme Sayfası</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 30px auto; }
        form { display: flex; flex-direction: column; gap: 10px; }
        input, select, button { padding: 8px; font-size: 16px; }
        button { background-color: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #218838; }
        label { font-weight: bold; }
    </style>
</head>
<body>

<h2>Ödeme Yap - Sipariş ID: <?= htmlspecialchars($siparis_id) ?></h2>

<form action="../backend/odeme_tamamla.php" method="post">
    <input type="hidden" name="siparis_id" value="<?= htmlspecialchars($siparis_id) ?>">

    <label for="odeme_yontemi">Ödeme Yöntemi:</label>
    <select name="odeme_yontemi" id="odeme_yontemi" required>
        <option value="">Seçiniz</option>
        <option value="kredi kartı">Kredi Kartı</option>
        <option value="paypal">PayPal</option>
        <option value="banka havalesi">Banka Havalesi</option>
    </select>

    <div id="kart_secimi" style="display:none; flex-direction: column; gap: 10px;">
        <label for="kart_id">Kayıtlı Kartlarınız:</label>
        <select name="kart_id" id="kart_id">
            <option value="">Yeni Kart Ekle</option>
            <?php foreach ($kartlar as $kart): ?>
                <option value="<?= $kart['kart_id'] ?>">
                    <?= htmlspecialchars($kart['kart_adi']) ?> - **** **** **** <?= substr($kart['kart_numarasi'], -4) ?> (<?= htmlspecialchars($kart['kart_tipi']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div id="krediKartBilgileri" style="display:none; flex-direction: column; gap: 10px;">
        <label for="kart_adi">Kart Sahibi Adı:</label>
        <input type="text" name="kart_adi" id="kart_adi" placeholder="Kart Sahibinin Adı">

        <label for="kart_numarasi">Kart Numarası:</label>
        <input type="text" name="kart_numarasi" id="kart_numarasi" placeholder="Kart Numarası" maxlength="16">

        <label for="son_kullanma_tarihi">Son Kullanma Tarihi (AA/YYYY):</label>
        <input type="text" name="son_kullanma_tarihi" id="son_kullanma_tarihi" placeholder="MM/YYYY">

        <label for="cvv">CVV:</label>
        <input type="password" name="cvv" id="cvv" placeholder="CVV" maxlength="4">

        <label for="kart_tipi">Kart Tipi:</label>
        <select name="kart_tipi" id="kart_tipi">
            <option value="">Seçiniz</option>
            <option value="Visa">Visa</option>
            <option value="Mastercard">Mastercard</option>
            <option value="American Express">American Express</option>
        </select>
    </div>

    <label for="islem_numarasi">İşlem Numarası (Opsiyonel, Havale/PayPal için):</label>
    <input type="text" name="islem_numarasi" id="islem_numarasi" placeholder="İşlem Numarası">

    <button type="submit">Ödemeyi Tamamla</button>
</form>

<script>
    const odemeYontemiSelect = document.getElementById('odeme_yontemi');
    const kartSecimiDiv = document.getElementById('kart_secimi');
    const krediKartBilgileriDiv = document.getElementById('krediKartBilgileri');
    const kartIdSelect = document.getElementById('kart_id');

    odemeYontemiSelect.addEventListener('change', () => {
        if (odemeYontemiSelect.value === 'kredi kartı') {
            kartSecimiDiv.style.display = 'flex';
            krediKartBilgileriDiv.style.display = 'flex';
            setKartBilgileriZorunlu(true);
        } else {
            kartSecimiDiv.style.display = 'none';
            krediKartBilgileriDiv.style.display = 'none';
            setKartBilgileriZorunlu(false);
        }
    });

    kartIdSelect.addEventListener('change', () => {
        if (kartIdSelect.value === '') {
            krediKartBilgileriDiv.style.display = 'flex';
            setKartBilgileriZorunlu(true);
            temizleKartBilgileri();
        } else {
            krediKartBilgileriDiv.style.display = 'none';
            setKartBilgileriZorunlu(false);
        }
    });

    function setKartBilgileriZorunlu(zorunlu) {
        document.getElementById('kart_adi').required = zorunlu;
        document.getElementById('kart_numarasi').required = zorunlu;
        document.getElementById('son_kullanma_tarihi').required = zorunlu;
        document.getElementById('cvv').required = zorunlu;
        document.getElementById('kart_tipi').required = zorunlu;
    }

    function temizleKartBilgileri() {
        document.getElementById('kart_adi').value = '';
        document.getElementById('kart_numarasi').value = '';
        document.getElementById('son_kullanma_tarihi').value = '';
        document.getElementById('cvv').value = '';
        document.getElementById('kart_tipi').value = '';
    }
</script>

</body>
</html>
