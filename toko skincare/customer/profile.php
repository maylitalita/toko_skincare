<?php

include '../koneksi.php';

$query = mysqli_query($koneksi, "
    SELECT *
    FROM login
    WHERE id='$id'
");

$user = mysqli_fetch_assoc($query);

if (!$user) {
    echo "Profile belum dibuat";
    exit;
}
?>

<div class="bg-white rounded-4 shadow-sm">

  <div style="
    height:180px;
    background:linear-gradient(135deg,#ffd6e7,#ffeef5);
    border-radius:16px 16px 0 0
  "></div>

  <div class="p-4 d-flex align-items-center gap-4">
    
    <div style="
      width:90px;
      height:90px;
      border-radius:50%;
      background:#f8bbd0;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:36px;
      color:#fff;
      margin-top:-70px;
      border:4px solid #fff;
    ">
      👤
    </div>

    <div>
      <h5 class="fw-semibold mb-1">
        <?= htmlspecialchars($user['nama_depan'].' '.$user['nama_belakang']); ?>
      </h5>
      <p class="text-muted mb-0">
        <?= htmlspecialchars($user['bio'] ?? 'No bio yet'); ?>
      </p>
    </div>

    <div class="ms-auto">
      <a href="account.php?page=edit" class="btn btn-outline-secondary btn-sm">
        ✏ Edit profile
      </a>
    </div>

  </div>
</div>
