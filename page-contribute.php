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
      <header class="section-heading">
        <h2>Business</h2>
      </header>
      <div class="contribute-grid">
        <article class="contribute-item">
          <h3>Add a Business</h3>
          <p>Know a business in Bukit Jelutong that isn't listed yet? Let us know and help others discover it.</p>
        </article>
        <article class="contribute-item">
          <h3>New Offer</h3>
          <p>Have a special offer, promotion or deal from a local business? Tell us about it.</p>
        </article>
        <article class="contribute-item">
          <h3>New Opening</h3>
          <p>Know of a new business or outlet opening in Bukit Jelutong? Let the community know.</p>
        </article>
      </div>
    </section>

    <section class="content-section">
      <header class="section-heading">
        <h2>Community</h2>
      </header>
      <div class="contribute-grid">
        <article class="contribute-item">
          <h3>Event</h3>
          <p>Have an upcoming event, activity or programme to share? Send us the details.</p>
        </article>
        <article class="contribute-item">
          <h3>Community Announcement</h3>
          <p>Have an announcement or update that would be useful to the neighbourhood? We'd be happy to hear about it.</p>
        </article>
      </div>
    </section>

    <section class="content-section">
      <header class="section-heading">
        <h2>Anything About Bukit Jelutong</h2>
      </header>
      <p>If you have something worth sharing about Bukit Jelutong, we'd love to hear from you.</p>
      <div class="contribute-grid">
        <article class="contribute-item">
          <h3>Stories</h3>
          <p>Share a story, experience or something interesting about life in Bukit Jelutong.</p>
        </article>
        <article class="contribute-item">
          <h3>Photos</h3>
          <p>Have a photo that captures something about Bukit Jelutong? We'd love to see it.</p>
        </article>
        <article class="contribute-item">
          <h3>Complaint</h3>
          <p>Seen something that needs attention? Let us know about an issue around Bukit Jelutong.</p>
        </article>
        <article class="contribute-item">
          <h3>Suggestion</h3>
          <p>Have an idea that could make Bukit Jelutong better? We'd love to hear it.</p>
        </article>
      </div>
    </section>

    <section class="content-section contribute-contact">
      <header class="section-heading">
        <h2>Get in Touch</h2>
      </header>
      <p>Have something to contribute? Send us the details and we'll take a look.</p>
      <p><strong>Email:</strong> <a href="mailto:<?php echo esc_attr(get_option('admin_email')); ?>"><?php echo esc_html(get_option('admin_email')); ?></a></p>
    </section>
  </main>
</div>

<?php get_footer(); ?>
