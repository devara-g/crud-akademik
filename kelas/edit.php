<?php
include '../config/conn.php';

$success = "";
$danger = "";

// Ambil data untuk pre-fill form
if (isset($_GET['id_kelas'])) {
    $id_kelas_get = mysqli_real_escape_string($conn, $_GET['id_kelas']);
    $sql_get = "SELECT * FROM kelas WHERE id_kelas = '$id_kelas_get'";
    $result_get = mysqli_query($conn, $sql_get);
    $row = mysqli_fetch_assoc($result_get);
}

// Update data
if (isset($_POST['update'])) {
    $id_kelas_lama = mysqli_real_escape_string($conn, $_POST['id_kelas_lama']);
    $id_kelas_baru = mysqli_real_escape_string($conn, $_POST['id_kelas']);
    $nama_kelas = mysqli_real_escape_string($conn, $_POST['nama_kelas']);

    $sql_update = "UPDATE kelas SET id_kelas = '$id_kelas_baru', nama_kelas = '$nama_kelas' WHERE id_kelas = '$id_kelas_lama'";
    $query_update = mysqli_query($conn, $sql_update);

    if ($query_update) {
        $success = "Data berhasil diupdate";
        // Refresh row data update
        $sql_get = "SELECT * FROM kelas WHERE id_kelas = '$id_kelas_baru'";
        $result_get = mysqli_query($conn, $sql_get);
        $row = mysqli_fetch_assoc($result_get);
    } else {
        $danger = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Siakad | WebDev School - Edit Kelas</title>
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../index.php">
                <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-laugh-wink"></i></div>
                <div class="sidebar-brand-text mx-3">SMKN 1 ciomas <sup>2</sup></div>
            </a>
            <hr class="sidebar-divider my-0">
            <li class="nav-item">
                <a class="nav-link" href="../index.php"><i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a>
            </li>
            <hr class="sidebar-divider">
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i><span>Data akademik</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="../siswa/siswa.php">Siswa</a>
                        <a class="collapse-item" href="../kelas/kelas.php">Kelas</a>
                        <a class="collapse-item" href="../jurusan/jurusan.php">Jurusan</a>
                    </div>
                </div>
            </li>
            <hr class="sidebar-divider d-none d-md-block">
            <div class="text-center d-none d-md-inline"><button class="rounded-circle border-0" id="sidebarToggle"></button></div>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3"><i class="fa fa-bars"></i></button>
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Admin</span>
                                <img class="img-profile rounded-circle" src="../img/undraw_profile.svg">
                            </a>
                        </li>
                    </ul>
                </nav>

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <h1 class="h3 mb-2 text-gray-800">Edit Data Kelas</h1>

                    <?php if ($success) { ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php } ?>
                    <?php if ($danger) { ?>
                        <div class="alert alert-danger"><?= $danger ?></div>
                    <?php } ?>

                    <form method="POST" action="">
                        <input type="hidden" name="id_kelas_lama" value="<?= $row['id_kelas'] ?>">
                        <div class="row mb-3">
                            <label for="id_kelas" class="col-sm-2 col-form-label">ID Kelas</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="id_kelas" name="id_kelas" value="<?= $row['id_kelas'] ?>" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="nama_kelas" class="col-sm-2 col-form-label">Nama Kelas</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" value="<?= $row['nama_kelas'] ?>" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary" name="update">Update</button>
                        <a href="kelas.php" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>

            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Siakad | WebDevSchool</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../js/sb-admin-2.min.js"></script>
</body>

</html>