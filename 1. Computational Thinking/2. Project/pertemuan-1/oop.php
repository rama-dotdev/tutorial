
<?php

// ABSTRACT CLASS
abstract class AntreanKantin {

    // Fungsi abstrak
    abstract public function memesan();
    abstract public function membayar();
    abstract public function mengambil();
}

// CLASS TURUNAN
class KantinLatee extends AntreanKantin {

    private String $nama;
    private String $menu;
    private Int $harga;
    private Int $jumlah;
    private Int $uang;

    private Int $total;
    private Bool $statusBayar = false;

    // Constructor
    public function __construct(
        String $nama, String $menu, Int $harga, Int $jumlah, Int $uang
    ) {
        $this->nama = $nama;
        $this->menu = $menu;
        $this->harga = $harga;
        $this->jumlah = $jumlah;
        $this->uang = $uang;
    }

    // FUNGSI 1: MEMESAN
    public function memesan() {

        $this->total = $this->harga * $this->jumlah;

        echo "=== PEMESANAN ===<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Menu: " . $this->menu . "<br>";
        echo "Jumlah: " . $this->jumlah . "<br>";
        echo "Total: Rp" . $this->total . "<br>";
    }

    // FUNGSI 2: MEMBAYAR
    public function membayar() {

        echo "<br>=== PEMBAYARAN ===<br>";

        if ($this->uang >= $this->total) {

            $kembalian = $this->uang - $this->total;
            $this->statusBayar = true;

            echo "Pembayaran berhasil!<br>";
            echo "Kembalian: Rp" . $kembalian . "<br>";

        } else {

            echo "Uang tidak mencukupi!<br>";
        }
    }

    // FUNGSI 3: MENGAMBIL
    public function mengambil() {

        echo "<br>=== PENGAMBILAN ===<br>";

        if ($this->statusBayar) {

            echo "Nomor antrean: 001<br>";
            echo "Pesanan siap diambil!<br>";

        } else {

            echo "Pesanan belum dapat diambil!";
        }
    }
}

// MEMBUAT OBJECT
$pelanggan = new KantinLatee(
    "Andi",
    "Nasi Goreng",
    15000,
    2,
    50000
);

// MENJALANKAN PROGRAM
$pelanggan->memesan();
$pelanggan->membayar();
$pelanggan->mengambil();

?>
