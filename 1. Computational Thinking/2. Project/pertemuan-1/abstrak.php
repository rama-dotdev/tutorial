<?php

abstract class AntreanKantin {

    abstract public function memesan();

    abstract public function membayar();

    abstract public function mengambil();
}

class KantinLatee extends AntreanKantin {

    public function memesan() {
        echo nl2br("Pesanan berhasil dibuat.\n");
    }

    public function membayar() {
        echo nl2br("Pembayaran berhasil diproses.\n");
    }

    public function mengambil() {
        echo nl2br("Silakan ambil makanan sesuai nomor antrean.\n");
    }
}

$kantin = new KantinLatee(); 

echo "Membuat Pesanan: ";
$kantin->memesan();

echo "Membuat Pembayaran: ";
$kantin->membayar();

echo "Mengambil Pesanan: ";
$kantin->mengambil();

?>