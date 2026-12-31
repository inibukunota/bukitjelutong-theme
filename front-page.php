<?php
defined('ABSPATH') || exit;

get_header();

$now = current_time('Y-m-d');

// 1. Latest Stories (1 lead + 3 supporting)
$latest_stories = new WP_Query([
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 4,
    'no_found_rows'  => true,
]);

// 2. Latest Offers (up to 4 active/upcoming)
$offers = new WP_Query([
    'post_type'      => 'offer',
    'post_status'    => 'publish',
    'posts_per_page' => 4,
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

// 3. Business Hubs (all commercial areas + active categories)
$areas = get_terms([
    'taxonomy'   => 'commercial_area',
    'hide_empty' => false,
    'orderby'    => 'name',
    'order'      => 'ASC',
]);

$categories = get_terms([
    'taxonomy'   => 'business_category',
    'hide_empty' => true,
    'orderby'    => 'count',
    'order'      => 'DESC',
]);
?>

<div class="bj-dash">
  <div class="container bj-dash__wrap">

    <header class="bj-home-header">
      <h1><?php bloginfo('name'); ?></h1>
      <p>Local offers, stories, and businesses around Bukit Jelutong (U8), Shah Alam.</p>
    </header>

    <!-- 1. LATEST OFFER -->
    <?php if ($offers->have_posts()):
      $offer_business_ids = array_values(array_unique(array_filter(array_map(
          static fn($post) => absint(get_post_meta($post->ID, '_bjdc_offer_business', true)),
          $offers->posts
      ))));
      if ($offer_business_ids) {
          _prime_post_caches($offer_business_ids, false, false);
      }
    ?>
      <section class="bj-dash-section" aria-labelledby="h-offers">
        <div class="bj-dash-head">
          <h2 id="h-offers">Latest Offer</h2>
          <a class="bj-dash-link" href="<?php echo esc_url(home_url('/offer/')); ?>">All offers &rarr;</a>
        </div>

        <div class="bj-offers-grid">
          <?php while ($offers->have_posts()): $offers->the_post();
            $offer_business = function_exists('bjdc_get_offer_business') ? bjdc_get_offer_business(get_the_ID()) : null;
            $status         = function_exists('bjdc_offer_status') ? bjdc_offer_status(get_the_ID()) : ['label' => 'Active', 'class' => 'pill--active'];
            $offer_end      = get_post_meta(get_the_ID(), '_bjdc_offer_end', true);
            $is_ending      = ($status['class'] === 'pill--ending');
            $area_label     = '';
            if ($offer_business) {
                $biz_areas = get_the_terms($offer_business->ID, 'commercial_area');
                if ($biz_areas && !is_wp_error($biz_areas)) {
                    $area_label = $biz_areas[0]->name;
                }
            }
          ?>
            <a class="bj-offer-card" href="<?php the_permalink(); ?>">
              <div class="bj-offer-card__top<?php echo $is_ending ? ' is-ending' : ''; ?>">
                <span class="bj-offer-card__status"><?php echo esc_html(strtoupper($status['label'])); ?></span>
                <?php if ($offer_end): ?>
                  <span class="bj-offer-card__date">Until <?php echo esc_html(wp_date('d M', strtotime($offer_end))); ?></span>
                <?php endif; ?>
              </div>
              <div class="bj-offer-card__body">
                <h3><?php the_title(); ?></h3>
                <?php if ($offer_business): ?>
                  <p class="bj-offer-card__biz">
                    <?php echo esc_html(get_the_title($offer_business)); ?>
                    <?php if ($area_label): ?> &middot; <?php echo esc_html($area_label); ?><?php endif; ?>
                  </p>
                <?php endif; ?>
                <span class="bj-offer-card__cta">See offer &rarr;</span>
              </div>
            </a>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- 2. LATEST STORIES -->
    <?php if ($latest_stories->have_posts()): ?>
      <section class="bj-dash-section" aria-labelledby="h-stories">
        <div class="bj-dash-head">
          <h2 id="h-stories">Latest Stories</h2>
          <a class="bj-dash-link" href="<?php echo esc_url(home_url('/stories/')); ?>">All stories &rarr;</a>
        </div>

        <div class="bj-offers-grid">
          <?php while ($latest_stories->have_posts()): $latest_stories->the_post();
            $story_cats = get_the_category();
            $story_cat  = $story_cats ? $story_cats[0]->name : 'Story';
            $excerpt    = has_excerpt()
                ? get_the_excerpt()
                : wp_trim_words(wp_strip_all_tags(get_the_content()), 14);
          ?>
            <a class="bj-offer-card" href="<?php the_permalink(); ?>">
              <div class="bj-offer-card__top">
                <span class="bj-offer-card__status"><?php echo esc_html(strtoupper($story_cat)); ?></span>
                <span class="bj-offer-card__date"><?php echo esc_html(get_the_date('d M')); ?></span>
              </div>
              <div class="bj-offer-card__body">
                <h3><?php the_title(); ?></h3>
                <?php if ($excerpt): ?>
                  <p class="bj-offer-card__biz"><?php echo esc_html($excerpt); ?></p>
                <?php endif; ?>
                <span class="bj-offer-card__cta">Read story &rarr;</span>
              </div>
            </a>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- 3. BUSINESS HUBS -->
    <section class="bj-dash-section" aria-labelledby="h-hubs">
      <div class="bj-dash-head">
        <h2 id="h-hubs">Business Hubs</h2>
        <a class="bj-dash-link" href="<?php echo esc_url(get_post_type_archive_link('business') ?: home_url('/business/')); ?>">All businesses &rarr;</a>
      </div>

      <form class="bj-hub-search" method="get" action="<?php echo esc_url(get_post_type_archive_link('business') ?: home_url('/business/')); ?>" role="search">
        <label class="screen-reader-text" for="bj-hub-search-input">Search businesses in Bukit Jelutong</label>
        <input id="bj-hub-search-input" type="search" name="s" placeholder="Search shops, clinics, dining, or area..." autocomplete="off">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
      </form>

      <?php if (!is_wp_error($areas) && $areas): ?>
        <div class="bj-hub-group">
          <p class="bj-hub-group__title">Browse by area</p>
          <div class="bj-offers-grid">
            <?php foreach ($areas as $term):
              $term_link  = get_term_link($term);
              $count      = (int) $term->count;
              $is_empty   = ($count === 0);
              $count_text = $is_empty
                  ? '0 listed'
                  : sprintf(_n('%d place', '%d places', $count, 'bjdc'), $count);
            ?>
              <?php if (!is_wp_error($term_link)): ?>
                <a class="bj-offer-card<?php echo $is_empty ? ' bj-offer-card--empty' : ''; ?>" href="<?php echo esc_url($term_link); ?>">
                  <div class="bj-offer-card__top<?php echo $is_empty ? ' is-empty' : ''; ?>">
                    <span class="bj-offer-card__status">AREA</span>
                    <span class="bj-offer-card__date"><?php echo esc_html($count_text); ?></span>
                  </div>
                  <div class="bj-offer-card__body">
                    <h3><?php echo esc_html($term->name); ?></h3>
                    <span class="bj-offer-card__cta"><?php echo $is_empty ? 'View area &rarr;' : 'Browse area &rarr;'; ?></span>
                  </div>
                </a>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <?php if (!is_wp_error($categories) && $categories): ?>
        <div class="bj-hub-group">
          <p class="bj-hub-group__title">Browse by category</p>
          <div class="bj-cat-index">
            <?php foreach ($categories as $cat):
              $cat_link = get_term_link($cat);
              if (is_wp_error($cat_link)) {
                  continue;
              }
            ?>
              <a class="bj-cat-index__link" href="<?php echo esc_url($cat_link); ?>">
                <span><?php echo esc_html($cat->name); ?></span>
                <span class="bj-cat-index__count"><?php echo esc_html((string) (int) $cat->count); ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="bj-hub-foot">
        <a class="bj-dash-link" href="<?php echo esc_url(get_post_type_archive_link('business') ?: home_url('/business/')); ?>">Browse full directory &rarr;</a>
        <a class="button" href="<?php echo esc_url(home_url('/contribute/')); ?>">List your business &rarr;</a>
      </div>
    </section>

  </div>
</div>

<?php get_footer(); ?>
