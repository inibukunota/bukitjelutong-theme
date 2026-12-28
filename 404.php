<?php get_header(); ?>
<div class="container">
  <header class="page-header">
    <p class="eyebrow">404</p>
    <h1>Page not found</h1>
    <p class="lead">Sorry, we couldn&rsquo;t find the page you&rsquo;re looking for.</p>
  </header>
  <div class="entry-content">
    <p>Try heading back to the homepage or jumping into one of the sections below.</p>
    <div class="not-found-links">
      <a class="button" href="<?php echo esc_url(home_url('/')); ?>">Homepage</a>
      <a class="button button--secondary" href="<?php echo esc_url(home_url('/business/')); ?>">Businesses</a>
      <a class="button button--secondary" href="<?php echo esc_url(home_url('/event/')); ?>">Events</a>
      <a class="button button--secondary" href="<?php echo esc_url(home_url('/offer/')); ?>">Offers</a>
      <a class="button button--secondary" href="<?php echo esc_url(home_url('/stories/')); ?>">Stories</a>
    </div>
  </div>
</div>
<?php get_footer(); ?>