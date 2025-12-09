<?php include 'koneksi.php'; ?>

<?php
if (isset($_GET['pesan']) && $_GET['pesan'] == 'email_sudah_ada') {
    echo '<p style="color: red;">Error: Email yang Anda masukkan sudah terdaftar. Mohon gunakan email lain.</p>';
}

// Tambahkan juga untuk menampilkan error database jika ada
if (isset($_GET['error_msg'])) {
    echo '<p style="color: red;">Kesalahan Database: ' . htmlspecialchars($_GET['error_msg']) . '</p>';
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Tambah Siswa 2</title>
	<link rel="stylesheet" href="style.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
	<main>
	<h2 class="text-center fw-bold mt-4 mb-4">TAMBAH SISWA 2</h2>
	<hr>
	<div class="container-fluid px-5">
	<form action="proses.php" method="POST">

  	<div class="mb-3">
	    <label for="nama" class="form-label">Nama</label>
	    <input type="text" class="form-control" id="nama" name= "nama" placeholder="Masukkan Nama Lengkap" required>
  	</div>
    
  	<div class="mb-3">
	    <label for="email" class="form-label">Email</label>
	    <input type="email" class="form-control" id="email" name= "email" placeholder="Masukkan Email " required>
  	</div>

  	<button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
  	<a href="index.php" class="btn btn-danger">Kembali</a>
</form>
</div>
	</div>
	</main>
	<footer class="bg-primary text-white text-center py-2 mt-5">
    © 2025 Nur Siti Aisyah - Semua Hak Dilindungi
</footer>
</body>
</html>


