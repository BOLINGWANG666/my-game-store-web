<!--file name:about.php-->
<!--Correct file names.-->
<!--author name:Wang Fuming-->
<!--the date the file was created:31.10.2025-->
<!--Successful import of HTML files from Assignment 1 (which contain required contents) using PHP.-->
<?php


$title = "About Us";
$themefolder = "theme";
$datafolder = "data";

$content = '


<!-- Introduction -->
<div class="section-box">
  <h1 class="highlight">About Us</h1>
  <p>Welcome! Here\'s more about our background and policies.</p>

  <!-- History -->
  <section>
    <h1>About Our History</h1>
    <p>We are a store with a <strong>fifty-year history</strong>. We have rich experience and resources, so you can buy games from us with confidence.</p>
    <h2>About Our Team</h2>
    <p>Our team consists of hundreds of experienced and friendly people. We are doing our best to provide players with a comfortable purchasing experience.</p>
    <p>Our game store was created to help players discover and purchase their favorite games easily and enjoyably. We focus on <strong>ARPG</strong> and <strong>Open World Action-Adventure Games</strong>, offering curated recommendations and official links.</p>
  </section>

  <!-- Privacy Policy -->
  <section>
    <h1>Privacy Policy</h1>
    <p>Our company is committed to protecting your personal information in accordance with the Australian Privacy Principles under the Privacy Act 1988.</p>
    <p>We only collect basic contact details (such as name and email) when voluntarily provided through our website. This information is used solely to deliver services and respond to enquiries.</p>
    <p>We do not share your data with third parties unless required by law or with your consent. Sensitive information is handled with care and only used for its intended purpose.</p>
    <p>Your data is stored securely and will be deleted when no longer needed. You may request access or corrections to your personal information at any time by contacting us.</p>
    <p>This policy may be updated occasionally and is always available on our website.</p>
    <h2>Confused?</h2>
    <p>For any questions or concerns, please reach out via our <a href="contact.php">Contact page</a>.</p>
  </section>
</div>

<!-- Terms and Conditions -->
<div class="section-box">
  <section>
    <h1>Terms and Conditions</h1>
    <p>By accessing and using our game store website, you agree to comply with the following terms and conditions. These terms govern your use of the site and any services provided through it.</p>
    <ol>
      <li>
        <h2>Use of Website</h2>
        <p>Our website is intended for personal, non-commercial use. You may browse, purchase, and interact with content as long as it does not violate any applicable laws or infringe on intellectual property rights.</p>
      </li>
      <li>
        <h2>Product Information</h2>
        <p>We strive to provide accurate descriptions and links to official game sources. However, we do not guarantee the completeness or correctness of external content, and we are not responsible for third-party websites.</p>
      </li>
      <li>
        <h2>Intellectual Property</h2>
        <p>All images, logos, and text on this site are either original or used with permission. Unauthorized reproduction or distribution is prohibited.</p>
      </li>
      <li>
        <h2>Limitation of Liability</h2>
        <p>Our company is not liable for any damages resulting from the use of this website, including but not limited to data loss, service interruptions, or third-party actions.</p>
      </li>
      <li>
        <h2>Changes to Terms</h2>
        <p>We reserve the right to update these terms at any time. Continued use of the website after changes implies acceptance of the revised terms.</p>
      </li>
    </ol>
  </section>
</div>


';
?>
<?php include($themefolder . '/template.php'); ?>
