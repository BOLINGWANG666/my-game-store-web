<!--file name:genre.php-->
<!--Correct file names.-->
<!--author name:Wang Fuming-->
<!--the date the file was created:31.10.2025-->
<?php


session_start();
//Able to retrieve query string from URL.
// Get genre from URL
$genre = isset($_GET['genre']) ? strtolower(trim($_GET['genre'])) : '';

// Map genre to XML file
switch ($genre) {
    case 'arpg':
        $xmlFile = 'data/xml/arpg.xml';
        break;
    case 'openworldactionadventure':
        $xmlFile = 'data/xml/openworldactionadventure.xml';
        break;
    default:
        die("<h2>Error: Unknown genre.</h2>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!--ucfirst can make the first character capital-->
    <title><?= ucfirst($genre) ?> Products</title>
    <link rel="stylesheet" href="theme/style.css"><!--Linked to external stylesheet.-->
    <style>
        
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 12px 18px;
            margin: 20px 30px;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <!--Display success message. -->
    <?php if (isset($_SESSION['success'])): ?>
        <div id="success" class="success-message">
            <?= $_SESSION['success']; ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

   
    <?php
    // Pass XML path variable to template
    $xmlPath = $xmlFile;
    include 'theme/xmltemplate.php';
    ?>

</body>
</html>
