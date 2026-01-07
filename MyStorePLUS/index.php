<!--file name:index.php-->
<!--Correct file names.-->
<!--author name:Wang Fuming-->
<!--the date the file was created:31.10.2025-->
<!--Successful import of HTML files from Assignment 1 (which contain required contents) using PHP.-->
<?php


$title = "Welcome to MyStore";
$themefolder = "theme";
$datafolder = "data";
$content = '



<!--guide right-->
<div class="sidebar">
    <h3>Game List</h3>
    <ul>
        <li><a href="#genshin">Genshin Impact</a></li>
        <li><a href="#zenless">Zenless Zone Zero</a></li>
        <li><a href="#ms">Monster Hunter:World</a></li>
        <li><a href="#zelda">Zelda: Breath of the Wild</a></li>
        <li><a href="#gta5">Grand Theft Auto V</a></li>
        <li><a href="#rdr2">Red Dead Redemption 2</a></li>
        <li><em>coming soon</em></li>
    </ul>
</div>

<div class="container">

    <!-- head -->
    <div class="header-box">
        <h1 style="color:orange;text-align: center;">WELCOME TO OUR GAME STORE!</h1><!--Inline style in Homepage.-->
        <p style="text-align: center;">YOU CAN FIND YOUR FAVOUITE GAMES HERE!</p>
        <p style="text-align: center;"> Our goal is to provide players with a <strong><em>simple and friendly</em></strong> game purchasing experience here.</p>
    </div>

    <!-- quote -->
    <div>
        <blockquote cite="https://baike.baidu.com/item/%E7%AC%AC%E4%B9%9D%E8%89%BA%E6%9C%AF/938487">
            <p class="highlight">Games are the <span class="art9">ninth art</span></p>
        </blockquote>
    </div>



<!--Compressed images in webp and avif-->
    <!-- ARPG -->
    <div class="section-box">
        <h1><strong><em><abbr title="Action Role-Playing Game">ARPG</abbr></em></strong></h1>
        <ul>
            <li class="game-box">
                <h2 id="genshin">Genshin Impact</h2>
                <p>A free-to-play open-world action <abbr title="Role-Playing Game">RPG</abbr> with <strong>elemental combat and exploration</strong> in a vast fantasy world</p>
                <img src="data/images/gi.webp" alt="Nordkalai priestess\'s residence surrounded by moonlit forest scenery"><!--Navigation bar: Hyperlinks implemented using relative URLs.-->
                <p><a href="https://genshin.hoyoverse.com/en/" target="_blank">Visit Genshin Impact Official Site</a></p>
            </li>
            <li class="game-box">
                <h2 id="zenless">Zenless Zone Zero</h2>
                <p>An upcoming urban fantasy action RPG featuring <strong>stylish combat and exploration</strong> in a post-apocalyptic city</p>
                <img src="data/images/zzz.webp" alt="A vibrant night scene in Waifei Peninsula from Zenless Zone Zero...">
                <p><a href="https://zenless.hoyoverse.com/en-us/main" target="_blank">Visit Zenless Zone Zero Official Site</a></p>
            </li>
            <li class="game-box">
                <h2 id="ms">Monster Hunter:World</h2>
                <p>An action RPG focused on <strong>hunting giant monsters, crafting gear from their parts, and conquering challenging beasts</strong></p>
                <img src="data/images/mhw.webp" alt="Monster Hunter: World gameplay screenshot...">
                <p><a href="https://www.monsterhunter.com/world/pc/us/" target="_blank">Visit Monster Hunter:World Official Site</a></p>
            </li>
        </ul>
    </div>

    <!-- OWAA -->
    <div class="section-box">
        <h1><strong><em>Open World Action-Adventure</em></strong></h1>
        <ul>
            <li class="game-box">
                <h2 id="zelda">The Legend of Zelda: Breath of the Wild</h2>
                <p>A vast open-world adventure game emphasizing <strong>exploration, puzzle-solving, and emergent gameplay</strong> in a post-apocalyptic Hyrule</p>
                <img src="data/images/lz.webp" alt="Scenic view from Breath of the Wild...">
                <p><a href="https://en.wikipedia.org/wiki/The_Legend_of_Zelda:_Breath_of_the_Wild" target="_blank">Visit the wiki of The Legend of Zelda: Breath of the Wild</a></p>
            </li>
            <li class="game-box">
                <h2 id="gta5">Grand Theft Auto V</h2>
                <p>An open-world action-adventure game set in a satirical modern-day United States...</p>
                <img src="data/images/gta5.webp" alt="GTA V screenshot showing a helicopter...">
                <p><a href="https://www.rockstargames.com/gta-v/" target="_blank">Visit Grand Theft Auto V Official Site</a></p>
            </li>
            <li class="game-box">
                <h2 id="rdr2">Red Dead Redemption 2</h2>
                <p>A sprawling open-world Western epic that tells <strong>a detailed story of an outlaw gang in decline...</strong></p>
                <img src="data/images/rdr2.webp" alt="Five armed figures in old-fashioned attire...">
                <p><a href="https://www.rockstargames.com/reddeadredemption2/" target="_blank">Visit Red Dead Redemption 2 Official Site</a></p>
            </li>
        </ul>
    </div>



</div>
<a href="#top" class="gototop">↑ Back to Top</a>
';
?>
<?php include($themefolder . '/template.php'); ?>


<!--Remind user of last viewed catergory page in homepage.-->
<script>
  //read
  function getCookie(name) {
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(';').shift();
  }

  const lastGenre = getCookie("lastGenre");
  const lastViewed = getCookie("lastViewed");

  if (lastGenre && lastViewed) {
    const reminder = `Welcome back! You last viewed the "${lastGenre}" genre on ${lastViewed}.`;
   
    // display
    const div = document.createElement("div");
    div.style.background = "#f0f0f0";
	div.style.borderRadius = "8px";
    div.style.padding = "10px";
    div.style.margin = "20px 0";
    div.style.border = "1px solid #ccc";
    div.textContent = reminder;
    document.body.prepend(div);
  }
</script>

