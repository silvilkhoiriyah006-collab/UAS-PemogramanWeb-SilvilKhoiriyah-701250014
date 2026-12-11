<?php
class Mahasiswa {
    // Property (private = encapsulation)
    private $nama;
    private $nim;
    private $tugas;
    private $uts;
    private $uas;

    // Constructor: dipanggil saat membuat object
    public function __construct($nama, $nim, $tugas, $uts, $uas) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->tugas = $tugas;
        $this->uts = $uts;
        $this->uas = $uas;
    }

    // Getter: untuk mengambil nilai property
    public function getNama() {
        return $this->nama;
    }

    public function getNim() {
        return $this->nim;
    }

    public function getTugas() {
        return $this->tugas;
    }

    public function getUts() {
        return $this->uts;
    }

    public function getUas() {
        return $this->uas;
    }

    // Method 1: hitung nilai akhir
    public function hitungNilaiAkhir() {
        $hasil = ($this->tugas * 0.3) + ($this->uts * 0.3) + ($this->uas * 0.4);
        return $hasil;
    }

    // Method 2: tentukan grade (if dan switch)
    public function getGrade() {
        $nilai = $this->hitungNilaiAkhir();

        if ($nilai >= 85) {
            $huruf = "A";
        } elseif ($nilai >= 75) {
            $huruf = "B";
        } elseif ($nilai >= 65) {
            $huruf = "C";
        } elseif ($nilai >= 50) {
            $huruf = "D";
        } else {
            $huruf = "E";
        }

        return $huruf;
    }

    // Method 3: keterangan grade (switch-case)
    public function getKeterangan() {
        $grade = $this->getGrade();

        switch ($grade) {
            case "A":
                return "Sangat Baik";
            case "B":
                return "Baik";
            case "C":
                return "Cukup";
            case "D":
                return "Kurang";
            default:
                return "Gagal";
        }
    }

    // Method 4: status kelulusan
    public function getStatus() {
        if ($this->hitungNilaiAkhir() >= 65) {
            return "Lulus";
        } else {
            return "Tidak Lulus";
        }
    }
}