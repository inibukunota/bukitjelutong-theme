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
  <header class="page-header">
    <p class="eyebrow">Local directory</p>
    <h1>Submit a business in Bukit Jelutong</h1>
    <p class="lead">Listing your business is free. Send us the details below and we&rsquo;ll add your place to the local directory.</p>
  </header>

  <section class="submit-steps-panel">
    <p class="eyebrow">How to submit</p>
    <h2>What to send us</h2>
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
