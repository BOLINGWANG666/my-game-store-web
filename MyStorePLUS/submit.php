<!--file name:submit.php-->
<!--Correct file names.-->
<!--author name:Wang Fuming-->
<!--the date the file was created:31.10.2025-->
<?php


session_start();

$required = ['fname', 'lname', 'email', 'product_name', 'description', 'pricing', 'genre', 'terms', 'url'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        die("Error: Missing required field: $field");
    }
}


$tags = array_filter($_POST['tags'] ?? []);
$reviews = array_filter($_POST['reviews'] ?? []);
$pictures = array_filter($_POST['pictures'] ?? []);

if (empty($tags)) $tags = ['uncategorized'];
if (empty($pictures)) die("Error: At least one picture URL is required.");


function clean($str) {
    return htmlspecialchars(trim($str), ENT_XML1, 'UTF-8');
}

$genreInput = $_POST['genre']; // 'arpg' or 'openworldactionadventure'
$genreMap = [
    'arpg' => 'ARPG',
    'openworldactionadventure' => 'OpenWorldActionAdventure'
];
$genreTag = $genreMap[$genreInput] ?? 'ARPG';
//Check that XML file exists.
$xmlFile = __DIR__ . "/data/xml/{$genreInput}.xml";

$dir = dirname($xmlFile);
if (!is_dir($dir)) mkdir($dir, 0755, true);

$dom = new DOMDocument('1.0', 'UTF-8');
$dom->formatOutput = true;
$dom->preserveWhitespace = false;

$xmlContent = '';
//Check that XML file exists.

if (file_exists($xmlFile)) {
    $xmlContent = file_get_contents($xmlFile);
}

if (empty($xmlContent) || trim($xmlContent) === '') {
    // create a new XML
    $genreNode = $dom->createElement('genre');
    $dom->appendChild($genreNode);
    
    $categoryNode = $dom->createElement($genreTag);
    $genreNode->appendChild($categoryNode);
} else {
    if (!@$dom->load($xmlFile)) {
        die("Error: Invalid XML in $xmlFile");
    }
}


$xpath = new DOMXPath($dom);
$categoryNodes = $xpath->query("//{$genreTag}");
$categoryNode = null;

if ($categoryNodes->length > 0) {
    $categoryNode = $categoryNodes->item(0);
} else {
    $genreNode = $xpath->query("//genre")->item(0);
    if (!$genreNode) {
        $genreNode = $dom->createElement('genre');
        $dom->appendChild($genreNode);
    }
    $categoryNode = $dom->createElement($genreTag);
    $genreNode->appendChild($categoryNode);
}

//Details added to XML file.
$game = $dom->createElement('game');


$fields = [
    'name' => clean($_POST['product_name']),
    'description' => clean($_POST['description']),
    'pricing' => clean($_POST['pricing']),
    'url' => clean($_POST['url'])
];

foreach ($fields as $tag => $value) {
    $el = $dom->createElement($tag, $value);
    $game->appendChild($el);
}

// <searchtag>
foreach ($tags as $tag) {
    $t = $dom->createElement('searchtag', clean($tag));
    $game->appendChild($t);
}

// <review score="x">
foreach ($reviews as $review) {
    $text = clean($review);
   
    if (preg_match('/\b([\d.]+)\s*out\s+of\s+5\s+stars?/i', $text, $m)) {
        $score = $m[1];
        if ($score > 5) $score = '5';
        if ($score < 0) $score = '0';
    } else {
        $score = '0';
    }
    $r = $dom->createElement('review', $text);
    $r->setAttribute('score', $score);
    $game->appendChild($r);
}

// <picture>
foreach ($pictures as $pic) {
    $p = $dom->createElement('picture', clean($pic));
    $game->appendChild($p);
}


$categoryNode->appendChild($game);


if (!$dom->save($xmlFile)) {
    die("Error: Failed to save XML file.");
}
//Redirect to genre page with new product listed.
$_SESSION['success'] = "Product submitted successfully! View it in the <a href='genre.php?genre={$genreInput}'>{$genreTag}</a> section.";

header("Location: genre.php?genre={$genreInput}#success");
exit;
?>