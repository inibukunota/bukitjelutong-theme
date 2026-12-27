<?php get_header(); ?>

<div class="container">
  <header class="page-header">
    <p class="eyebrow">What's happening around Bukit Jelutong</p>
    <h1>Events</h1>
    <p class="lead">Discover events and activities happening in the community.</p>
  </header>

  <?php if (have_posts()): ?>
    <div class="entity-grid">
      <?php while (have_posts()): the_post(); ?>
        <?php
        $start = get_post_meta(get_the_ID(), '_bjdc_event_start', true);
        $end = get_post_meta(get_the_ID(), '_bjdc_event_end', true);
        $start_date = $start ? wp_date('d M Y', strtotime($start)) : '';
        $end_date = $end ? wp_date('d M Y', strtotime($end)) : '';
        $date_label = $start_date && $end_date && $end_date !== $start_date ? $start_date . ' – ' . $end_date : ($start_date ?: $end_date);
        $location = get_post_meta(get_the_ID(), '_bjdc_event_location', true);
        ?>
        <article class="entity-card">
          <a class="entity-card__image" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
            <?php if (has_post_thumbnail()): ?>
              <?php the_post_thumbnail('medium_large'); ?>
            <?php else: ?>
              <span class="entity-card__image-placeholder" aria-hidden="true"></span>
            <?php endif; ?>
          </a>
          <div class="entity-card__body">
            <?php if ($date_label): ?>
              <p class="pill pill--date"><?php echo esc_html($date_label); ?></p>
            <?php endif; ?>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <?php if ($location): ?>
              <p class="meta"><?php echo esc_html($location); ?></p>
            <?php endif; ?>
          </div>
        </article>
      <?php endwhile; ?>
    </div>
    <?php the_posts_pagination(['mid_size' => 1, 'prev_text' => 'Previous', 'next_text' => 'Next']); ?>
  <?php else: ?>
    <section class="empty-state">
      <h2>No events found</h2>
      <p>There are no upcoming events in the community.</p>
    </section>
  <?php endif; ?>
</div>

<?php get_footer(); ?>