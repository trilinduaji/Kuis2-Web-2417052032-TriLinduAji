<?php
$nama_toko = "Warung Digital Unila";
function hitungTotal($harga_barang) {
    global $nama_toko;
    static $jumlah_transaksi = 0;
    $jumlah_transaksi++; 
    
    echo "<b>Selamat Datang di $nama_toko</b><br><br>";
    echo "Transaksi ke-" . $jumlah_transaksi . "<br>";
    echo "Harga Barang: Rp " . number_format($harga_barang, 0,',','.') . "<br>";
    echo "<hr><br>";
}
hitungTotal(15000);
hitungTotal(25000);
hitungTotal(50000);
?>