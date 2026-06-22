<?php

use App\Helpers\Auth;

$auth = Auth::check();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile</title>
  <link rel="stylesheet" href="/css/style.css">
</head>

<body>
  <div class="centered-layout">
    <div class="profile-container">
      <div class="items-center" style="gap: 12px;">

        <?php
        $photoName = $auth->photo ?? "avatar.jpg";
        $imageSrc = "/images/" . $photoName;
        ?>

        <img
          src="<?= $imageSrc ?>"
          alt="Profile Picture"
          class="profile-avatar">

        <div class="flex-col" style="gap: 3px;">
          <h1><?= $auth->name ?></h1>
          <p class="role-badge"><?= $auth->role ?></p>
        </div>
      </div>

      <?php if (isset($_GET["error"])): ?>
        <script>
          alert("Cannot Upload File");
        </script>
      <?php endif ?>

      <ul class="profile-detail">
        <li>
          <form
            action="/upload"
            method="POST"
            enctype="multipart/form-data"
            class="upload-form">
            <div class="file-upload-wrapper">
              <input type="file" name="photo" id="file-upload" accept="image/*" style="display: none;">
              <label for="file-upload" class="file-upload-btn">
                Choose Image
              </label>
              <span class="file-upload-txt">No File Choosen</span>
            </div>
            <button type="submit" class="btn-primary btn-upload">Upload</button>
          </form>
        </li>
        <li><strong>Email:</strong><?= $auth->email ?></li>
        <li>
          <strong>Joined:</strong>
          <?php
          $date = new DateTime($auth->created_at);
          echo $date->format('F j, Y');
          ?>
        </li>
        <li><strong>Location:</strong><?= $auth->address ?></li>
      </ul>

      <form action="/logout" method="POST">
        <button class="btn-primary btn-logout">Logout</button>
      </form>
    </div>
  </div>
</body>
<script src="/js/fileupload.js"></script>

</html>
