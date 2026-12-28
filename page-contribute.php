<?php
/**
 * Template for the Contribute page.
 */

get_header();
?>

<div class="container">
  <header class="page-header">
    <p class="eyebrow">From the community</p>
    <h1>Be Part of the Bukit Jelutong Digital Community</h1>
    <p class="lead">Know something happening around Bukit Jelutong? Share it with the community. Your contribution helps neighbours discover, learn and stay connected.</p>
  </header>

  <div class="contribute-grid">
    <section class="contribute-card contribute-card--sage">
      <p class="eyebrow">Directory</p>
      <h2>Business</h2>
      <p><strong>Add a Business</strong><br>Know a business in Bukit Jelutong that isn&rsquo;t listed yet? Let us know and help others discover it.</p>
      <p><strong>New Offer</strong><br>Have a special offer, promotion or deal from a local business? Tell us about it.</p>
      <p><strong>New Opening</strong><br>Know of a new business or outlet opening in Bukit Jelutong? Let the community know.</p>
    </section>

    <section class="contribute-card contribute-card--rust">
      <p class="eyebrow">Noticeboard</p>
      <h2>Community</h2>
      <p><strong>Event</strong><br>Have an upcoming event, activity or programme to share? Send us the details.</p>
      <p><strong>Community Announcement</strong><br>Have an announcement or update that would be useful to the neighbourhood? We&rsquo;d be happy to hear about it.</p>
    </section>

    <section class="contribute-card contribute-card--slate">
      <p class="eyebrow">Editorial</p>
      <h2>Anything About Bukit Jelutong</h2>
      <p><strong>Stories &amp; Photos</strong><br>Share a story, experience or photo that captures life in Bukit Jelutong.</p>
      <p><strong>Complaint</strong><br>Seen something that needs attention? Let us know about an issue around the neighbourhood.</p>
      <p><strong>Suggestion</strong><br>Have an idea that could make Bukit Jelutong better? We&rsquo;d love to hear it.</p>
    </section>
  </div>

  <section class="contribute-contact-box">
    <p class="eyebrow">Get in touch</p>
    <h2>Send your contribution</h2>
    <p>Have something to share? Email us the details and we&rsquo;ll review it for the portal.</p>
    <p><strong>Email:</strong> <a href="mailto:<?php echo esc_attr(get_option('admin_email')); ?>"><?php echo esc_html(get_option('admin_email')); ?></a></p>
  </section>
</div>

<?php get_footer(); ?>
