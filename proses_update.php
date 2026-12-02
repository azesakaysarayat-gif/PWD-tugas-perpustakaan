<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data.php");
    exit;
}

$id            = isset($_POST["id"]) ? trim($_POST["id"]) : "";
$no_anggota    = isset($_POST["no_anggota"]) ? trim($_POST["no_anggota"]) : "";
$nama_lengkap  = isset($_POST["nama_lengkap"]) ? trim($_POST["nama_lengkap"]) : "";
$email         = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$no_hp         = isset($_POST["no_hp"]) ? trim($_POST["no_hp"]) : "";
$jenis_anggota = isset($_POST["jenis_anggota"]) ? trim($_POST["jenis_anggota"]) : "";
$alamat        = isset($_POST["alamat"]) ? trim($_POST["alamat"]) : "";

if (
    empty($id) ||
    empty($no_anggota) ||
    empty($nama_lengkap) ||
    empty($email) ||
    empty($no_hp) ||
    empty($jenis_anggota) ||
    empty($alamat)
) {
    die("Semua field wajib diisi.");
}

if (!ctype_digit((string) $id)) {
    die("ID tidak valid.");
}

if (strlen($no_anggota) > 15) {
    die("Nomor anggota maksimal 15 karakter.");
}

if (strlen($nama_lengkap) > 100) {
    die("Nama lengkap maksimal 100 karakter.");
}

$query = "UPDATE anggota SET 
            no_anggota = ?, 
            nama_lengkap = ?, 
            email = ?, 
            no_hp = ?, 
            jenis_anggota = ?, 
            alamat = ? 
          WHERE id = ?";

$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param(
    $stmt,
    "ssssssi",
    $no_anggota,
    $nama_lengkap,
    $email,
    $no_hp,
    $jenis_anggota,
    $alamat,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data.php");
    exit;
} else {
    die("Gagal mengupdate data: " . mysqli_stmt_error($stmt));
}
?>