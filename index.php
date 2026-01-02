<?php
include_once 'Akademik.php';
$mhs = new Mahasiswa(); $mk = new MataKuliah(); $nil = new Nilai();

if(isset($_POST['add_mhs'])) { $mhs->tambah($_POST['nim'], $_POST['nama'], $_POST['jurusan']); header("Location: index.php"); }
if(isset($_POST['add_mk'])) { $mk->tambah($_POST['kode'], $_POST['nama_mk'], $_POST['sks']); header("Location: index.php"); }
if(isset($_POST['add_nil'])) { $nil->tambah($_POST['id_mhs'], $_POST['id_mk'], $_POST['skor']); header("Location: index.php"); }

if(isset($_GET['del_mhs'])) { $mhs->hapus($_GET['del_mhs']); header("Location: index.php"); }
if(isset($_GET['del_mk'])) { $mk->hapus($_GET['del_mk']); header("Location: index.php"); }
if(isset($_GET['del_nil'])) { $nil->hapus($_GET['del_nil']); header("Location: index.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>SIAKAD - Sistem Akademik</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header><h1>SISTEM INFORMASI AKADEMIK (OOP)</h1></header>

        <div class="row">
            <div class="col card">
                <h2>Tambah Mahasiswa</h2>
                <form method="POST">
                    <input type="text" name="nim" placeholder="NIM" required>
                    <input type="text" name="nama" placeholder="Nama Lengkap" required>
                    <input type="text" name="jurusan" placeholder="Jurusan" required>
                    <button type="submit" name="add_mhs" class="btn-mhs">Simpan Mahasiswa</button>
                </form>
                <table class="styled-table">
                    <tr><th>NIM</th><th>Nama</th><th>Aksi</th></tr>
                    <?php $d = $mhs->tampil(); while($r = $d->fetch_assoc()): ?>
                    <tr><td><?=$r['nim']?></td><td><?=$r['nama']?></td>
                    <td><a href="edit_mhs.php?id=<?=$r['id']?>" class="btn-sm bg-edit">E</a>
                        <a href="index.php?del_mhs=<?=$r['id']?>" class="btn-sm bg-hapus" onclick="return confirm('Hapus?')">X</a></td></tr>
                    <?php endwhile; ?>
                </table>
            </div>

            <div class="col card">
                <h2>Tambah Mata Kuliah</h2>
                <form method="POST">
                    <input type="text" name="kode" placeholder="Kode MK" required>
                    <input type="text" name="nama_mk" placeholder="Nama Mata Kuliah" required>
                    <input type="number" name="sks" placeholder="SKS" required>
                    <button type="submit" name="add_mk" class="btn-mk">Simpan Mata Kuliah</button>
                </form>
                <table class="styled-table">
                    <tr><th>Kode</th><th>Nama MK</th><th>Aksi</th></tr>
                    <?php $d = $mk->tampil(); while($r = $d->fetch_assoc()): ?>
                    <tr><td><?=$r['kode_mk']?></td><td><?=$r['nama_mk']?></td>
                    <td><a href="edit_mk.php?id=<?=$r['id']?>" class="btn-sm bg-edit">E</a>
                        <a href="index.php?del_mk=<?=$r['id']?>" class="btn-sm bg-hapus" onclick="return confirm('Hapus?')">X</a></td></tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </div>

        <div class="card">
            <h2>Input Nilai Mahasiswa</h2>
            <form method="POST" style="display: flex; gap: 10px;">
                <select name="id_mhs" required><option value="">-- Pilih Mahasiswa --</option>
                    <?php $list = $mhs->tampil(); while($l = $list->fetch_assoc()) echo "<option value='{$l['id']}'>{$l['nama']}</option>"; ?>
                </select>
                <select name="id_mk" required><option value="">-- Pilih Mata Kuliah --</option>
                    <?php $list = $mk->tampil(); while($l = $list->fetch_assoc()) echo "<option value='{$l['id']}'>{$l['nama_mk']}</option>"; ?>
                </select>
                <select name="skor" required>
                    <option value="A">A</option><option value="B">B</option><option value="C">C</option><option value="D">D</option><option value="E">E</option>
                </select>
                <button type="submit" name="add_nil" class="btn-mhs" style="width: auto; padding: 0 20px;">Simpan Nilai</button>
            </form>
            <table class="styled-table">
                <tr><th>Nama Mahasiswa</th><th>Mata Kuliah</th><th>Nilai</th><th>Aksi</th></tr>
                <?php $d = $nil->tampil(); while($r = $d->fetch_assoc()): ?>
                <tr><td><?=$r['nama']?></td><td><?=$r['nama_mk']?></td><td><strong><?=$r['skor']?></strong></td>
                <td><a href="index.php?del_nil=<?=$r['id']?>" class="btn-sm bg-hapus">Hapus</a></td></tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>