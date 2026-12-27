<?php get_header(); ?>

<div class="container">
  <header class="page-header">
    <h1><?php single_term_title(); ?></h1>
    <?php the_archive_description('<div class="lead">', '</div>'); ?>
  </header>

  <?php if (have_posts()): ?>
    <div class="entity-grid area-business-grid">
      <?php while (have_posts()): the_post(); ?>
        <article class="entity-card">
          <a class="entity-card__image" href="<?php the_permalink(); ?>">
            <?php if (has_post_thumbnail()): ?>
              <?php the_post_thumbnail('medium_large'); ?>
            <?php else: ?>
              <span class="entity-card__image-placeholder" aria-hidden="true"></span>
            <?php endif; ?>
          </a>
          <div class="entity-card__body">
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          </div>
        </article>
      <?php endwhile; ?>
    </div>

    <?php the_posts_pagination(['mid_size' => 1, 'prev_text' => 'Previous', 'next_text' => 'Next']); ?>
  <?php else: ?>
    <p class="empty-state">No businesses found.</p>
  <?php endif; ?>
</div>

<?php get_footer(); ?>
