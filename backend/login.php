<?php
session_start();

$servername = "127.0.0.1";
$username = "root";
$password = "51eticaret51";
$dbname = "e-ticaret_sitesi";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $eposta = isset($_POST['eposta']) ? trim($conn->real_escape_string($_POST['eposta'])) : '';
    $şifre = isset($_POST['şifre']) ? $_POST['şifre'] : '';

    if ($eposta === '' || $şifre === '') {
        echo "Eposta veya şifre eksik!";
        exit;
    }

    $sql = "SELECT * FROM kullanicilar WHERE eposta = '$eposta' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($şifre, $row['şifre'])) {
            $_SESSION['kullanici_id'] = $row['kullanici_id'];
            $_SESSION['eposta'] = $row['eposta'];
            $_SESSION['ad'] = $row['ad'];
            $_SESSION['rol_id'] = $row['rol_id']; 


            if ($row['rol_id'] === '1') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../index.php");
            }
            exit;
        } else {
            echo "Şifre yanlış!";
        }
    } else {
        echo "Kullanıcı bulunamadı!";
    }
} else {
    echo "Lütfen formu doldurun.";
}

$conn->close();
?>