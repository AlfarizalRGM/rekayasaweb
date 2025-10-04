<?php
// Koneksi ke database MySQL
$connect = mysqli_connect("localhost", "root", "", "id_wisata");

// Cek koneksi
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal: " . mysqli_connect_error();
    exit();
}

// Query ambil semua data dari tabel wisata
$sql = "SELECT * FROM wisata";
$result = mysqli_query($connect, $sql);

// Inisialisasi array kosong
$json_array = array();

// Loop data hasil query
while ($row = mysqli_fetch_assoc($result)) {
    $json_array[] = $row;
}

// Tampilkan hasil dalam format JSON
echo json_encode($json_array, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

// Tutup koneksi
mysqli_close($connect);
?>
