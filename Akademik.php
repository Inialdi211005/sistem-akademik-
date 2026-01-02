<?php
class Database {
    private $host = "localhost", $user = "root", $pass = "", $db = "db_kampus";
    protected $conn;
    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
        if ($this->conn->connect_error) die("Koneksi gagal: " . $this->conn->connect_error);
    }
}

class Mahasiswa extends Database {
    public function tampil() { return $this->conn->query("SELECT * FROM mahasiswa ORDER BY id DESC"); }
    public function tambah($nim, $nama, $jurusan) {
        return $this->conn->query("INSERT INTO mahasiswa (nim, nama, jurusan) VALUES ('$nim', '$nama', '$jurusan')");
    }
    public function hapus($id) { return $this->conn->query("DELETE FROM mahasiswa WHERE id=$id"); }
    public function ambilId($id) { return $this->conn->query("SELECT * FROM mahasiswa WHERE id=$id")->fetch_assoc(); }
    public function update($id, $nim, $nama, $jurusan) {
        return $this->conn->query("UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan' WHERE id=$id");
    }
}

class MataKuliah extends Database {
    public function tampil() { return $this->conn->query("SELECT * FROM matakuliah ORDER BY id DESC"); }
    public function tambah($kode, $nama, $sks) {
        return $this->conn->query("INSERT INTO matakuliah (kode_mk, nama_mk, sks) VALUES ('$kode', '$nama', $sks)");
    }
    public function hapus($id) { return $this->conn->query("DELETE FROM matakuliah WHERE id=$id"); }
    public function ambilId($id) { return $this->conn->query("SELECT * FROM matakuliah WHERE id=$id")->fetch_assoc(); }
    public function update($id, $kode, $nama, $sks) {
        return $this->conn->query("UPDATE matakuliah SET kode_mk='$kode', nama_mk='$nama', sks=$sks WHERE id=$id");
    }
}

class Nilai extends Database {
    public function tampil() {
        return $this->conn->query("SELECT nilai.*, mahasiswa.nama, matakuliah.nama_mk FROM nilai 
            JOIN mahasiswa ON nilai.id_mhs = mahasiswa.id 
            JOIN matakuliah ON nilai.id_mk = matakuliah.id ORDER BY nilai.id DESC");
    }
    public function tambah($id_mhs, $id_mk, $skor) {
        return $this->conn->query("INSERT INTO nilai (id_mhs, id_mk, skor) VALUES ($id_mhs, $id_mk, '$skor')");
    }
    public function hapus($id) { return $this->conn->query("DELETE FROM nilai WHERE id=$id"); }
}
?>