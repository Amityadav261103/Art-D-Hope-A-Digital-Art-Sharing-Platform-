<?php
include "config.php";
$sql = "SELECT * FROM artworks WHERE category='Photography' ORDER BY id DESC";
$db_result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Art D Hope – Photography</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Rock+Salt&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #fafafa; color: #111; font-family: "Rock Salt", cursive; }
        .site-header { position: relative; padding: 20px 60px; border-bottom: 3px solid #000; background: #fff; }
        .site-header::before { content: ""; position: absolute; left: 0; right: 0; bottom: -4px; border-bottom: 2px dashed #000; transform: rotate(-1deg); pointer-events: none; }
        .header-inner { display: flex; align-items: center; gap: 20px; }
        .logo-box { width: 50px; height: 50px; background: #fff; border: 3px solid #000; display: flex; align-items: center; justify-content: center; position: relative; }
        .logo-box::before { content: ""; position: absolute; inset: -4px; border: 2px dashed #000; transform: rotate(9deg); pointer-events: none; }
        .logo-box img { width: 34px; height: 34px; object-fit: contain; }
        .logo-text { font-size: 26px; text-decoration: none; color: #111; }
        .nav-area { flex: 1; display: flex; justify-content: space-between; align-items: center; }
        .nav-links { display: flex; align-items: center; gap: 28px; font-size: 18px; }
        .nav-links a { text-decoration: none; color: #111; }
        .scribble-divider { position: relative; width: 100%; height: 0; margin: 40px 0; border-top: 3px solid #000; }
        .scribble-divider::before { content: ""; position: absolute; left: 0; right: 0; top: -6px; border-top: 2px dashed #000; transform: rotate(1.5deg); pointer-events: none; }
        .page-header { padding: 40px 60px; }
        .page-header h1 { font-size: 38px; }
        .page-header span { color: #2b67c9; }
        .art-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; padding: 20px 60px; }
        .art-card { position: relative; background: #fff; border: 3px solid #000; z-index: 1; }
        .art-card::before { content: ""; position: absolute; inset: -8px; border: 2px dashed #000; transform: rotate(2deg); pointer-events: none; z-index: -1; }
        .art-card img { width: 100%; height: 280px; object-fit: cover; border-bottom: 3px solid #000; }
        .art-info { padding: 20px; text-align: center; font-family: "Patrick Hand", cursive; }
        .art-info h3 { font-size: 22px; margin-bottom: 10px; }
        .corner { position: absolute; width: 20px; height: 20px; background: #fff; border: 2px solid #000; z-index: 5; }
        .tl { top: -10px; left: -10px; transform: rotate(-15deg); }
        .tr { top: -10px; right: -10px; transform: rotate(20deg); }
        .bl { bottom: -10px; left: -10px; transform: rotate(10deg); }
        .br { bottom: -10px; right: -10px; transform: rotate(-12deg); }
        
        /* Updated Vote UI */
        .vote-buttons { display: flex; justify-content: center; gap: 25px; margin-top: 15px; }
        .vote-btn { background: none; border: none; font-size: 28px; cursor: pointer; transition: transform 0.2s; }
        .like-btn { color: #28a745; }
        .dislike-btn { color: #dc3545; }
        .vote-count { display: none; }
        @keyframes popEffect { 0% { transform: scale(1); } 50% { transform: scale(1.4); } 100% { transform: scale(1); } }
        .pop-active { animation: popEffect 0.3s ease-out; }

        footer { position: relative; padding: 20px 60px; border-top: 3px solid #000; display: flex; justify-content: space-between; align-items: center; margin-top: 40px; }
        footer::before { content: ""; position: absolute; left: 0; right: 0; top: -8px; border-top: 2px dashed #000; transform: rotate(1deg); pointer-events: none; }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <div class="logo-box"><img src="STAR logo.jpeg" alt="Logo"></div>
            <div class="nav-area">
                <a href="ADH_Home_Page.html" class="logo-text">Art D Hope</a>
                <nav class="nav-links"><a href="ADH_Home_Page.html">Home</a><a href="upload.php">Upload</a><a href="ADH_Contact.html">Contact</a></nav>
            </div>
        </div>
    </header>
    <section class="page-header"><h1>Explore Capturing <span>Photography</span></h1></section>
    <div class="scribble-divider"></div>
    <section class="art-grid">
        <?php if ($db_result->num_rows > 0) { while($row = $db_result->fetch_assoc()) { ?>
            <div class="art-card">
                <div class="corner tl"></div><div class="corner tr"></div><div class="corner bl"></div><div class="corner br"></div>
                <img src="uploads/<?php echo $row['image']; ?>" alt="Artwork">
                <div class="art-info">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <div class="vote-buttons">
                        <button class="vote-btn like-btn" onclick="vote(<?php echo $row['id']; ?>, 'like', this)">
                            <i class="fa-solid fa-thumbs-up"></i>
                            <span class="vote-count" id="like_<?php echo $row['id']; ?>"><?php echo $row['likes']; ?></span>
                        </button>
                        <button class="vote-btn dislike-btn" onclick="vote(<?php echo $row['id']; ?>, 'dislike', this)">
                            <i class="fa-solid fa-thumbs-down"></i>
                            <span class="vote-count" id="dislike_<?php echo $row['id']; ?>"><?php echo $row['dislikes']; ?></span>
                        </button>
                    </div>
                </div>
            </div>
        <?php }} else { echo "<p style='grid-column: 1/-1; text-align: center; font-family: \"Patrick Hand\"; font-size: 24px;'>No uploads yet.</p>"; } ?>
    </section>
    <script>
    function vote(id, type, btn) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "ADH_Vote.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.onload = function () {
            if (xhr.status == 200) {
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.status === "success") {
                        document.getElementById("like_" + id).innerText = response.likes;
                        document.getElementById("dislike_" + id).innerText = response.dislikes;
                        btn.classList.add('pop-active');
                        setTimeout(() => btn.classList.remove('pop-active'), 300);
                    }
                } catch (e) { console.log("Error parsing response"); }
            }
        };
        xhr.send("id=" + id + "&type=" + type);
    }
    </script>
    <footer><div>Thank you for visiting our Photography gallery!</div><div style="font-family: 'Patrick Hand'; font-size: 20px;">Focus on the Positive</div></footer>
</body>
</html>