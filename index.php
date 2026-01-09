<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Data Mahasiswa</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
		integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="container mt-4">
	<h3>Data Mahasiswa</h3>
	<a class="btn btn-primary mb-3" href="tambah.php">Tambah Mahasiswa</a>

	<table class="table table-bordered table-striped">
		<thead>
			<tr>
				<th>
					NIM
				</th>
				<th>
					Nama
				</th>
				<th>
					Prodi
				</th>
				<th>
					Umur
				</th>
				<th>
					Aksi
				</th>
			</tr>
		</thead>
		<tbody>
			<?php
			include 'koneksi.php';
			$data = $collection->find();
			foreach ($data as $mhs) {
				?>
				<tr>
					<td><?= $mhs['nim'] ?></td>
					<td><?= $mhs['nama'] ?></td>
					<td><?= $mhs['prodi'] ?></td>
					<td><?= $mhs['umur'] ?></td>
					<td>
						<a class="btn btn-warning btn-sm" href="edit.php?nim=<?= $mhs['nim'] ?>">Edit</a>
					</td>
					<td>
						<a class="btn btn-danger btn-sm" href="hapus.php?nim=<?= $mhs['nim'] ?>"
							onclick="return confirm('Yakin hapus data?')">Hapus</a>
					</td>
				<?php }

			?>
		</tbody>
	</table>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
		crossorigin="anonymous"></script>
</body>

</html>