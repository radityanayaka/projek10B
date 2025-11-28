<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input POST</title>
</head>
<body>

<h2>Data yang dikirim dengan metode POST</h2>

<?php
echo "NIM : " . $_POST['nim'] . "<br>";
echo "Nama : " . $_POST['nama'] . "<br>";
echo "Tempat Lahir : " . $_POST['tempat_lahir'] . "<br>";
echo "Tanggal Lahir  : " . $_POST['tanggal_lahir'] . "<br>";
echo "Umur  : " . $_POST['umur'] . "<br>";
echo "NO HP  : " . $_POST['no_hp'] . "<br>";
echo "Alamat : " . $_POST['alamat'] . "<br>";

/* menampilkan kota menggunakan if */
$kota = $_POST['kota'];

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
$jk = $_POST['jk'];

if ($jk == "Laki-laki") {
    echo "Jenis Kelamin : Laki-laki<br>";
} else {
    echo "Jenis Kelamin : Perempuan<br>";
}

/* menampilkan status menggunakan if */
$status = $_POST['status'];

if ($status == "Kawin") {
    echo "Status : Kawin<br>";
} else {
    echo "Status : Belum Kawin<br>";
}

/* menampilkan hobi */
echo "Hobi : ";
if (!empty($_POST['hobi'])) {
    echo implode(", ", $_POST['hobi']) . "<br>";
} else {
    echo "Tidak ada hobi dipilih<br>";
}

echo "Email : " . $_POST['email'] . "<br>";
?>
</body>
</html>