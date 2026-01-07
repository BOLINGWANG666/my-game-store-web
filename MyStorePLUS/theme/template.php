<!--file name:template.php-->
<!--Correct file name.-->
<!--author name:Wang Fuming-->
<!--the date the file was created:31.10.2025-->
<!--Full HTML document structure (include <!DOCTYPE>, <html>, <head>, <meta>, <title>, and <body>).-->
<!DOCTYPE html>
<html lang="en">
<head>
  <a id="top"></a>
  <meta charset="UTF-8">

  <title><?php echo $title; ?></title>

  <!-- External CSS -->
  <link rel="stylesheet" href="<?php echo $themefolder; ?>/style.css"><!--Linked to external stylesheet.-->

  <!--Document-level style sheet in Homepage. -->
  <style>
    h1 {
      color: blue;
      font-size: 35px;
    }
  </style>

  <!-- Responsive Design Meta Tag -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
  <hr>
<div id="feature">
  <nav>
    <ul><!--Navigation bar: Uses hyperlinks to link all pages to one another.-->
      <li><a href="../index.php">Home</a></li>
      <li><a href="../about.php">About Us</a></li>
      <li><a href="../contact.php">Contact</a></li>
      <li><a href="../genre.php?genre=arpg">ARPG</a></li>
      <li><a href="../genre.php?genre=openworldactionadventure">Open World Action-Adventure</a></li>
      <li><a href="../collection.php">Submit Your Secondhand Product</a></li>
    </ul>
  </nav>
</div>

  <!-- Main content from each page -->
  <main>
  
    <?php echo $content; ?>
  </main>

 <hr>
<!-- Footer -->
<!--Copyright statement in proper HTML structuring element for the homepage (<address>).-->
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
