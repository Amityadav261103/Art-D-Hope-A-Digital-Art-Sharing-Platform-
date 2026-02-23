<?php
include "config.php";
session_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin'])) { 
    header("Location: ADH_Login.php"); 
    exit(); 
}

if (isset($_GET['delete_art'])) {
    $id = intval($_GET['delete_art']);
    $conn->query("DELETE FROM artworks WHERE id=$id");
}
if (isset($_GET['delete_user'])) {
    $id = intval($_GET['delete_user']);
    $conn->query("DELETE FROM users WHERE id=$id");
}

$arts = $conn->query("SELECT * FROM artworks ORDER BY id DESC");
$users = $conn->query("SELECT * FROM users WHERE role='user'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel – Art D Hope</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Rock+Salt&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
 <style>
    /* ================= BASE STYLES ================= */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { background: #fafafa; color: #111; font-family: "Rock Salt"; }

    /* ================= HEADER & DIVIDERS ================= */
    .scribble-divider { position: relative; width: 100%; height: 0; margin: 40px 0; border-top: 3px solid #000; }
    .scribble-divider::before { content: ""; position: absolute; left: 0; right: 0; top: -6px; border-top: 2px dashed #000; transform: rotate(1.5deg); pointer-events: none; }
    .site-header { position: relative; padding: 20px 60px; background: #fafafa; border-bottom: 3px solid #000; }
    .site-header::before { content: ""; position: absolute; left: 0; right: 0; bottom: -4px; border-bottom: 2px dashed #000; transform: rotate(-1deg) translateX(-3px); pointer-events: none; }
    .header-inner { display: flex; align-items: center; gap: 20px; }
    .logo-box { width: 50px; height: 50px; background: #fff; display: flex; align-items: center; justify-content: center; }
    .logo-box img { width: 34px; height: 34px; object-fit: contain; }
    .nav-area { flex: 1; display: flex; justify-content: space-between; align-items: center; }
    .logo-text { font-family: "Rock Salt", cursive; font-size: 26px; text-decoration: none; color: #111; }
    .nav-links { display: flex; align-items: center; gap: 28px; font-size: 18px; }
    .nav-links a { text-decoration: none; color: #111; }
    .dual-border { position: relative; background: #fafafa; border: 3px solid #000; padding: 6px 14px; z-index: 0; }
    .logo-box.dual-border::before { content: ""; position: absolute; inset: -4px; border: 2px dashed #000; transform: rotate(9deg); pointer-events: none; z-index: 1; }

    /* ================= ADMIN SECTIONS ================= */
    .admin-container { padding: 40px 60px; }
    .admin-section { position: relative; background: #fff; border: 3px solid #000; padding: 30px; margin-bottom: 50px; }
    .admin-section::before { content: ""; position: absolute; inset: -8px; border: 2px dashed #000; transform: rotate(1deg); pointer-events: none; }
    h2 { font-size: 34px; margin-bottom: 20px; }

    /* ================= RESPONSIVE ADMIN PROFILE ================= */
    /* Container for side-by-side layout */
    .admin-flex-container {
        display: flex;
        align-items: center;
        gap: 50px;
        flex-wrap: wrap;
    }

    .photo-wrapper { 
        position: relative; 
        width: 350px; 
        height: 350px; 
        z-index: 0; 
        flex-shrink: 0; /* Prevents image from shrinking */
    }
    
    .admin-photo { width: 100%; height: 100%; border: 3px solid #000; object-fit: cover; background: #fff; position: relative; z-index: 2; }
    .photo-wrapper::before { content: ""; position: absolute; inset: -6px; border: 2px dashed #000; transform: rotate(-3deg); pointer-events: none; z-index: 1; }
    
    .info-text { flex: 1; min-width: 300px; }
    .info-text p { margin-bottom: 5px; font-size: 36px; color: #111;}
    .Admintext { font-family: 'Patrick Hand'; font-size: 28px; color: #221fd8; }
    .Admintext1 { font-family: 'Patrick Hand'; font-size: 36px; color: #221fd8; }

    /* Paper-style Corners */
    .corner { position: absolute; width: 32px; height: 32px; background: #fff; border: 2px solid #000; z-index: 5; }
    .tl { top: -6px; left: -6px; transform: rotate(-15deg); }
    .tr { top: -6px; right: -6px; transform: rotate(20deg); }
    .bl { bottom: -6px; left: -6px; transform: rotate(10deg); }
    .br { bottom: -6px; right: -6px; transform: rotate(-12deg); }

    /* ================= TABLES & INPUTS ================= */
    table { width: 100%; border-collapse: collapse; font-family: "Patrick Hand"; font-size: 22px; }
    th { text-align: left; border-bottom: 3px solid #000; padding: 10px; font-family: "Rock Salt"; font-size: 14px; }
    td { padding: 15px 10px; border-bottom: 1px solid #000; }
    .art-preview { width: 60px; height: 60px; object-fit: cover; border: 2px solid #000; }
    .btn-del { color: #ff0000; text-decoration: none; font-weight: bold; border: 2px solid #000; padding: 5px 10px; display: inline-block; transform: rotate(1deg); }
    .btn-del:hover { background: #000; color: #fff; }
    .vote-input { width: 60px; padding: 5px; border: 1px solid #000; font-family: 'Patrick Hand'; font-size: 18px; } #like, #dislike { text-align: center; }#like { color: #147214; } #dislike { color: #dd0b0b; }
    .save-btn { background: #000; color: #fff; border: none; padding: 5px 10px; cursor: pointer; font-family: 'Patrick Hand'; }

    /* ================= FOOTER ================= */
    footer { position: relative; padding: 20px 60px; display: flex; justify-content: space-between; align-items: center; border-top: 3px solid #000; margin-top: 40px; font-family: "Rock Salt"; font-size: 16px;}
    footer::before { content: ""; position: absolute; left: 0; right: 0; top: -8px; border-top: 2px dashed #000; transform: rotate(1deg); pointer-events: none; }
    .footer-icons { display: flex; gap: 10px; align-items: center; }
    .info-box, .person-box { width: 22px; height: 22px; border: 2px solid #000; display: flex; align-items: center; justify-content: center; text-decoration: none; color: #000; }
    .person-head { width: 6px; height: 6px; background: #000; border-radius: 50%; }
    .person-body { width: 10px; height: 6px; background: #000; border-radius: 6px 6px 0 0; }
    .socials { display: flex; gap: 12px; }
    .socials a { color: #111; font-size: 18px; text-decoration: none; }

    /* ================= MEDIA QUERY FOR MOBILE & SMALL SCREENS ================= */
    @media screen and (max-width: 992px) {
        .admin-flex-container {
            flex-direction: column;
            text-align: center;
            gap: 30px;
        }
        .photo-wrapper {
            margin: 0 auto;
        }
        .info-text {
            width: 100%;
        }
        .admin-container {
            padding: 20px;
        }
        .site-header {
            padding: 20px;
        }
    }
</style>
</head>
<body>
 <header class="site-header">
  <div class="header-inner">
    <div class="logo-box dual-border">
      <img src="STAR logo.jpeg" alt="Art D Hope Logo">
    </div>
    <div class="nav-area">
      <a href="ADH_Home_Page.html" class="logo-text">Art D Hope</a>
      <nav class="nav-links">
        <a href="ADH_Home_Page.html">Explore</a>
        <a href="upload.php">Upload</a>
      </nav>
    </div>
  </div>
</header>

  <div class="admin-container">
    <h2>Admin Control Panel</h2>
    <div class="scribble-divider"></div>

   <section class="admin-section">
    <h2 class="Admintext">Admin Information</h2>
    <div class="admin-flex-container">
        <div class="photo-wrapper">
            <div class="corner tl"></div><div class="corner tr"></div>
            <div class="corner bl"></div><div class="corner br"></div>
            <img src="MERA PHOTO.jpeg" alt="Admin" class="admin-photo">
        </div>
        <div class="info-text">
            <p><strong>Name:</strong> <span class="Admintext1">Admin</span></p>
            <p><strong>Email:</strong> <span class="Admintext1">akyadav151947@gmail.com</span></p>
            <p><strong>Role:</strong> <span class="Admintext1">Super Administrator</span></p>
            <p><strong>Phone:</strong> <span class="Admintext1">+91 80971 67040</span></p>
            <p style="margin-top: 15px; font-style: italic; font-size: 24px;">Manage your community's creativity below.</p>
        </div>
    </div>
</section>


    <section class="admin-section">
      <h2 class="Admintext">Registered Users</h2>
      <table>
        <tr><th>Username</th><th>Email</th><th>Action</th></tr>
        <?php while($u = $users->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($u['username']); ?></td>
          <td><?php echo htmlspecialchars($u['email']); ?></td>
          <td><a class="btn-del" href="?delete_user=<?php echo $u['id']; ?>">Delete User</a></td>
        </tr>
        <?php endwhile; ?>
      </table>
    </section>

    <section class="admin-section">
    <h2 class="Admintext">Uploaded Artworks</h2>
    <table>
        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Category</th>
            <th>Edit Votes (Likes / Dislikes)</th>
            <th>Action</th>
        </tr>
        <?php while($a = $arts->fetch_assoc()): ?>
        <tr>
            <td><img src="uploads/<?php echo $a['image']; ?>" class="art-preview"></td>
            <td><?php echo htmlspecialchars($a['title']); ?></td>
            <td><?php echo htmlspecialchars($a['category']); ?></td>
            <td>
                <form action="ADH_Update_Votes.php" method="POST" style="display: flex; gap: 10px;">
                    <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                    <input type="number" name="likes" value="<?php echo $a['likes']; ?>" class="vote-input" id="like">
                    <input type="number" name="dislikes" value="<?php echo $a['dislikes']; ?>" class="vote-input" id="dislike">
                    <!-- <button type="submit" class="save-btn">Update</button> -->
                </form>
            </td>
            <td><a class="btn-del" href="?delete_art=<?php echo $a['id']; ?>">Remove Art</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</section>
  </div>

  <footer>
    <div class="footer-icons">
      <a href="ADH_Home_Page.html" class="info-box"><b>i</b></a>
      <a href="ADH_Contact.html" class="person-box">
        <span class="person-head"></span>
        <span class="person-body"></span>
      </a>
    </div>
    <span>Thanks for visiting!</span>
    <div class="socials">
      <a href="mailto:akyadav151947@gmail.com"><i class="fa-sharp fa-regular fa-envelope"></i></a>
      <a href="https://www.instagram.com/xx_amit_09_/"><i class="fa-brands fa-instagram"></i></a>
      <a href="https://github.com/Amityadav261103"><i class="fa-brands fa-github"></i></a>
    </div>
  </footer>
</body>
</html>