<?php
include 'koneksi.php';

$collection->updateOne(
	['nim' => $_POST['nim']],
	[
		'$set' => [
			'nama' => $_POST['nama'],
			'prodi' => $_POST['prodi'],
			'umur' => (int) $_POST['umur']
		]
	]
);

header('Location: index.php');
?>