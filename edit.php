<?php
include "koneksi.php";

$id = $_GET['id'];
$query = $conn->prepare("SELECT * FROM siswa WHERE id= ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>EDIT SISWA 2</title>
	<link rel="stylesheet" href="style.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
	<main>
		<h2 class="text-center fw-bold mt-4 mb-4">EDIT DATA SISWA 2</h2>
		<hr>
		<div class="container-fluid px-5">
			<form action="proses.php" method="POST">
				<input type="hidden" name="id" value="<?php echo $data['id']; ?>">

				<!-- Nama -->
				<div class="mb-3">
					<label for="nama" class="form-label">Nama</label>
            		<input type="text" class="form-control" id="nama" name= "nama" value="<?php echo $data['nama']; ?>" required>      
            	</div>
            	<!-- Email -->
				<div class="mb-3">
					    <label for="email" class="form-label">Email</label>
            			<input type="text" class="form-control" id="email" name= "email" value="<?php echo $data['email']; ?>" required>          			
				</div>

				
				<button type="submit" name="update" class="btn btn-primary">Update</button>
				  	<a href="index.php" class="btn btn-danger">Kembali</a>
			</form>
		</div>
	</main>
<footer class="bg-primary text-white text-center py-2 mt-5">
    © 2025 Nur Siti Aisyah - Semua Hak Dilindungi
</footer>
</body>
</html>