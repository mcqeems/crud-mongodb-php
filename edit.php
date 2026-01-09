<?php
include 'koneksi.php';
$mhs = $collection->findOne(['nim' => $_GET['nim']]);
?>
<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Edit Data Mahasiswa</title>
	<!-- Bootstrap CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<!-- Bootstrap Icons -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
	<style>
		body {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			min-height: 100vh;
			display: flex;
			align-items: center;
			padding: 20px;
		}

		.card {
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
			border: none;
		}

		.info-box {
			background: #f0f4ff;
			padding: 12px;
			border-radius: 5px;
			border-left: 4px solid #667eea;
		}

		.info-box p {
			color: #667eea;
			font-weight: 600;
			font-size: 15px;
			margin: 0;
		}

		.btn-primary {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			border: none;
			transition: transform 0.2s, box-shadow 0.2s;
		}

		.btn-primary:hover {
			background: linear-gradient(135deg, #5568d3 0%, #653a8b 100%);
			transform: translateY(-2px);
			box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
		}

		.btn-primary:active {
			transform: translateY(0);
		}

		.back-link {
			color: #667eea;
			text-decoration: none;
		}

		.back-link:hover {
			color: #5568d3;
			text-decoration: underline;
		}
	</style>
</head>

<body>
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-6">
				<div class="card">
					<div class="card-body p-4">
						<h2 class="card-title text-center mb-4">Edit Data Mahasiswa</h2>
						<form action="update.php" method="post">
							<div class="mb-3 info-box">
								<label class="form-label mb-1">NIM:</label>
								<p><?= $mhs['nim'] ?></p>
								<input type="hidden" name="nim" value="<?= $mhs['nim'] ?>">
							</div>
							<div class="mb-3">
								<label for="nama" class="form-label">Nama:</label>
								<input type="text" class="form-control" id="nama" name="nama" value="<?= $mhs['nama'] ?>" required>
							</div>
							<div class="mb-3">
								<label for="prodi" class="form-label">Prodi:</label>
								<input type="text" class="form-control" id="prodi" name="prodi" value="<?= $mhs['prodi'] ?>" required>
							</div>
							<div class="mb-3">
								<label for="umur" class="form-label">Umur:</label>
								<input type="number" class="form-control" id="umur" name="umur" value="<?= $mhs['umur'] ?>" required>
							</div>
							<div class="d-grid">
								<button type="submit" class="btn btn-primary btn-lg">
									<i class="bi bi-save"></i> Update
								</button>
							</div>
						</form>
						<div class="text-center mt-3">
							<a href="index.php" class="back-link">
								<i class="bi bi-arrow-left"></i> Kembali ke Daftar
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Bootstrap JS -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>