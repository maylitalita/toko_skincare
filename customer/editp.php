<?php
if (isset($_POST['simpan'])) {

    $nama_depan    = mysqli_real_escape_string($koneksi, $_POST['nama_depan']);
    $nama_belakang = mysqli_real_escape_string($koneksi, $_POST['nama_belakang']);
    $gender        = $_POST['gender'] ?? null;
    $no_hp         = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $bio           = mysqli_real_escape_string($koneksi, $_POST['bio']);

    mysqli_query($koneksi, "
        UPDATE login SET
            nama_depan='$nama_depan',
            nama_belakang='$nama_belakang',
            gender='$gender',
            no_hp='$no_hp',
            bio='$bio'
        WHERE id='$id'
    ");

    exit;
}
?>

<div class="bg-white rounded-4 p-4 shadow-sm">
<h5 class="fw-semibold mb-4">Edit Profile</h5>

<form method="POST">

<div class="mb-3">
  <label>Nama Depan</label>
  <input type="text" name="nama_depan" class="form-control"
         value="<?= $user['nama_depan']; ?>">
</div>

<div class="mb-3">
  <label>Nama Belakang</label>
  <input type="text" name="nama_belakang" class="form-control"
         value="<?= $user['nama_belakang']; ?>">
</div>

<div class="mb-3">
  <label>Gender</label><br>
  <input type="radio" name="gender" value="Perempuan"
    <?= ($user['gender']=='Perempuan')?'checked':'' ?>> Perempuan
  &nbsp;
  <input type="radio" name="gender" value="Laki-laki"
    <?= ($user['gender']=='Laki-laki')?'checked':'' ?>> Laki-laki
</div>

<div class="mb-3">
  <label>No Handphone</label>
  <input type="text" name="no_hp" class="form-control"
         value="<?= $user['no_hp'] ?? ''; ?>">
</div>

<div class="mb-4">
  <label>Biodata</label>
  <textarea name="bio" class="form-control" rows="3"><?= $user['bio'] ?? ''; ?></textarea>
</div>

<button name="simpan" class="btn btn-danger">Simpan</button>
</form>
</div>