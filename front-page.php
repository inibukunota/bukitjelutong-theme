<?php get_header(); ?>

<div class="container">
  <section class="home-hero">
    <p class="eyebrow">Bukit Jelutong Digital Community</p>
    <h1>Find what you need in Bukit Jelutong.</h1>
    <p class="lead">Discover local businesses, see what’s happening and read useful stories from the neighbourhood.</p>
    <form class="home-search" action="<?php echo esc_url(home_url('/')); ?>" method="get">
      <label class="screen-reader-text" for="home-search-input">Search Bukit Jelutong</label>
      <div class="home-search__shell">
        <svg class="home-search__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <input id="home-search-input" type="search" name="s" placeholder="Search businesses, events, offers or stories">
        <button class="button" type="submit">Search</button>
      </div>
    </form>
    <?php
    $hero_areas = get_terms([
        'taxonomy' => 'commercial_area',
        'hide_empty' => false,
        'orderby' => 'name',
        'order' => 'ASC',
    ]);
    if (!is_wp_error($hero_areas) && $hero_areas):
    ?>
      <nav class="hero-area-pills" aria-label="Filter by commercial area">
        <a class="area-pill is-active" href="<?php echo esc_url(home_url('/business/')); ?>">All Areas</a>
        <?php foreach ($hero_areas as $hero_area): ?>
          <a class="area-pill" href="<?php echo esc_url(get_term_link($hero_area)); ?>"><?php echo esc_html($hero_area->name); ?></a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>
  </section>

  <?php
  $now = current_time('Y-m-d');

  $events = new WP_Query([
      'post_type' => 'event',
      'post_status' => 'publish',
      'posts_per_page' => 3,
      'meta_key' => '_bjdc_event_start',
      'meta_query' => [[
          'key' => '_bjdc_event_start',
          'value' => $now,
          'compare' => '>=',
          'type' => 'DATE',
      ]],
      'orderby' => 'meta_value',
      'order' => 'ASC',
      'no_found_rows' => true,
  ]);
  ?>

  <?php if ($events->have_posts()): ?>
    <section class="home-section home-event">
      <div class="section-heading">
        <div>
          <p class="eyebrow">What’s happening</p>
          <h2>Upcoming events</h2>
        </div>
        <a href="<?php echo esc_url(home_url('/event/')); ?>">View all events</a>
      </div>

      <div class="entity-grid home-business-rail">
        <?php while ($events->have_posts()): $events->the_post(); ?>
          <?php
          $event_start = get_post_meta(get_the_ID(), '_bjdc_event_start', true);
          $event_end = get_post_meta(get_the_ID(), '_bjdc_event_end', true);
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
              <?php if ($event_start): ?>
                <p class="pill pill--date">
                  <?php
                  $start_date = wp_date('d M Y', strtotime($event_start));
                  $end_date = $event_end ? wp_date('d M Y', strtotime($event_end)) : '';
                  echo esc_html($end_date && $end_date !== $start_date ? $start_date . ' – ' . $end_date : $start_date);
                  ?>
                </p>
              <?php endif; ?>
              <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            </div>
          </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    </section>
  <?php endif; ?>

  <?php
  $offers = new WP_Query([
      'post_type' => 'offer',
      'post_status' => 'publish',
      'posts_per_page' => 6,
      'orderby' => 'date',
      'order' => 'DESC',
      'no_found_rows' => true,
      'meta_query' => [
          'relation' => 'OR',
          [
              'key' => '_bjdc_offer_end',
              'compare' => 'NOT EXISTS',
          ],
          [
              'key' => '_bjdc_offer_end',
              'value' => $now,
              'compare' => '>=',
              'type' => 'DATETIME',
          ],
      ],
  ]);
  ?>

  <?php if ($offers->have_posts()): ?>
    <?php
    $offer_business_ids = array_values(array_unique(array_filter(array_map(
        static fn($post) => absint(get_post_meta($post->ID, '_bjdc_offer_business', true)),
        $offers->posts
    ))));
    if ($offer_business_ids) {
        _prime_post_caches($offer_business_ids, false, false);
    }
    ?>
    <section class="home-section home-offers">
      <div class="section-heading">
        <div>
          <p class="eyebrow">Deals and promotions</p>
          <h2>Offers</h2>
        </div>
        <a href="<?php echo esc_url(home_url('/offer/')); ?>">View all offers</a>
      </div>

      <div class="entity-grid home-business-rail">
        <?php while ($offers->have_posts()): $offers->the_post(); ?>
          <?php
          $offer_business = function_exists('bjdc_get_offer_business') ? bjdc_get_offer_business(get_the_ID()) : null;
          ?>
          <article class="entity-card">
            <a class="entity-card__image" href="<?php the_permalink(); ?>">
              <?php if (has_post_thumbnail()): ?>
                <?php the_post_thumbnail('medium_large'); ?>
              <?php else: ?>
                <span class="entity-card__image-placeholder" aria-hidden="true"></span>
              <?php endif; ?>
            </a>
            <div class="entity-card__body">
              <div class="pill-row">
                <span class="pill pill--active"><span class="pill-dot" aria-hidden="true"></span>Active</span>
              </div>
              <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
              <?php if ($offer_business): ?>
                <p class="meta"><?php echo esc_html(get_the_title($offer_business)); ?></p>
              <?php endif; ?>
            </div>
          </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    </section>
  <?php endif; ?>

  <?php
  $business_ids = bjdc_get_homepage_business_ids(6);
  $businesses = new WP_Query($business_ids ? [
      'post_type' => 'business',
      'post_status' => 'publish',
      'post__in' => $business_ids,
      'posts_per_page' => count($business_ids),
      'orderby' => 'post__in',
      'no_found_rows' => true,
  ] : [
      'post_type' => 'business',
      'post__in' => [0],
      'no_found_rows' => true,
  ]);
  ?>

  <?php if ($businesses->have_posts()): ?>
    <section class="home-section">
      <div class="section-heading">
        <div>
          <p class="eyebrow">Directory</p>
          <h2>Discover local businesses</h2>
        </div>
        <a href="<?php echo esc_url(home_url('/business/')); ?>">Explore all businesses</a>
      </div>

      <div class="entity-grid home-business-rail">
        <?php while ($businesses->have_posts()): $businesses->the_post(); ?>
          <article class="entity-card">
            <a class="entity-card__image" href="<?php the_permalink(); ?>">
              <?php if (has_post_thumbnail()): ?>
                <?php the_post_thumbnail('medium_large'); ?>
              <?php else: ?>
                <span class="entity-card__image-placeholder" aria-hidden="true"></span>
              <?php endif; ?>
            </a>
            <div class="entity-card__body">
              <?php
              $terms = get_the_terms(get_the_ID(), 'business_category');
              if ($terms && !is_wp_error($terms)):
              ?>
                <p class="meta"><?php echo esc_html(implode(' · ', wp_list_pluck(array_slice($terms, 0, 2), 'name'))); ?></p>
              <?php endif; ?>
              <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
              <?php
              $area_terms = get_the_terms(get_the_ID(), 'commercial_area');
              if ($area_terms && !is_wp_error($area_terms)):
              ?>
                <p class="meta"><?php echo esc_html($area_terms[0]->name); ?></p>
              <?php endif; ?>
            </div>
          </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    </section>
  <?php endif; ?>

  <?php
  $areas = get_terms([
      'taxonomy' => 'commercial_area',
      'hide_empty' => false,
      'orderby' => 'name',
      'order' => 'ASC',
  ]);
  ?>

  <?php if (!is_wp_error($areas) && $areas): ?>
    <section class="home-section">
      <div class="section-heading">
        <div>
          <p class="eyebrow">Explore Bukit Jelutong</p>
          <h2>Commercial areas</h2>
        </div>
      </div>

      <div class="area-card-grid home-area-rail">
        <?php foreach ($areas as $term): ?>
          <a class="area-card" href="<?php echo esc_url(get_term_link($term)); ?>">
            <span class="area-card__info">
              <span class="area-card__name"><?php echo esc_html($term->name); ?></span>
              <span class="area-card__count"><?php echo esc_html(sprintf(_n('%d place', '%d places', $term->count, 'bjdc'), $term->count)); ?></span>
            </span>
            <span class="area-card__arrow" aria-hidden="true">›</span>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <?php
  $stories = new WP_Query([
      'post_type' => 'post',
      'post_status' => 'publish',
      'posts_per_page' => 4,
      'no_found_rows' => true,
  ]);
  ?>

  <?php if ($stories->have_posts()): ?>
    <section class="home-section">
      <div class="section-heading">
        <div>
          <p class="eyebrow">From the neighbourhood</p>
          <h2>Latest stories</h2>
        </div>
        <a href="<?php echo esc_url(home_url('/stories/')); ?>">View all stories</a>
      </div>

      <div class="story-grid home-story-rail">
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
              <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
              <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
            </div>
          </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    </section>
  <?php endif; ?>
</div>

<?php get_footer(); ?>
