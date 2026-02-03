<?php 
$conn = mysqli_connect("localhost","root","","sekolah");

if (mysqli_connect_errno()) {
    echo "database gagal" . mysqli_connect_error();
    exit();
}

?>