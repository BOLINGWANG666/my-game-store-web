<!--file name:xmltemplate.php-->
<!--Correct file names.-->
<!--author name:Wang Fuming-->
<!--the date the file was created:31.10.2025-->
<?php
//Proper code to access and display XML data.
if (isset($xmlPath) && file_exists($xmlPath)) {
    $xml = simplexml_load_file($xmlPath);

} else {
    die("<h2>Error: XML file not found.</h2>");
}


$genreName = '';
if (isset($xml->ARPG)) {
    $genreName = "ARPG (Action Role-Playing Game)";
    $games = $xml->ARPG->game;
} elseif (isset($xml->OpenWorldActionAdventure)) {
    $genreName = "Open World Action Adventure";
    $games = $xml->OpenWorldActionAdventure->game;
} else {
    $genreName = "Unknown Genre";
    $games = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($genreName); ?> - Game Store</title>
    <link rel="stylesheet" href="style.css"><!--Linked to external stylesheet.-->

    <!-- Store last viewed category page information in browser cookie. -->
    <script>
        const genreName = "<?= htmlspecialchars($genreName); ?>";
        const viewedTime = new Date().toLocaleString();

        document.cookie = `lastGenre=${genreName}; expires=${new Date(Date.now() + 7*24*60*60*1000).toUTCString()}; path=/`;
        document.cookie = `lastViewed=${viewedTime}; expires=${new Date(Date.now() + 7*24*60*60*1000).toUTCString()}; path=/`;
    </script>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
        }
        h1 {
            color: #007acc;
            border-bottom: 2px solid #007acc;
            padding-bottom: 10px;
        }
        .game-box {
            background: #f9f9f9;
            margin: 15px 0;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .game img {
            width: 200px;
            border-radius: 8px;
        }
        .game h2 {
            color: #444;
        }
        .price {
            font-weight: bold;
            color: #007acc;
        }
        .tags span {
            background: #eef;
            border-radius: 5px;
            padding: 3px 7px;
            margin-right: 5px;
            font-size: 0.9em;
        }
        .review {
            font-style: italic;
            color: #555;
        }
        a {
            color: #0066cc;
        }
        nav ul {
            list-style: none;
            padding: 0;
        }
        nav ul li {
            display: inline-block;
            margin-right: 15px;
        }
        nav a {
            text-decoration: none;
        }
    </style>
</head>
<body>

<div id="feature">
  <nav>
    <ul>
      <li><a href="../index.php">Home</a></li>
      <li><a href="../about.php">About Us</a></li>
      <li><a href="../contact.php">Contact</a></li>
      <li><a href="../genre.php?genre=arpg">ARPG</a></li>
      <li><a href="../genre.php?genre=openworldactionadventure">Open World Action-Adventure</a></li>
      <li><a href="../collection.php">Submit Your Secondhand Product</a></li>
    </ul>
  </nav>
</div>
<!--Proper code to access and display XML data.-->
<div class="container">
<h1 class="highlight"><?= htmlspecialchars($genreName); ?></h1><!--Level 1 heading.-->
<hr>

<?php foreach ($games as $game): ?>
    <div class="game-box">
        <h2><?= htmlspecialchars($game->name); ?></h2><!--Contain product name.-->
        <p class="desc"><?= htmlspecialchars($game->description); ?></p><!--Contain product description.-->
        <p class="price">Price: <?= htmlspecialchars($game->pricing); ?></p><!--Contain pricing.-->
        
        <div class="tags">
            <strong>Tags:</strong>
            <?php foreach ($game->searchtag as $tag): ?><!--Contain search tags.-->
                <span><?= htmlspecialchars($tag); ?></span>
            <?php endforeach; ?>
        </div>

        <?php if (count($game->review) > 0): ?><!--Contain reviews.-->
            <div class="reviews">
                <strong>Reviews:</strong><br>
                <?php foreach ($game->review as $r): ?>
                    <p class="review">Score: <?= htmlspecialchars($r['score']); ?>/5 — <?= htmlspecialchars($r); ?></p>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="review">No reviews available.</p>
        <?php endif; ?>

        <?php foreach ($game->picture as $pic): ?><!--Contain product pictures.-->
            <img src="../data/images/<?= htmlspecialchars($pic); ?>"
                 alt="Second-hand <?= htmlspecialchars($game->name); ?> cover"
                 width="300" height="400">
        <?php endforeach; ?>
		<nav>
			<ul>
				<li>
				<p><a href="<?= htmlspecialchars($game->url); ?>" target="_blank">Visit Official Website</a></p><!--Contain URL.-->
				</li>
			</ul>
		</nav>
    </div>
<?php endforeach; ?>
</div>

<hr>
<footer>
  <address>
    WANG FUMING<br>
    c3555430<br>
    c3555430@uon.edu.au<br>
    Information Technology
  </address>
</footer>
</body>
</html>
