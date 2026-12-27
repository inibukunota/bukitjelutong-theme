<?php get_header(); ?>
<div class="container">
  <header class="page-header">
    <p class="eyebrow">404</p>
    <h1>Page not found</h1>
  </header>
  <div class="entry-content">
    <p>Sorry, we couldn't find the page you're looking for.</p>
    <p><a href="<?php echo esc_url(home_url('/')); ?>">Return to the homepage</a></p>
  </div>
</div>
<?php get_footer(); ?>