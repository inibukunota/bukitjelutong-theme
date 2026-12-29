<?php
defined('ABSPATH') || exit;

get_header();

$now = current_time('Y-m-d');

// Upcoming events
$events = new WP_Query([
    'post_type'      => 'event',
    'post_status'    => 'publish',
    'posts_per_page' => 4,
    'meta_key'       => '_bjdc_event_start',
    'meta_query'     => [[
        'key'     => '_bjdc_event_start',
        'value'   => $now,
        'compare' => '>=',
        'type'    => 'DATE',
    ]],
    'orderby'        => 'meta_value',
    'order'          => 'ASC',
    'no_found_rows'  => true,
]);

// Latest stories (standard WP posts)
$latest_stories = new WP_Query([
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 6,
    'no_found_rows'  => true,
]);

// Active / upcoming offers
$offers = new WP_Query([
    'post_type'      => 'offer',
    'post_status'    => 'publish',
    'posts_per_page' => 6,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'no_found_rows'  => true,
    'meta_query'     => [
        'relation' => 'OR',
        [
            'key'     => '_bjdc_offer_end',
            'compare' => 'NOT EXISTS',
        ],
        [
            'key'     => '_bjdc_offer_end',
            'value'   => $now,
            'compare' => '>=',
            'type'    => 'DATETIME',
        ],
    ],
]);

// Combined feed items (stories + upcoming events)
$happening_items = [];
if ($latest_stories->have_posts()) {
    foreach ($latest_stories->posts as $story_post) {
        $happening_items[] = [
            'post' => $story_post,
            'kind' => 'story',
        ];
    }
}
if ($events->have_posts()) {
    $insert_pos = min(1, count($happening_items));
    foreach ($events->posts as $event_post) {
        array_splice($happening_items, $insert_pos, 0, [[
            'post' => $event_post,
            'kind' => 'event',
        ]]);
        $insert_pos++;
    }
}

$featured_items = array_slice($happening_items, 0, 3);
$feed_items     = array_slice($happening_items, 0, 6);

// Commercial areas (existing taxonomy)
$areas = get_terms([
    'taxonomy'   => 'commercial_area',
    'hide_empty' => false,
    'orderby'    => 'count',
    'order'      => 'DESC',
]);

// Discover businesses (reuses existing cached helper)
$business_ids = function_exists('bjdc_get_homepage_business_ids') ? bjdc_get_homepage_business_ids(8) : [];
$businesses = new WP_Query($business_ids ? [
    'post_type'      => 'business',
    'post_status'    => 'publish',
    'post__in'       => $business_ids,
    'posts_per_page' => count($business_ids),
    'orderby'        => 'post__in',
    'no_found_rows'  => true,
] : [
    'post_type'     => 'business',
    'post__in'      => [0],
    'no_found_rows' => true,
]);
?>

<!-- PAGE HEAD -->
<section class="bj-hero">
  <div class="container">
    <div class="bj-hero__head">
      <h1>Your Guide to Bukit Jelutong</h1>
      <p class="bj-hero__lead">Stories, events, offers and places in Shah Alam U8.</p>
    </div>
  </div>
</section>

<!-- FEATURED CAROUSEL -->
<?php if ($featured_items): ?>
  <section class="bj-chapter bj-chapter--paper bj-chapter--compact" id="featured">
    <div class="container">
      <div class="bj-carousel" role="region" aria-roledescription="carousel" aria-label="Featured highlights">
        <div class="bj-carousel__viewport">
          <div class="bj-carousel__track" id="bj-hero-track" tabindex="0" role="group" aria-label="Featured slides">
            <?php
            $total_featured = count($featured_items);
            foreach ($featured_items as $idx => $item):
              $post_obj  = $item['post'];
              $is_event  = ($item['kind'] === 'event');
              $post_id   = $post_obj->ID;
              $permalink = get_permalink($post_id);
              $title     = get_the_title($post_id);
              $has_thumb = has_post_thumbnail($post_id);
              $event_start = $is_event ? get_post_meta($post_id, '_bjdc_event_start', true) : '';
              $badge = $is_event && $event_start
                  ? 'Event · ' . wp_date('d M', strtotime($event_start))
                  : ($is_event ? 'Event' : 'Story');
            ?>
              <article class="bj-carousel__slide<?php echo $is_event ? ' bj-carousel__slide--event' : ''; ?>"
                       role="group"
                       aria-roledescription="slide"
                       aria-label="<?php echo esc_attr(($idx + 1) . ' of ' . $total_featured); ?>">
                <a class="bj-carousel__link" href="<?php echo esc_url($permalink); ?>">
                  <?php if ($has_thumb): ?>
                    <?php echo get_the_post_thumbnail($post_id, 'large', ['class' => 'bj-carousel__img']); ?>
                  <?php endif; ?>
                  <div class="bj-carousel__scrim" aria-hidden="true"></div>
                  <div class="bj-carousel__content">
                    <span class="bj-carousel__badge"><?php echo esc_html($badge); ?></span>
                    <h2><?php echo esc_html($title); ?></h2>
                  </div>
                </a>
              </article>
            <?php endforeach; ?>
          </div>

          <?php if ($total_featured > 1): ?>
            <button type="button" class="bj-carousel__btn bj-carousel__btn--prev" data-carousel-dir="-1" aria-label="Previous highlight">&lsaquo;</button>
            <button type="button" class="bj-carousel__btn bj-carousel__btn--next" data-carousel-dir="1" aria-label="Next highlight">&rsaquo;</button>
          <?php endif; ?>
        </div>

        <?php if ($total_featured > 1): ?>
          <div class="bj-carousel__markers" id="bj-hero-markers" role="group" aria-label="Choose a highlight">
            <?php foreach ($featured_items as $idx => $item): ?>
              <button type="button"
                      class="bj-carousel__marker"
                      data-slide="<?php echo esc_attr($idx); ?>"
                      aria-current="<?php echo $idx === 0 ? 'true' : 'false'; ?>"
                      aria-label="<?php echo esc_attr('Highlight ' . ($idx + 1)); ?>"></button>
            <?php endforeach; ?>
          </div>
          <p id="bj-hero-status" class="screen-reader-text" role="status" aria-live="polite"></p>
        <?php endif; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- LATEST IN BUKIT JELUTONG -->
<?php if ($feed_items): ?>
  <section class="bj-chapter bj-chapter--paper" id="whats-happening">
    <div class="container">
      <div class="bj-chapter-head">
        <h2>Latest in Bukit Jelutong</h2>
        <a href="<?php echo esc_url(home_url('/stories/')); ?>" class="bj-view-all">View all &rarr;</a>
      </div>

      <div class="bj-feed-grid">
        <?php foreach ($feed_items as $item):
          $post_obj    = $item['post'];
          $is_event    = ($item['kind'] === 'event');
          $post_id     = $post_obj->ID;
          $permalink   = get_permalink($post_id);
          $title       = get_the_title($post_id);
          $has_thumb   = has_post_thumbnail($post_id);
          $event_start = $is_event ? get_post_meta($post_id, '_bjdc_event_start', true) : '';
          $event_end   = $is_event ? get_post_meta($post_id, '_bjdc_event_end', true) : '';
        ?>
          <article class="bj-card bj-feed-card">
            <a class="bj-card__media" href="<?php echo esc_url($permalink); ?>" aria-label="<?php echo esc_attr($title); ?>">
              <?php if ($has_thumb): ?>
                <?php echo get_the_post_thumbnail($post_id, 'medium_large'); ?>
              <?php else: ?>
                <span class="bj-card__placeholder<?php echo $is_event ? ' bj-card__placeholder--event' : ' bj-card__placeholder--story'; ?>" aria-hidden="true">
                  <span class="bj-card__placeholder-tag"><?php echo esc_html($is_event ? 'Event' : 'Story'); ?></span>
                </span>
              <?php endif; ?>
            </a>
            <div class="bj-card__body">
              <div class="bj-card__meta-row">
                <?php if ($is_event && $event_start):
                  $start_date = wp_date('d M', strtotime($event_start));
                  $end_date   = $event_end ? wp_date('d M', strtotime($event_end)) : '';
                ?>
                  <span class="pill pill--date"><?php echo esc_html($end_date && $end_date !== $start_date ? $start_date . ' – ' . $end_date : $start_date); ?></span>
                <?php else: ?>
                  <span class="bj-meta-label">Story</span>
                  <span><?php echo esc_html(get_the_date('d M Y', $post_id)); ?></span>
                <?php endif; ?>
              </div>
              <h3><a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a></h3>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- BROWSE BY AREA -->
<?php if (!is_wp_error($areas) && $areas):
  $top_areas  = array_slice($areas, 0, 4);
  $more_areas = array_slice($areas, 4);
?>
  <section class="bj-chapter bj-chapter--grouped" id="areas">
    <div class="container">
      <div class="bj-chapter-head">
        <h2>Browse by area</h2>
        <a href="<?php echo esc_url(home_url('/business/')); ?>" class="bj-view-all">All <?php echo esc_html(count($areas)); ?> areas &rarr;</a>
      </div>

      <div class="bj-area-grid">
        <?php foreach ($top_areas as $term): ?>
          <a class="bj-area-tile" href="<?php echo esc_url(get_term_link($term)); ?>">
            <strong><?php echo esc_html($term->name); ?></strong>
            <span><?php echo esc_html(sprintf(_n('%d place', '%d places', (int) $term->count, 'bjdc'), (int) $term->count)); ?> &rarr;</span>
          </a>
        <?php endforeach; ?>
      </div>

      <?php if ($more_areas): ?>
        <p class="bj-area-more">
          More:
          <?php
          $links = [];
          foreach ($more_areas as $term) {
              $links[] = '<a href="' . esc_url(get_term_link($term)) . '">' . esc_html($term->name) . '</a>';
          }
          echo implode(' &middot; ', $links); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
          ?>
        </p>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>

<!-- LOCAL OFFERS -->
<?php if ($offers->have_posts()):
  $offer_business_ids = array_values(array_unique(array_filter(array_map(
      static fn($post) => absint(get_post_meta($post->ID, '_bjdc_offer_business', true)),
      $offers->posts
  ))));
  if ($offer_business_ids) {
      _prime_post_caches($offer_business_ids, false, false);
  }
?>
  <section class="bj-chapter bj-chapter--paper" id="local-offers">
    <div class="container">
      <div class="bj-chapter-head">
        <h2>Local offers</h2>
        <div class="bj-chapter-actions">
          <div class="bj-rail-controls" data-rail-controls="rail-offers">
            <button type="button" class="bj-rail-btn" data-dir="-1" aria-label="Scroll left">&lsaquo;</button>
            <button type="button" class="bj-rail-btn" data-dir="1" aria-label="Scroll right">&rsaquo;</button>
          </div>
          <a href="<?php echo esc_url(home_url('/offer/')); ?>" class="bj-view-all">View all &rarr;</a>
        </div>
      </div>

      <div class="bj-rail-wrap">
        <div class="bj-rail" id="rail-offers" tabindex="0" aria-label="Local offers in Bukit Jelutong">
          <?php while ($offers->have_posts()): $offers->the_post();
            $offer_business = function_exists('bjdc_get_offer_business') ? bjdc_get_offer_business(get_the_ID()) : null;
            $status = function_exists('bjdc_offer_status') ? bjdc_offer_status(get_the_ID()) : ['label' => 'Active', 'class' => 'pill--active'];
            $offer_end = get_post_meta(get_the_ID(), '_bjdc_offer_end', true);
          ?>
            <article class="bj-card">
              <a class="bj-card__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
                <?php if (has_post_thumbnail()): ?>
                  <?php the_post_thumbnail('medium_large'); ?>
                <?php else: ?>
                  <span class="bj-card__placeholder bj-card__placeholder--offer" aria-hidden="true">
                    <span class="bj-card__placeholder-tag">Offer</span>
                  </span>
                <?php endif; ?>
              </a>
              <div class="bj-card__body">
                <div class="bj-card__meta-row">
                  <span class="pill <?php echo esc_attr($status['class']); ?>"><span class="pill-dot" aria-hidden="true"></span><?php echo esc_html($status['label']); ?></span>
                  <?php if ($offer_end): ?>
                    <span>Ends <?php echo esc_html(wp_date('d M', strtotime($offer_end))); ?></span>
                  <?php endif; ?>
                </div>
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <?php if ($offer_business): ?>
                  <p class="bj-card__submeta"><?php echo esc_html(get_the_title($offer_business)); ?></p>
                <?php endif; ?>
              </div>
            </article>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <div class="bj-rail-bar">
          <div class="bj-rail-track"><div class="bj-rail-thumb" data-thumb-for="rail-offers"></div></div>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- LOCAL BUSINESSES -->
<?php if ($businesses->have_posts()): ?>
  <section class="bj-chapter bj-chapter--white" id="discover">
    <div class="container">
      <div class="bj-chapter-head">
        <h2>Local businesses</h2>
        <div class="bj-chapter-actions">
          <div class="bj-rail-controls" data-rail-controls="rail-businesses">
            <button type="button" class="bj-rail-btn" data-dir="-1" aria-label="Scroll left">&lsaquo;</button>
            <button type="button" class="bj-rail-btn" data-dir="1" aria-label="Scroll right">&rsaquo;</button>
          </div>
          <a href="<?php echo esc_url(home_url('/business/')); ?>" class="bj-view-all">Browse all &rarr;</a>
        </div>
      </div>

      <div class="bj-rail-wrap">
        <div class="bj-rail" id="rail-businesses" tabindex="0" aria-label="Discover businesses in Bukit Jelutong">
          <?php while ($businesses->have_posts()): $businesses->the_post();
            $cat_terms = get_the_terms(get_the_ID(), 'business_category');
            $area_terms = get_the_terms(get_the_ID(), 'commercial_area');
            $cat_label = ($cat_terms && !is_wp_error($cat_terms)) ? $cat_terms[0]->name : 'Business';
            $area_label = ($area_terms && !is_wp_error($area_terms)) ? $area_terms[0]->name : '';
          ?>
            <article class="bj-card">
              <a class="bj-card__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
                <?php if (has_post_thumbnail()): ?>
                  <?php the_post_thumbnail('medium_large'); ?>
                <?php else: ?>
                  <span class="bj-card__placeholder bj-card__placeholder--biz" aria-hidden="true">
                    <span class="bj-card__placeholder-tag"><?php echo esc_html($cat_label); ?></span>
                  </span>
                <?php endif; ?>
              </a>
              <div class="bj-card__body">
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <div class="bj-card__meta-row">
                  <span><?php echo esc_html($cat_label); ?></span>
                  <?php if ($area_label): ?>
                    <span aria-hidden="true">&middot;</span>
                    <span><?php echo esc_html($area_label); ?></span>
                  <?php endif; ?>
                </div>
              </div>
            </article>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <div class="bj-rail-bar">
          <div class="bj-rail-track"><div class="bj-rail-thumb" data-thumb-for="rail-businesses"></div></div>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- COMMUNITY & SUBMIT -->
<section class="bj-chapter bj-chapter--notice bj-chapter--last" id="community">
  <div class="container">
    <div class="bj-cta-grid">
      <div class="bj-cta-card">
        <h2>Community noticeboard</h2>
        <p>Share a residents' notice or local event in U8.</p>
        <a class="button bj-cta-btn--dark" href="<?php echo esc_url(home_url('/contribute/')); ?>">Post a note &rarr;</a>
      </div>

      <div class="bj-cta-card">
        <h2>List your business</h2>
        <p>Add your opening hours, location and offers.</p>
        <a class="button" href="<?php echo esc_url(home_url('/submit-business/')); ?>">Submit a business &rarr;</a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
