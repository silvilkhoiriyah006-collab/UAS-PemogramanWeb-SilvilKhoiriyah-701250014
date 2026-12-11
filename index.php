<?php
require_once 'classes/Mahasiswa.php';
session_start();

// Siapkan penyimpanan data
if (!isset($_SESSION['data'])) {
    $_SESSION['data'] = [];
}
// Hapus data
if (isset($_GET['hapus'])) {
    $index = $_GET['hapus'];
    unset($_SESSION['data'][$index]);
    $_SESSION['data'] = array_values($_SESSION['data']);
    header("Location: index.php");
    exit;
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

// Hitung rata-rata kelas (pakai perulangan)
$total = 0;
foreach ($_SESSION['data'] as $m) {
    $total = $total + $m->hitungNilaiAkhir();
}
$jumlah = count($_SESSION['data']);

if ($jumlah > 0) {
    $rata = $total / $jumlah;
} else {
    $rata = 0;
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
            <div class="card mt-4">
    <div class="card-header bg-success text-white">Daftar Nilai Mahasiswa</div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Nilai Akhir</th>
                <th>Grade</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php if ($jumlah == 0) { ?>
                <tr>
                    <td colspan="7" class="text-center">Belum ada data.</td>
                </tr>
            <?php } ?>

            <?php foreach ($_SESSION['data'] as $i => $m) { ?>
                <tr>
                    <td><?php echo $i + 1; ?></td>
                    <td><?php echo $m->getNama(); ?></td>
                    <td><?php echo $m->getNim(); ?></td>
                    <td><?php echo $m->hitungNilaiAkhir(); ?></td>
                    <td><?php echo $m->getGrade(); ?></td>
                    <td><?php echo $m->getStatus(); ?></td>
                    <td>
                        <a href="?hapus=<?php echo $i; ?>" class="btn btn-sm btn-danger">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </table>

        <p>Jumlah mahasiswa: <?php echo $jumlah; ?> | Rata-rata kelas: <?php echo number_format($rata, 2); ?></p>
    </div>
</div>
        </div>
    </div>
</div>
</body>
</html>