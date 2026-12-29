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

// 3. Business Hubs (cached directory + taxonomies)
$areas = get_terms([
    'taxonomy'   => 'commercial_area',
    'hide_empty' => true,
    'orderby'    => 'count',
    'order'      => 'DESC',
]);

$categories = get_terms([
    'taxonomy'   => 'business_category',
    'hide_empty' => true,
    'orderby'    => 'count',
    'order'      => 'DESC',
]);

$hub_businesses = function_exists('bjdc_get_homepage_hub_businesses') ? bjdc_get_homepage_hub_businesses(30) : [];
?>

<div class="bj-dash">
  <div class="container bj-dash__wrap">

    <!-- 1. LATEST STORIES -->
    <?php if ($latest_stories->have_posts()):
      $story_posts  = $latest_stories->posts;
      $lead_story   = $story_posts[0];
      $other_stories = array_slice($story_posts, 1);
      $lead_cats    = get_the_category($lead_story->ID);
      $lead_cat     = $lead_cats ? $lead_cats[0]->name : 'Story';
      $lead_excerpt = has_excerpt($lead_story->ID)
          ? get_the_excerpt($lead_story->ID)
          : wp_trim_words(wp_strip_all_tags($lead_story->post_content), 20);
    ?>
      <section class="bj-dash-section" aria-labelledby="h-stories">
        <div class="bj-dash-head">
          <div>
            <h1 id="h-stories">Latest Stories</h1>
            <p class="bj-dash-sub">What&rsquo;s new around Bukit Jelutong</p>
          </div>
          <a class="bj-dash-link" href="<?php echo esc_url(home_url('/stories/')); ?>">All stories &rarr;</a>
        </div>

        <div class="bj-stories-bento">
          <a class="bj-story-lead" href="<?php echo esc_url(get_permalink($lead_story->ID)); ?>">
            <div class="bj-story-lead__media">
              <?php if (has_post_thumbnail($lead_story->ID)): ?>
                <?php echo get_the_post_thumbnail($lead_story->ID, 'large', ['loading' => 'eager', 'fetchpriority' => 'high']); ?>
              <?php endif; ?>
              <div class="bj-story-lead__scrim" aria-hidden="true"></div>
              <div class="bj-story-lead__overlay">
                <span class="bj-story-lead__tag"><?php echo esc_html($lead_cat . ' · ' . get_the_date('d M', $lead_story->ID)); ?></span>
                <h2><?php echo esc_html(get_the_title($lead_story->ID)); ?></h2>
              </div>
            </div>
            <div class="bj-story-lead__body">
              <?php if ($lead_excerpt): ?>
                <p><?php echo esc_html($lead_excerpt); ?></p>
              <?php endif; ?>
              <span class="bj-story-lead__cta">Read story &rarr;</span>
            </div>
          </a>

          <?php if ($other_stories): ?>
            <div class="bj-story-list">
              <?php foreach ($other_stories as $idx => $sp):
                $scats = get_the_category($sp->ID);
                $scat  = $scats ? $scats[0]->name : 'Story';
                $tone  = ['bj-tone--green', 'bj-tone--ochre', 'bj-tone--slate'][$idx % 3];
              ?>
                <a class="bj-story-row" href="<?php echo esc_url(get_permalink($sp->ID)); ?>">
                  <div class="bj-story-row__thumb <?php echo esc_attr($tone); ?>">
                    <?php if (has_post_thumbnail($sp->ID)): ?>
                      <?php echo get_the_post_thumbnail($sp->ID, 'medium', ['loading' => 'lazy']); ?>
                    <?php else: ?>
                      <span><?php echo esc_html($scat); ?></span>
                    <?php endif; ?>
                  </div>
                  <div class="bj-story-row__body">
                    <span class="bj-story-row__meta"><?php echo esc_html($scat . ' · ' . get_the_date('d M', $sp->ID)); ?></span>
                    <h3><?php echo esc_html(get_the_title($sp->ID)); ?></h3>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- 2. LATEST OFFERS -->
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
          <div>
            <h2 id="h-offers">Latest Offers</h2>
            <p class="bj-dash-sub">Neighbourhood deals from local shops in U8</p>
          </div>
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

    <!-- 3. BUSINESS HUBS -->
    <section class="bj-hubs-panel" aria-labelledby="h-hubs">
      <div class="bj-dash-head">
        <div>
          <h2 id="h-hubs">Business Hubs</h2>
          <p class="bj-dash-sub" id="bj-hub-subtitle">Find shops, clinics, dining and daily services near you</p>
        </div>
        <span class="bj-hub-count" id="bj-hub-count">
          <?php echo esc_html(sprintf(_n('%d place', '%d places', count($hub_businesses), 'bjdc'), count($hub_businesses))); ?>
        </span>
      </div>

      <div class="bj-hub-search">
        <label class="screen-reader-text" for="bj-hub-search-input">Search places in Bukit Jelutong</label>
        <input id="bj-hub-search-input" type="search" placeholder="Search by shop name, clinic, food, or area..." autocomplete="off">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
      </div>

      <?php if (!is_wp_error($areas) && $areas): ?>
        <div class="bj-hub-tabs" id="bj-hub-tabs" role="tablist" aria-label="Commercial areas">
          <button type="button" class="bj-hub-tab is-active" data-hub="all" aria-selected="true">All of U8</button>
          <?php foreach ($areas as $term): ?>
            <button type="button"
                    class="bj-hub-tab"
                    data-hub="<?php echo esc_attr($term->slug); ?>"
                    data-note="<?php echo esc_attr($term->name . ' — ' . sprintf(_n('%d listed place', '%d listed places', (int) $term->count, 'bjdc'), (int) $term->count)); ?>"
                    aria-selected="false">
              <?php echo esc_html($term->name); ?>
            </button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!is_wp_error($categories) && $categories): ?>
        <div class="bj-hub-cats" id="bj-hub-cats" role="group" aria-label="Filter by category">
          <button type="button" class="bj-hub-cat is-active" data-cat="all" aria-pressed="true">All Places</button>
          <?php foreach (array_slice($categories, 0, 8) as $cat): ?>
            <button type="button" class="bj-hub-cat" data-cat="<?php echo esc_attr($cat->slug); ?>" aria-pressed="false">
              <?php echo esc_html($cat->name); ?>
            </button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="bj-hub-grid" id="bj-hub-grid">
        <?php foreach ($hub_businesses as $biz): ?>
          <a class="bj-hub-card"
             href="<?php echo esc_url($biz['url']); ?>"
             data-hub="<?php echo esc_attr($biz['hub_slugs']); ?>"
             data-cat="<?php echo esc_attr($biz['cat_slugs']); ?>"
             data-search="<?php echo esc_attr(strtolower($biz['title'] . ' ' . $biz['cat_name'] . ' ' . $biz['hub_name'])); ?>">
            <div class="bj-hub-card__top">
              <span class="bj-hub-card__cat"><?php echo esc_html($biz['cat_name']); ?></span>
              <?php if ($biz['hub_name']): ?>
                <span class="bj-hub-card__area"><?php echo esc_html($biz['hub_name']); ?></span>
              <?php endif; ?>
            </div>
            <h3><?php echo esc_html($biz['title']); ?></h3>
            <?php if ($biz['hours']): ?>
              <p class="bj-hub-card__hours"><?php echo esc_html($biz['hours']); ?></p>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      </div>

      <p class="bj-hub-empty" id="bj-hub-empty" hidden>No places match that filter. Try another area or category.</p>

      <div class="bj-hub-foot">
        <a class="bj-dash-link" href="<?php echo esc_url(home_url('/business/')); ?>">Browse full directory &rarr;</a>
        <a class="bj-dash-link" href="<?php echo esc_url(home_url('/submit-business/')); ?>">List your business &rarr;</a>
      </div>
    </section>

  </div>
</div>

<?php get_footer(); ?>
