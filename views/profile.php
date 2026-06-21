<?php
session_start();

if (!isset($_SESSION["user"])) {
  header("location: login");
}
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
          $profileImagePath = __DIR__ . '/../public/images/profile.jpg';
          $displayImage = file_exists($profileImagePath) ? '/images/profile.jpg' : '/images/avatar.jpg';
        ?>

        <img 
          src="<?php echo $displayImage; ?>?t=<?php echo time(); ?>" 
          alt="Profile Picture" 
          class="profile-avatar">
       
        <div class="flex-col" style="gap: 3px;">
          <h1>Nott Nott</h1>
          <p class="role-badge">Admin</p>
        </div>
      </div>

      <?php if(isset($_GET["error"])): ?>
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
        <li><strong>Email:</strong> nott@example.com</li>
        <li><strong>Joined:</strong> June 2026</li>
        <li><strong>Location:</strong> South Korea</li>
      </ul>

      <form action="/logout" method="POST">
        <button class="btn-primary btn-logout">Logout</button>
      </form>
    </div>
  </div>
</body>
<script src="/js/fileupload.js"></script>
</html>