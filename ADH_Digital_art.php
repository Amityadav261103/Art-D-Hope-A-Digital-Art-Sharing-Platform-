<?php
include "config.php";
$sql = "SELECT * FROM artworks WHERE category='Digital Art' ORDER BY id DESC";
$db_result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Art D Hope – Digital Art</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Rock+Salt&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { background: #fafafa; color: #111; font-family: "Rock Salt", cursive; }
    .site-header { position: relative; padding: 20px 60px; border-bottom: 3px solid #000; background: #fff; }
    .site-header::before { content: ""; position: absolute; left: 0; right: 0; bottom: -4px; border-bottom: 2px dashed #000; transform: rotate(-1deg); pointer-events: none; }
    .header-inner { display: flex; align-items: center; justify-content: space-between; }
    .logo-text { font-size: 26px; text-decoration: none; color: #111; }
    .nav-links a { text-decoration: none; color: #111; font-size: 18px; margin-left: 28px; }
    .scribble-divider { position: relative; border-top: 3px solid #000; margin: 40px 0; }
    .scribble-divider::before { content: ""; position: absolute; left: 0; right: 0; top: -6px; border-top: 2px dashed #000; transform: rotate(1.5deg); pointer-events: none; }
    .page-title { padding: 50px 60px 20px; }
    .page-title h1 { font-size: 34px; }
    .page-title span { color: #2b67c9; }
    .art-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; padding: 20px 60px; }
    .art-card { border: 3px solid #000; position: relative; background: #fff; padding: 5px; }
    .art-card::before { content: ""; position: absolute; inset: -10px; border: 2px dashed #000; transform: rotate(2deg); pointer-events: none; }
    .art-card img { width: 100%; aspect-ratio: 1/1; object-fit: cover; border-bottom: 2px solid #000; }
    .art-info { padding: 12px; text-align: center; }
    .art-info h3 { font-family: "Patrick Hand", cursive; font-size: 20px; margin-bottom: 8px; }
    .corner { width: 20px; height: 20px; border: 2px solid #000; background: #efefef; position: absolute; z-index: 2; transform: rotate(10deg); }
    .tl { top: -10px; left: -10px; } .tr { top: -10px; right: -10px; }
    .bl { bottom: -10px; left: -10px; } .br { bottom: -10px; right: -10px; }
    
    /* Updated Vote Button CSS */
    .vote-buttons { display: flex; justify-content: center; gap: 25px; margin-top: 10px; }
    .vote-btn { background: none; border: none; font-size: 28px; cursor: pointer; transition: transform 0.2s; }
    .like-btn { color: #28a745; }
    .dislike-btn { color: #dc3545; }
    .vote-count { display: none; } /* Hidden as requested */
    
    @keyframes popEffect { 0% { transform: scale(1); } 50% { transform: scale(1.4); } 100% { transform: scale(1); } }
    .pop-active { animation: popEffect 0.3s ease-out; }
    
    footer { padding: 40px 60px; text-align: center; border-top: 3px solid #000; position: relative; margin-top: 40px; }
    footer::before { content: ""; position: absolute; left: 0; right: 0; top: -6px; border-top: 2px dashed #000; transform: rotate(1deg); }
</style>
</head>
<body>
    <header class="site-header"><div class="header-inner"><a href="ADH_Home_Page.html" class="logo-text">Art D Hope</a><nav class="nav-links"><a href="ADH_Home_Page.html">Home</a><a href="upload.php">Upload</a><a href="ADH_Contact.html">Contact</a></nav></div></header>
    <section class="page-title"><h1>Explore Inspiring <span>Digital Art</span></h1></section>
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
        <?php }} else { echo "<p style='grid-column: 1/-1; text-align:center; font-family:\"Patrick Hand\"; font-size:24px;'>No artworks uploaded yet.</p>"; } ?>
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
    <footer><div>Thank you for visiting our Digital Art gallery!</div></footer>
</body>
</html>