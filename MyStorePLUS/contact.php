<!--file name:contact.php-->
<!--Correct file names.-->
<!--author name:Wang Fuming-->
<!--the date the file was created:31.10.2025-->
<!--Successful import of HTML files from Assignment 1 (which contain required contents) using PHP.-->
<?php


$title = "Contact Us";
$themefolder = "theme";
$datafolder = "data";

$content = '

<div class="contact-box">
  <h1 class="highlight">Contact Us</h1>
  <p>If you have any questions or feedback, feel free to send us a message using the form below.</p>

  <h2>Send a Message</h2>
  <form action="https://jkorpela.fi/cgi-bin/echo.cgi" method="post">
    <label for="yourname">Your Name:</label><br>
    <input type="text" id="yourname" name="name" required><br>

    <label for="email">Your Email:</label><br>
    <input type="email" id="email" name="email" required><br>

    <label for="subject">Subject:</label><br>
    <input type="text" id="subject" name="subject" required><br>

    <label for="messageWFM">Message:</label><br>
    <textarea id="messageWFM" name="message" rows="5" cols="30" required></textarea><br>

    <p>Is this message urgent?</p>
    <label for="uYes">Yes</label>
    <input type="radio" id="uYes" name="urgent" value="yes" required>
    <label for="uNo">No</label>
    <input type="radio" id="uNo" name="urgent" value="no"><br><br>

    <input type="submit" value="Submit">
    <input type="reset" value="Clear">
  </form>
</div>


';
?>
<?php include($themefolder . '/template.php'); ?>
