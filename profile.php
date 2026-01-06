<?php
$id = $_SESSION['id'];
$user = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM login WHERE id='$id'")
);
?>

<h4>Profil Saya</h4>
<hr>

<p><strong>Nama:</strong>
  <?= $user['nama_depan'].' '.$user['nama_belakang'] ?>
</p>

<p><strong>Email:</strong> <?= $user['email'] ?></p>
<p><strong>No HP:</strong> <?= $user['no_hp'] ?></p>
<p><strong>Bio:</strong> <?= $user['bio'] ?></p>