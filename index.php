<?php
require_once 'classes/Mahasiswa.php';
session_start();

// Siapkan penyimpanan data
if (!isset($_SESSION['data'])) {
    $_SESSION['data'] = [];
}

$pesan = "";
$error = [];

// Jika form dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $nim = trim($_POST['nim']);
    $tugas = $_POST['tugas'];
    $uts = $_POST['uts'];
    $uas = $_POST['uas'];

    // Validasi 1: semua field harus diisi
    if ($nama == "" || $nim == "" || $tugas == "" || $uts == "" || $uas == "") {
        $error[] = "Semua field wajib diisi.";
    }

    // Validasi 2: nilai harus 0 sampai 100
    if ($tugas != "" && $uts != "" && $uas != "") {
        if ($tugas < 0 || $tugas > 100 || $uts < 0 || $uts > 100 || $uas < 0 || $uas > 100) {
            $error[] = "Nilai harus antara 0 sampai 100.";
        }
    }

    // Validasi 3: NIM tidak boleh sama (pakai perulangan)
    foreach ($_SESSION['data'] as $m) {
        if ($m->getNim() == $nim) {
            $error[] = "NIM sudah terdaftar.";
        }
    }

    // Jika tidak ada error, simpan data
    if (count($error) == 0) {
        $mhs = new Mahasiswa($nama, $nim, $tugas, $uts, $uas);
        $_SESSION['data'][] = $mhs;

        $pesan = "Data " . $mhs->getNama() . " berhasil disimpan. Nilai akhir: "
               . $mhs->hitungNilaiAkhir() . ", Grade: " . $mhs->getGrade()
               . " (" . $mhs->getKeterangan() . ")";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>GradeHub - Pengelolaan Nilai Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h1 class="text-center">GradeHub</h1>
    <p class="text-center text-muted">Pusat Pengelolaan Nilai Mahasiswa</p>

    <div class="card">
        <div class="card-header bg-primary text-white">Input Data Mahasiswa</div>
        <div class="card-body">

            <?php foreach ($error as $e) { ?>
                <div class="alert alert-danger"><?php echo $e; ?></div>
            <?php } ?>

            <?php if ($pesan != "") { ?>
                <div class="alert alert-success"><?php echo $pesan; ?></div>
            <?php } ?>

            <form method="POST">
                <div class="mb-2">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control">
                </div>
                <div class="mb-2">
                    <label>NIM</label>
                    <input type="text" name="nim" class="form-control">
                </div>
                <div class="mb-2">
                    <label>Nilai Tugas</label>
                    <input type="number" name="tugas" class="form-control">
                </div>
                <div class="mb-2">
                    <label>Nilai UTS</label>
                    <input type="number" name="uts" class="form-control">
                </div>
                <div class="mb-2">
                    <label>Nilai UAS</label>
                    <input type="number" name="uas" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>

            <p class="mt-3">Jumlah data tersimpan: <?php echo count($_SESSION['data']); ?></p>
        </div>
    </div>
</div>
</body>
</html>