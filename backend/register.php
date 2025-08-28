<?php
$servername = "127.0.0.1";
$username = "root";
$password = "51eticaret51";
$dbname = "e-ticaret_sitesi";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}


$ad = $conn->real_escape_string($_POST['ad']);
$soyad = $conn->real_escape_string($_POST['soyad']);
$eposta = $conn->real_escape_string($_POST['eposta']);
$telefon = $_POST['telefon'];
$şifre = $_POST['şifre'];



if (empty($ad) || empty($soyad) || empty($eposta) || empty($telefon) || empty($şifre)) {
    die("Lütfen tüm alanları doldurun.");
}

$şifre_hash = password_hash($şifre, PASSWORD_DEFAULT);

$sqlCheck = "SELECT * FROM kullanicilar WHERE eposta = ?";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->bind_param("s", $eposta);
$stmtCheck->execute();
$result = $stmtCheck->get_result();

if ($result_check->num_rows > 0) {
    echo "Bu e-posta zaten kayıtlı!";
} else {
    $rol_id = 2;

    $sql_insert = "INSERT INTO kullanicilar (ad, soyad, eposta, şifre, rol_id, oluşturulma_tarihi) 
    VALUES ('$ad', '$soyad', '$eposta', '$şifre_hash', $rol_id, NOW())";

    if ($conn->query($sql_insert) === TRUE) {
        echo "Kayıt başarılı! Giriş sayfasına yönlendiriliyorsunuz...";
        header("Refresh:2; url=../pages/login.html");
    } else {
        echo "Kayıt sırasında hata oluştu: " . $conn->error;
    }
}

$conn->close();
?>