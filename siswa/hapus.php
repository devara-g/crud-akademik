<?php
include '../config/conn.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    $id = mysqli_real_escape_string($conn, $id);
    // Hapus data kelas
    $sql = "DELETE FROM siswa WHERE id = '$id'";
    mysqli_query($conn, $sql);
}

header('Location: siswa.php');
exit;