
<?php
include '../config/conn.php';
$id_jurusan = $_GET['id_jurusan'];
$query = "DELETE FROM jurusan WHERE id_jurusan='$id_jurusan'";
$result = mysqli_query($conn, $query);
if ($result) {
    echo "<script>alert('Data berhasil dihapus!');window.location='jurusan.php';</script>";
} else {
    echo "<script>alert('Data gagal dihapus!');window.location='jurusan.php';</script>";
}
?>
