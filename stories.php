<?php get_header(); ?>

<div class="container story-archive">
  <header class="page-header">
    <p class="eyebrow">From the neighbourhood</p>
    <h1>Stories</h1>
    <p class="lead">Local stories, useful guides and community updates from Bukit Jelutong.</p>
  </header>

  <?php
  $paged = max(1, get_query_var('paged') ? get_query_var('paged') : get_query_var('page'));

  $stories = new WP_Query([
      'post_type' => 'post',
      'post_status' => 'publish',
      'posts_per_page' => 12,
      'paged' => $paged,
  ]);
  ?>

  <?php if ($stories->have_posts()): ?>
    <div class="story-grid story-archive-grid">
      <?php while ($stories->have_posts()): $stories->the_post(); ?>
        <article class="story-item">
          <a href="<?php the_permalink(); ?>" class="story-item__image">
            <?php if (has_post_thumbnail()): ?>
              <?php the_post_thumbnail('medium_large'); ?>
            <?php else: ?>
              <span class="story-item__image-placeholder" aria-hidden="true"></span>
            <?php endif; ?>
          </a>
          <div class="story-item__body">
            <p class="meta"><?php echo esc_html(get_the_date()); ?></p>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
          </div>
        </article>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>

    <?php if ($stories->max_num_pages > 1): ?>
      <nav class="pagination" aria-label="Stories pagination">
        <?php
        echo paginate_links([
            'total' => $stories->max_num_pages,
            'current' => $paged,
            'mid_size' => 1,
            'prev_text' => 'Previous',
            'next_text' => 'Next',
        ]);
        ?>
      </nav>
    <?php endif; ?>
  <?php else: ?>
    <p class="empty-state">No stories published yet.</p>
  <?php endif; ?>
</div>

<?php get_footer(); ?>
