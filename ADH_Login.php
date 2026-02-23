<?php
include "config.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    // Admin Check
    if ($email == 'akyadav151947@gmail.com' && $pass == '321') {
        $_SESSION['admin'] = true;
        header("Location: ADH_Admin.php");
        exit();
    }

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $_SESSION['user'] = $result->fetch_assoc()['username'];
        header("Location: ADH_Home_Page.html");
    } else {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login – Art D Hope</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Rock+Salt&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #fafafa; color: #111; font-family: "Rock Salt"; }
        
        /* Exact Header Style from Homepage */
        .site-header { position: relative; padding: 20px 60px; background: #fafafa; border-bottom: 3px solid #000; }
        .site-header::before { content: ""; position: absolute; left: 0; right: 0; bottom: -4px; border-bottom: 2px dashed #000; transform: rotate(-1deg); pointer-events: none; }
        .header-inner { display: flex; align-items: center; gap: 20px; }
        .logo-box { width: 50px; height: 50px; background: #fff; border: 3px solid #000; display: flex; align-items: center; justify-content: center; position: relative; }
        .logo-box::before { content: ""; position: absolute; inset: -4px; border: 2px dashed #000; transform: rotate(9deg); pointer-events: none; }
        .logo-box img { width: 34px; height: 34px; object-fit: contain; }
        .logo-text { font-size: 26px; text-decoration: none; color: #111; }

        /* Responsive Split Layout */
        .split-container { display: flex; align-items: center; justify-content: space-between; padding: 40px 60px; gap: 40px; min-height: 70vh; }
        
        @media screen and (max-width: 992px) {
            .split-container { flex-direction: column; padding: 20px; gap: 30px; }
            .form-side, .image-side { width: 100%; }
            .community-img { max-width: 100%; height: auto; }
        }

        .form-side, .image-side { flex: 1; display: flex; justify-content: center; }

        /* Form Styling */
        .box { border: 3px solid #000; padding: 30px; background: #fff; position: relative; width: 100%; max-width: 400px; }
        .box::before { content: ""; position: absolute; inset: -8px; border: 2px dashed #000; transform: rotate(1deg); pointer-events: none; }
        h2 { font-size: 24px; margin-bottom: 20px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 2px solid #000; font-family: "Patrick Hand"; font-size: 20px; }
        button { width: 100%; background: #1f3c88; color: #fff; padding: 12px; border: 3px solid #000; font-family: "Rock Salt"; cursor: pointer; }
        
        /* Image Styling */
        .community-img { 
            width: 100%; 
            max-width: 420px; 
            height: 527px; 
            object-fit: cover; 
            /* border: 3px solid #000;  */
            transform: rotate(1deg); 
            /* background: #fff; */
        }

        /* Exact Footer Style from Homepage */
        footer { position: relative; padding: 20px 60px; display: flex; justify-content: space-between; align-items: center; border-top: 3px solid #000; margin-top: 40px; }
        footer::before { content: ""; position: absolute; left: 0; right: 0; top: -8px; border-top: 2px dashed #000; transform: rotate(1deg); pointer-events: none; }
        .footer-icons { display: flex; gap: 10px; }
        .info-box, .person-box { width: 22px; height: 22px; border: 2px solid #000; display: flex; align-items: center; justify-content: center; text-decoration: none; color: #000; }
        .socials { display: flex; gap: 12px; }
        .socials a { color: #111; font-size: 18px; }
    </style>
</head>
<body>

    <header class="site-header">
        <div class="header-inner">
            <div class="logo-box">
                <img src="STAR logo.jpeg" alt="Logo">
            </div>
            <a href="ADH_Home_Page.html" class="logo-text">Art D Hope</a>
        </div>
    </header>

    
    <div class="split-container">
        <div class="form-side">
            <div class="box">
                <h2>Welcome Back</h2>
                <form method="POST">
                    <input type="email" name="email" placeholder="Email Address" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit">ENTER</button>
                </form>
            </div>
        </div>

        <div class="image-side">
            <img src="login dis.png" class="community-img" alt="Join Community">
        </div>
    </div>

    <footer>
        <div class="footer-icons">
            <a href="ADH_Home_Page.html" class="info-box"><b>i</b></a>
            <a href="ADH_Contact.html" class="person-box">
                <span style="width: 6px; height: 6px; background: #000; border-radius: 50%;"></span>
                <span style="width: 10px; height: 6px; background: #000; border-radius: 6px 6px 0 0;"></span>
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