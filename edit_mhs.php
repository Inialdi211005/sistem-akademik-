<?php
include_once 'Akademik.php';
$mhs = new Mahasiswa(); $d = $mhs->ambilId($_GET['id']);
if(isset($_POST['upd'])) { $mhs->update($_GET['id'], $_POST['nim'], $_POST['nama'], $_POST['jurusan']); header("Location: index.php"); }
?>
<!DOCTYPE html><html><head><title>Edit</title><link rel="stylesheet" href="style.css"></head><body>
<div class="container" style="max-width: 500px; margin-top: 50px;">
    <div class="card"><h2>Edit Mahasiswa</h2>
        <form method="POST">
            <input type="text" name="nim" value="<?=$d['nim']?>">
            <input type="text" name="nama" value="<?=$d['nama']?>">
            <input type="text" name="jurusan" value="<?=$d['jurusan']?>">
            <button type="submit" name="upd" class="btn-mhs">Update</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:10px;">Batal</a>
        </form>
    </div>
</div></body></html>