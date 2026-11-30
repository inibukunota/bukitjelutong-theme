<?php
/**
 * Template Name: Submit business
 */
defined('ABSPATH') || exit;

$contact_email = 'inibukunota@gmail.com';
$subject = 'Business submission: Bukit Jelutong Digital Community';
$body = "Business name:\n\nShort description (about 150 words):\n\nPhotos (attach 5):\n";
$mailto = 'mailto:' . $contact_email
    . '?subject=' . rawurlencode($subject)
    . '&body=' . rawurlencode($body);

get_header();
?>

<div class="container">
  <section class="home-hero">
    <p class="eyebrow">Bukit Jelutong Digital Community</p>
    <h1>Bukit Jelutong Digital Community is happening.</h1>
    <p class="lead">Submit your business, get more exposure.</p>
    <p>Listing your business is free. Email us the details below and we'll add your business to the directory.</p>
  </section>

  <section class="home-section">
    <div class="section-heading">
      <div>
        <p class="eyebrow">How to submit</p>
        <h2>What to send us</h2>
      </div>
    </div>
    <ol>
      <li>Your business name.</li>
      <li>A short description, about 150 words.</li>
      <li>Five photos of your business.</li>
    </ol>
    <p><a class="button" href="<?php echo esc_url($mailto); ?>">Email your submission</a></p>
    <p class="meta">Or write to <a href="<?php echo esc_url('mailto:' . $contact_email); ?>"><?php echo esc_html($contact_email); ?></a>.</p>
  </section>
</div>

<?php get_footer(); ?>
