<?php
function curl($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($ch);
    curl_close($ch);
    return $output;
}

// Ambil data dari getWisata.php
$send = curl("http://localhost/rekayasaweb/pertemuan2/getWisata.php");

// Ubah JSON menjadi array asosiatif
$data = json_decode($send, TRUE);

// Tampilkan hasil dalam tabel HTML
echo "<h2>Data Wisata</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr style='background-color:#f2f2f2; font-weight:bold;'>
        <th>KOTA</th>
        <th>LANDMARK</th>
        <th>TARIF</th>
      </tr>";

foreach ($data as $row) {
    echo "<tr>";
    echo "<td>" . $row["kota"] . "</td>";
    echo "<td>" . $row["landmark"] . "</td>";
    echo "<td>" . $row["tarif"] . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
