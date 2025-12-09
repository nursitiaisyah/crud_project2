<?php include "koneksi.php";?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Data Siswa 2</title>
	<link rel="stylesheet" href="style.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
<main>
	<h2 class="text-center fw-bold mt-4 mb-4">DATA SISWA</h2>
	<hr>
	<div class="container-fluid px-5">
		<a href="tambah.php" class="btn btn-primary">+ Tambah Siswa</a>
	<table class="table table-striped">
	<thead>
		<tr>
			<th>No</th>
			<th>Nama</th>
			<th>Email</th>
			<th>Aksi</th>
		</tr>
	</thead>
		<?php 
		$query = "SELECT * FROM siswa ORDER BY id DESC";
		$result = $conn->query($query);
		$no = 1;

		while ($row = $result->fetch_assoc()) {
			?>
			<tr>
				<td><?php echo $no++; ?></td>
				<td><?php echo htmlspecialchars($row['nama']); ?></td>
				<td><?php echo htmlspecialchars($row['email']); ?></td>
				<td>
					<a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm me-2"><i class="bi bi-pencil-square"></i>Edit</a>
					<a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
						onclick="return confirm('Yakin ingin menghapus?')"><i class="bi bi-trash"></i>Hapus</a>
				</td>
			</tr>
		<?php } ?>
	</table>
	</div>
</main>
<footer class="bg-primary text-white text-center py-2 mt-5">
    © 2025 Nur Siti Aisyah - Semua Hak Dilindungi
</footer>

</body>
</html>