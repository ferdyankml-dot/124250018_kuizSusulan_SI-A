<?php
include "koneksi.php";

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$makanan = $_POST['pesanan'];
$jumlah = $_POST['jumlah'];
$catatan = $_POST['catatan'];

$sql = "INSERT INTO pesan(nama,alamat,makanan,jumlah,catatan) VALUES($nama,$alamat,$makanan,$jumlah,$catatan)";

$simpan = mysqli_query($konek,$sql);

if($simpan){
    header("location:index.php");
}else{  
    header("location:pemesanan.php?pesan=gagal");
}


?>