<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input GET</title>
</head>
<body>

<h2>Data yang dikirim dengan metode GET</h2>

<?php
echo "NIM : " . $_GET['nim'] . "<br>";
echo "Nama : " . $_GET['nama'] . "<br>";
echo "Tempat Lahir : " . $_GET['tempat_lahir'] . "<br>";
echo "Tanggal Lahir  : " . $_GET['tanggal_lahir'] . "<br>";
echo "Umur  : " . $_GET['umur'] . "<br>";
echo "NO HP  : " . $_GET['no_hp'] . "<br>";
echo "Alamat : " . $_GET['alamat'] . "<br>";

/* menampilkan kota menggunakan if */
$kota = $_GET['kota'];

if ($kota == "Semarang") {
    echo "Kota : Semarang<br>";
} elseif ($kota == "Solo") {
    echo "Kota : Solo<br>";
} elseif ($kota == "Salatiga") {
    echo "Kota : Salatiga<br>";
} elseif ($kota == "Kudus") {
    echo "Kota : Kudus<br>";
} elseif ($kota == "Pekalongan") {
    echo "Kota : Pekalongan<br>";
}

/* menampilkan jenis kelamin menggunakan if */
$jk = $_GET['jk'];

if ($jk == "Laki-laki") {
    echo "Jenis Kelamin : Laki-laki<br>";
} else {
    echo "Jenis Kelamin : Perempuan<br>";
}

/* menampilkan status menggunakan if */
$status = $_GET['status'];

if ($status == "Kawin") {
    echo "Status : Kawin<br>";
} else {
    echo "Status : Belum Kawin<br>";
}

/* menampilkan hobi */
echo "Hobi : ";
if (!empty($_GET['hobi'])) {
    echo implode(", ", $_GET['hobi']) . "<br>";
} else {
    echo "Tidak ada hobi dipilih<br>";
}

echo "Email : " . $_GET['email'] . "<br>";
?>
</body>
</html>