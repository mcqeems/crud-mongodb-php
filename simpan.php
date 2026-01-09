<?php
include 'koneksi.php';

$nimExists = $collection->findOne(['nim' => $_POST['nim']]);

if ($nimExists) {
	die('Error: NIM sudah terdaftar. <a href="tambah.php">Kembali</a>');
}

$data = [
	'nim' => $_POST['nim'],
	'nama' => $_POST['nama'],
	'prodi' => $_POST['prodi'],
	'umur' => (int) $_POST['umur']
];


$collection->insertOne($data);
header('Location: index.php');
?>