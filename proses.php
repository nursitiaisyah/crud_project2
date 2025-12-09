<?php include 'koneksi.php';

// Proses Tambah
if (isset($_POST['tambah'])) {
	$nama = htmlspecialchars($_POST['nama']);
	$email = htmlspecialchars($_POST['email']);

	// 1. CEK DULU APAKAH EMAIL SUDAH ADA
	$check_stmt = $conn->prepare("SELECT id FROM siswa WHERE email = ?");
	$check_stmt->bind_param("s", $email);
	$check_stmt->execute();
	$check_stmt->store_result();

	// Jika jumlah baris > 0, berarti email sudah terdaftar
	if ($check_stmt->num_rows > 0) {
		header("Location: tambah.php?pesan=email_sudah_ada");
		exit();
	}
	$check_stmt->close();

	// 2. JIKA EMAIL BELUM ADA, LANJUTKAN PROSES INSERT
	$stmt = $conn->prepare("INSERT INTO siswa (nama, email) VALUES (?, ?) ");
	$stmt->bind_param("ss", $nama, $email);

	if($stmt->execute()) {
		header("Location: index.php?pesan=berhasil_tambah");
	} else {
		echo "Error: " . $conn->error;
	}

}

// Proses UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    
    $stmt = $conn->prepare("UPDATE siswa SET nama=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $nama, $email, $id);
    
    if ($stmt->execute()) {
        header("Location: index.php?pesan=berhasil_update");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
?>
