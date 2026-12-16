
<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_smkmuh3_rpl");

if ($koneksi) {
    echo "Hore! Jembatan PHP ke MySQL Berhasil Tersambung!";
} else {
    echo "Waduh, Koneksi Gagal!";
}
?>
