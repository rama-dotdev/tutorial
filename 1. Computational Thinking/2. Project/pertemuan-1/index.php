
<?php

// Data menu Kantin Latee
$menu = [
    "Nasi Goreng" => 15000,
    "Mie Ayam" => 12000,
    "Ayam Geprek" => 18000,
    "Es Teh" => 5000
];

// Data pelanggan
$nama = "Andi";
$nomorAntrean = 1;

// Fungsi 1: MEMESAN
function memesan(Array $menu, String $pilihan, Int $jumlah) {
    if (!isset($menu[$pilihan])) {
        echo "Menu tidak tersedia!";
        return false;
    }

    $total = $menu[$pilihan] * $jumlah;

    echo "=== PEMESANAN ===<br>";
    echo "Menu: $pilihan<br>";
    echo "Jumlah: $jumlah<br>";
    echo "Total: Rp$total<br>";

    return $total;  
}

// Fungsi 2: MEMBAYAR
function membayar(Int $total, Int $uang) {
    echo "<br>=== PEMBAYARAN ===<br>";

    if ($uang >= $total) {
        $kembalian = $uang - $total;
        echo "Pembayaran berhasil!<br>";
        echo "Kembalian: Rp$kembalian<br>";
        return true;
    } else {
        echo "Uang tidak mencukupi!<br>";
        return false;
    }
}

// Fungsi 3: MENGAMBIL
function mengambil(String $nama, Int $nomor, Bool $sudahBayar) {
    echo "<br>=== PENGAMBILAN ===<br>";

    if ($sudahBayar) {
        echo "Nama: $nama<br>";
        echo "Nomor antrean: $nomor<br>";
        echo "Silakan ambil pesanan Anda!";
    } else {
        echo "Pesanan belum dapat diambil!";
    }
}

// Alur Sistem
$total = memesan($menu, "Nasi Goreng", 2);

if ($total !== false) {
    $statusBayar = membayar($total, 50000);

    mengambil($nama, $nomorAntrean, $statusBayar);
}

?>
