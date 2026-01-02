<?php
include_once 'Akademik.php';
$mk = new MataKuliah(); $d = $mk->ambilId($_GET['id']);
if(isset($_POST['upd'])) { $mk->update($_GET['id'], $_POST['kode'], $_POST['nama_mk'], $_POST['sks']); header("Location: index.php"); }
?>
<!DOCTYPE html><html><head><title>Edit</title><link rel="stylesheet" href="style.css"></head><body>
<div class="container" style="max-width: 500px; margin-top: 50px;">
    <div class="card"><h2>Edit Mata Kuliah</h2>
        <form method="POST">
            <input type="text" name="kode" value="<?=$d['kode_mk']?>">
            <input type="text" name="nama_mk" value="<?=$d['nama_mk']?>">
            <input type="number" name="sks" value="<?=$d['sks']?>">
            <button type="submit" name="upd" class="btn-mk">Update</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:10px;">Batal</a>
        </form>
    </div>
</div></body></html>