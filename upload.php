<?php
include "config.php";

if(isset($_POST['upload'])) {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $imageName = $_FILES['image']['name'];
    $tempName = $_FILES['image']['tmp_name'];
    $folder = "uploads/" . $imageName;

    move_uploaded_file($tempName, $folder);
    $sql = "INSERT INTO artworks (title, category, image)
            VALUES ('$title', '$category', '$imageName')";
    $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Art - Art D Hope</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Rock+Salt&display=swap" rel="stylesheet">
    <style>
        /* ================= SHARED CORE STYLES ================= */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #fafafa; color: #111; font-family: "Rock Salt", cursive; }
        
        /* ================= SHARED HEADER ================= */
        .site-header {
            position: relative;
            padding: 20px 60px;
            background: #fafafa;
            border-bottom: 3px solid #000;
            margin-bottom: 40px;
        }
        .site-header::before {
            content: ""; position: absolute; left: 0; right: 0; bottom: -4px;
            border-bottom: 2px dashed #000; transform: rotate(-1deg); pointer-events: none;
        }
        .header-inner { display: flex; align-items: center; justify-content: space-between; }
        .logo-text { font-size: 26px; text-decoration: none; color: #111; }
        .nav-links a { text-decoration: none; color: #111; font-size: 18px; margin-left: 28px; }

        /* ================= UPLOAD FORM STYLES ================= */
        .upload-container {
            max-width: 600px;
            margin: 60px auto;
            padding: 40px;
            position: relative;
            background: #fff;
            border: 3px solid #000;
        }
        /* The signature "Scribble" border for the container */
        .upload-container::before {
            content: ""; position: absolute; inset: -10px;
            border: 2px dashed #000; transform: rotate(-1.5deg); pointer-events: none;
        }

        h2 { font-size: 28px; margin-bottom: 30px; text-align: center; }

        .form-group { margin-bottom: 25px; display: flex; flex-direction: column; }
        
        label { font-size: 18px; margin-bottom: 10px; }

        /* Hand-drawn style inputs */
        input[type="text"], select, input[type="file"] {
            font-family: "Patrick Hand", cursive;
            font-size: 20px;
            padding: 10px;
            border: 2px solid #000;
            background: transparent;
            outline: none;
        }

        /* The Scribble Button Styling */
        .upload-btn {
            display: block;
            width: 100%;
            margin-top: 20px;
            padding: 14px;
            font-family: "Rock Salt", cursive;
            font-size: 20px;
            background: #1f3c88;
            color: #fff;
            border: 3px solid #000;
            cursor: pointer;
            position: relative;
        }
        .upload-btn::before {
            content: ""; position: absolute; inset: -6px;
            border: 2px dashed #000; transform: rotate(2deg); pointer-events: none;
        }
        .upload-btn:hover { background: #162d66; }
    </style>
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="ADH_Home_Page.html" class="logo-text">Art D Hope</a>
        <nav class="nav-links">
            <a href="ADH_Home_Page.html">Explore</a>
            <a href="upload.php">Upload</a>
        </nav>
    </div>
</header>

<div class="upload-container">
    <h2>Upload Artwork</h2>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Title:</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-group">
            <label>Category:</label>
            <select name="category">
                <option value="Digital Art">Digital Art</option>
                <option value="Painting">Painting</option>
                <option value="Sketch">Sketch</option>
                <option value="Photography">Photography</option>
            </select>
        </div>

        <div class="form-group">
            <label>Image:</label>
            <input type="file" name="image" required>
        </div>

        <button type="submit" name="upload" class="upload-btn">Upload Art</button>
    </form>
</div>

</body>
</html>