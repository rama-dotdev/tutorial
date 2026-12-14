<?php

// Variable
$nama = "Walid";
// echo $nama;
$nama = "Abdul Walid";
$umur = 28;
$umur = "28";
// echo $nama;

$nama_lengkap = "";
// $nama1 = "";
// $nama2 = "";
// $nama3 = "";

// Predefined Variables
print_r($GLOBALS);
print_r($_FILES);

// Tipe Data
// String
// Integer
// Float


?>
<html>
    <form action="">
        <input type="text" name="nama">
        <input type="email" name="email">
        <input type="password" name="password">
        <input type="file" name="my_file" accept=".pdf">
        <button type="submit">Simpan</button>
    </form>
</html>
