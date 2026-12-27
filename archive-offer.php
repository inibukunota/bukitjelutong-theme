<?php get_header(); ?>

<div class="container">
  <header class="page-header">
    <p class="eyebrow">Local offers</p>
    <h1>Offers</h1>
    <p class="lead">Deals and promotions from local businesses.</p>
  </header>

  <?php if (have_posts()): ?>
    <?php
    global $wp_query;
    $offer_business_ids = array_values(array_unique(array_filter(array_map(
        static fn($post) => absint(get_post_meta($post->ID, '_bjdc_offer_business', true)),
        $wp_query->posts
    ))));
    if ($offer_business_ids) {
        _prime_post_caches($offer_business_ids, false, false);
    }
    ?>
    <div class="entity-grid">
      <?php while (have_posts()): the_post(); ?>
        <?php
        $business = function_exists('bjdc_get_offer_business') ? bjdc_get_offer_business(get_the_ID()) : null;
        $start = get_post_meta(get_the_ID(), '_bjdc_offer_start', true);
        $end = get_post_meta(get_the_ID(), '_bjdc_offer_end', true);
        $status = bjdc_offer_status(get_the_ID());
        $start_date = $start ? wp_date('d M Y', strtotime($start)) : '';
        $end_date = $end ? wp_date('d M Y', strtotime($end)) : '';
        $valid_label = $start_date && $end_date && $end_date !== $start_date ? $start_date . ' – ' . $end_date : ($start_date ? 'From ' . $start_date : ($end_date ? 'Until ' . $end_date : ''));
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
            <div class="pill-row">
              <span class="pill <?php echo esc_attr($status['class']); ?>"><span class="pill-dot" aria-hidden="true"></span><?php echo esc_html($status['label']); ?></span>
            </div>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <?php if ($business): ?>
              <p class="meta">From <a href="<?php echo esc_url(get_permalink($business)); ?>"><?php echo esc_html(get_the_title($business)); ?></a></p>
            <?php endif; ?>
            <?php if ($valid_label): ?>
              <p class="meta"><?php echo esc_html($valid_label); ?></p>
            <?php endif; ?>
          </div>
        </article>
      <?php endwhile; ?>
    </div>
    <?php the_posts_pagination(['mid_size' => 1, 'prev_text' => 'Previous', 'next_text' => 'Next']); ?>
  <?php else: ?>
    <section class="empty-state">
      <h2>No offers found</h2>
      <p>There are no current offers from local businesses.</p>
    </section>
  <?php endif; ?>
</div>

<?php get_footer(); ?>