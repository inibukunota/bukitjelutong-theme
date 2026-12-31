<?php get_header(); ?>

<div class="container">
  <?php while (have_posts()): the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
      <header class="page-header">
        <a class="single-back-link" href="<?php echo esc_url(home_url('/stories/')); ?>">&lsaquo; Back to Stories</a>
        <p class="eyebrow">Stories</p>
        <h1><?php the_title(); ?></h1>
        <p class="meta"><?php echo esc_html(get_the_date()); ?></p>
      </header>

      <?php if (has_post_thumbnail()): ?>
        <figure class="business-featured-image entry-content">
          <?php the_post_thumbnail('large'); ?>
        </figure>
      <?php endif; ?>

      <div class="entry-content">
        <?php the_content(); ?>
      </div>
    </article>
  <?php endwhile; ?>
</div>

<?php get_footer(); ?>