<?php
/**
 * Template for the Contribute page.
 */

get_header();
?>

<div class="container">
  <header class="page-header">
    <h1>Be Part of the Bukit Jelutong Digital Community</h1>
    <p class="lead">Know something happening around Bukit Jelutong? Share it with the community. Your contribution can help neighbours discover, learn and stay connected.</p>
  </header>

  <main class="contribute-content">
    <section class="content-section">
      <h2>Business</h2>
      <p><strong>Add a Business</strong><br>Know a business in Bukit Jelutong that isn't listed yet? Let us know and help others discover it.</p>
      <p><strong>New Offer</strong><br>Have a special offer, promotion or deal from a local business? Tell us about it.</p>
      <p><strong>New Opening</strong><br>Know of a new business or outlet opening in Bukit Jelutong? Let the community know.</p>
    </section>

    <section class="content-section">
      <h2>Community</h2>
      <p><strong>Event</strong><br>Have an upcoming event, activity or programme to share? Send us the details.</p>
      <p><strong>Community Announcement</strong><br>Have an announcement or update that would be useful to the neighbourhood? We'd be happy to hear about it.</p>
    </section>

    <section class="content-section">
      <h2>Anything About Bukit Jelutong</h2>
      <p>If you have something worth sharing about Bukit Jelutong, we'd love to hear from you.</p>
      <p><strong>Stories</strong><br>Share a story, experience or something interesting about life in Bukit Jelutong.</p>
      <p><strong>Photos</strong><br>Have a photo that captures something about Bukit Jelutong? We'd love to see it.</p>
      <p><strong>Complaint</strong><br>Seen something that needs attention? Let us know about an issue around Bukit Jelutong.</p>
      <p><strong>Suggestion</strong><br>Have an idea that could make Bukit Jelutong better? We'd love to hear it.</p>
    </section>

    <section class="content-section contribute-contact">
      <h2>Get in Touch</h2>
      <p>Have something to contribute? Send us the details and we'll take a look.</p>
      <p><strong>Email:</strong> <a href="mailto:<?php echo esc_attr(get_option('admin_email')); ?>"><?php echo esc_html(get_option('admin_email')); ?></a></p>
    </section>
  </main>
</div>

<?php get_footer(); ?>
