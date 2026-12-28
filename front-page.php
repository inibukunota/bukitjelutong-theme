<?php
defined('ABSPATH') || exit;

get_header();

$now = current_time('Y-m-d');

// Dynamic category chips mapped to existing business_category slugs with crisp inline icons
$hero_category_map = [
    [
        'label' => 'Eat & Drink',
        'slug' => 'food-beverage',
        'icon' => '<path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>',
    ],
    [
        'label' => 'Shopping',
        'slug' => 'retail',
        'icon' => '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
    ],
    [
        'label' => 'Services',
        'slug' => 'professional-services',
        'icon' => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
    ],
    [
        'label' => 'Health',
        'slug' => 'health-medical',
        'icon' => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
    ],
    [
        'label' => 'Auto',
        'slug' => 'automotive',
        'icon' => '<path d="M5 17h14M6 17l1.5-5h9l1.5 5"/><circle cx="7.5" cy="17.5" r="2"/><circle cx="16.5" cy="17.5" r="2"/>',
    ],
    [
        'label' => 'Home',
        'slug' => 'home-living',
        'icon' => '<path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
    ],
    [
        'label' => 'Education',
        'slug' => 'education',
        'icon' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
    ],
    [
        'label' => 'Things to Do',
        'slug' => 'entertainment',
        'icon' => '<circle cx="12" cy="12" r="9"/><polygon points="10 8 16 12 10 16 10 8"/>',
    ],
];

// Upcoming events
$events = new WP_Query([
    'post_type' => 'event',
    'post_status' => 'publish',
    'posts_per_page' => 4,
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

// Latest stories (standard WP posts)
$latest_stories = new WP_Query([
    'post_type' => 'post',
    'post_status' => 'publish',
    'posts_per_page' => 5,
    'no_found_rows' => true,
]);

// Active / upcoming offers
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

// Community posts (optional 'community' WP category)
$community_term = get_category_by_slug('community');
$community_posts = ($community_term && !is_wp_error($community_term)) ? new WP_Query([
    'post_type' => 'post',
    'post_status' => 'publish',
    'cat' => (int) $community_term->term_id,
    'posts_per_page' => 6,
    'no_found_rows' => true,
]) : null;

// Guides posts (optional 'guides' WP category)
$guides_term = get_category_by_slug('guides');
$guides_posts = ($guides_term && !is_wp_error($guides_term)) ? new WP_Query([
    'post_type' => 'post',
    'post_status' => 'publish',
    'cat' => (int) $guides_term->term_id,
    'posts_per_page' => 6,
    'no_found_rows' => true,
]) : null;

// Compact "On the board today" pulse items from real content
$pulse_items = [];
if ($latest_stories->have_posts()) {
    $first_story = $latest_stories->posts[0];
    $pulse_items[] = [
        'title' => get_the_title($first_story),
        'url' => get_permalink($first_story),
        'label' => 'Story',
        'pill' => 'bj-pulse__badge--story',
    ];
}
if ($events->have_posts()) {
    $first_event = $events->posts[0];
    $pulse_items[] = [
        'title' => get_the_title($first_event),
        'url' => get_permalink($first_event),
        'label' => 'Event',
        'pill' => 'bj-pulse__badge--event',
    ];
}
if ($offers->have_posts()) {
    $offer_count = count($offers->posts);
    $pulse_items[] = [
        'title' => sprintf(_n('%d active offer', '%d active offers', $offer_count, 'bjdc'), $offer_count),
        'url' => home_url('/offer/'),
        'label' => 'Offers',
        'pill' => 'bj-pulse__badge--offer',
    ];
}

// Combined "01 / What's Happening" rail items (featured story + upcoming events + recent stories)
$happening_items = [];
if ($latest_stories->have_posts()) {
    foreach ($latest_stories->posts as $idx => $story_post) {
        $happening_items[] = [
            'post' => $story_post,
            'kind' => 'story',
            'featured' => ($idx === 0),
        ];
    }
}
if ($events->have_posts()) {
    $insert_pos = min(1, count($happening_items));
    foreach ($events->posts as $event_post) {
        array_splice($happening_items, $insert_pos, 0, [[
            'post' => $event_post,
            'kind' => 'event',
            'featured' => (empty($happening_items)),
        ]]);
        $insert_pos++;
    }
}
$happening_items = array_slice($happening_items, 0, 6);

// Commercial areas (existing taxonomy)
$areas = get_terms([
    'taxonomy' => 'commercial_area',
    'hide_empty' => false,
    'orderby' => 'name',
    'order' => 'ASC',
]);

// Discover businesses (reuses existing cached helper)
$business_ids = function_exists('bjdc_get_homepage_business_ids') ? bjdc_get_homepage_business_ids(8) : [];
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

<!-- HERO -->
<section class="bj-hero">
  <div class="container">
    <div class="bj-hero__grid">
      <div>
        <p class="bj-hero__kicker">
          <span class="bj-hero__kicker-dot" aria-hidden="true"></span>
          Bukit Jelutong &middot; Shah Alam U8
        </p>
        <h1>Your Guide to Bukit Jelutong</h1>
        <p class="bj-hero__lead">Local updates, offers, community and places around U8.</p>
      </div>
      <?php if ($pulse_items): ?>
        <aside class="bj-pulse" aria-label="On the board today">
          <p class="bj-pulse__label">On the board</p>
          <ul class="bj-pulse__list">
            <?php foreach ($pulse_items as $pulse): ?>
              <li class="bj-pulse__item">
                <span class="bj-pulse__badge <?php echo esc_attr($pulse['pill']); ?>"><?php echo esc_html($pulse['label']); ?></span>
                <a href="<?php echo esc_url($pulse['url']); ?>"><?php echo esc_html($pulse['title']); ?></a>
              </li>
            <?php endforeach; ?>
          </ul>
        </aside>
      <?php endif; ?>
    </div>

    <div class="bj-explore-prompt">
      <nav class="bj-cat-row" aria-label="Explore local categories">
        <?php foreach ($hero_category_map as $cat):
          $term = get_term_by('slug', $cat['slug'], 'business_category');
          $url = ($term && !is_wp_error($term))
              ? get_term_link($term)
              : add_query_arg('business_category', $cat['slug'], home_url('/business/'));
          if (is_wp_error($url)) {
              $url = home_url('/business/');
          }
        ?>
          <a class="bj-cat-chip" href="<?php echo esc_url($url); ?>">
            <svg class="bj-cat-chip__icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $cat['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
            <span><?php echo esc_html($cat['label']); ?></span>
          </a>
        <?php endforeach; ?>
        <a class="bj-cat-chip bj-cat-chip--more" href="<?php echo esc_url(home_url('/business/')); ?>">More &rarr;</a>
      </nav>
    </div>
  </div>
</section>

<!-- SECTION 01: WHAT'S HAPPENING -->
<?php if ($happening_items): ?>
  <section class="bj-chapter bj-chapter--paper" id="whats-happening">
    <div class="container">
      <div class="bj-chapter-head">
        <div class="bj-chapter-title-wrap">
          <div class="bj-chapter-id">
            <span class="bj-chapter-num">01</span>
            <span class="bj-chapter-slash">/</span>
            <span class="bj-chapter-label">What&rsquo;s Happening</span>
          </div>
          <h2>Stories &amp; events</h2>
        </div>
        <div class="bj-chapter-actions">
          <div class="bj-rail-controls" data-rail-controls="rail-happening">
            <button type="button" class="bj-rail-btn" data-dir="-1" aria-label="Scroll left">&lsaquo;</button>
            <button type="button" class="bj-rail-btn" data-dir="1" aria-label="Scroll right">&rsaquo;</button>
          </div>
          <a href="<?php echo esc_url(home_url('/stories/')); ?>" class="bj-view-all">View all &rarr;</a>
        </div>
      </div>

      <div class="bj-rail-wrap">
        <div class="bj-rail" id="rail-happening" tabindex="0" aria-label="What's happening in Bukit Jelutong">
          <?php foreach ($happening_items as $item):
            $post_obj = $item['post'];
            $is_event = ($item['kind'] === 'event');
            $is_featured = !empty($item['featured']);
            $post_id = $post_obj->ID;
            $permalink = get_permalink($post_id);
            $title = get_the_title($post_id);
            $has_thumb = has_post_thumbnail($post_id);
            $excerpt = $is_featured
                ? (has_excerpt($post_id) ? get_the_excerpt($post_id) : wp_trim_words(wp_strip_all_tags($post_obj->post_content), 14))
                : '';
            $event_start = $is_event ? get_post_meta($post_id, '_bjdc_event_start', true) : '';
            $event_end = $is_event ? get_post_meta($post_id, '_bjdc_event_end', true) : '';
          ?>
            <article class="bj-card<?php echo $is_featured ? ' bj-card--featured' : ''; ?>">
              <a class="bj-card__media" href="<?php echo esc_url($permalink); ?>" aria-label="<?php echo esc_attr($title); ?>">
                <?php if ($has_thumb): ?>
                  <?php echo get_the_post_thumbnail($post_id, $is_featured ? 'large' : 'medium_large'); ?>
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
                    $end_date = $event_end ? wp_date('d M', strtotime($event_end)) : '';
                  ?>
                    <span class="pill pill--date"><?php echo esc_html($end_date && $end_date !== $start_date ? $start_date . ' – ' . $end_date : $start_date); ?></span>
                  <?php else: ?>
                    <span class="bj-meta-label"><?php echo esc_html($is_featured ? 'Featured' : 'Story'); ?></span>
                    <span><?php echo esc_html(get_the_date('d M Y', $post_id)); ?></span>
                  <?php endif; ?>
                </div>
                <h3><a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a></h3>
                <?php if ($excerpt): ?>
                  <p><?php echo esc_html($excerpt); ?></p>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
        <div class="bj-rail-bar">
          <div class="bj-rail-track"><div class="bj-rail-thumb" data-thumb-for="rail-happening"></div></div>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- SECTION 02: LOCAL OFFERS -->
<?php if ($offers->have_posts()):
  $offer_business_ids = array_values(array_unique(array_filter(array_map(
      static fn($post) => absint(get_post_meta($post->ID, '_bjdc_offer_business', true)),
      $offers->posts
  ))));
  if ($offer_business_ids) {
      _prime_post_caches($offer_business_ids, false, false);
  }
?>
  <section class="bj-chapter bj-chapter--grouped" id="local-offers">
    <div class="container">
      <div class="bj-chapter-head">
        <div class="bj-chapter-title-wrap">
          <div class="bj-chapter-id">
            <span class="bj-chapter-num">02</span>
            <span class="bj-chapter-slash">/</span>
            <span class="bj-chapter-label">Local Offers</span>
          </div>
          <h2>Deals nearby</h2>
        </div>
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

<!-- SECTION 03: FROM THE COMMUNITY -->
<section class="bj-chapter bj-chapter--notice" id="community">
  <div class="container">
    <div class="bj-chapter-head">
      <div class="bj-chapter-title-wrap">
        <div class="bj-chapter-id">
          <span class="bj-chapter-num">03</span>
          <span class="bj-chapter-slash">/</span>
          <span class="bj-chapter-label">From the Community</span>
        </div>
        <h2>Noticeboard</h2>
      </div>
      <div class="bj-chapter-actions">
        <?php if ($community_posts && $community_posts->have_posts()): ?>
          <div class="bj-rail-controls" data-rail-controls="rail-community">
            <button type="button" class="bj-rail-btn" data-dir="-1" aria-label="Scroll left">&lsaquo;</button>
            <button type="button" class="bj-rail-btn" data-dir="1" aria-label="Scroll right">&rsaquo;</button>
          </div>
        <?php endif; ?>
        <a href="<?php echo esc_url(home_url('/contribute/')); ?>" class="bj-view-all bj-view-all--notice">Post a note &rarr;</a>
      </div>
    </div>

    <?php if ($community_posts && $community_posts->have_posts()): ?>
      <div class="bj-rail-wrap">
        <div class="bj-rail" id="rail-community" tabindex="0" aria-label="Community notices and discussions">
          <?php
          $accent_classes = ['bj-note-card--rust', 'bj-note-card--sage', 'bj-note-card--slate', 'bj-note-card--ochre'];
          $note_idx = 0;
          while ($community_posts->have_posts()): $community_posts->the_post();
            $accent = $accent_classes[$note_idx % count($accent_classes)];
            $note_idx++;
          ?>
            <article class="bj-note-card <?php echo esc_attr($accent); ?>">
              <div class="bj-note-card__type">Community</div>
              <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
              <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 12)); ?></p>
              <div class="bj-note-card__footer">
                <span><?php echo esc_html(get_the_author()); ?></span>
                <span><?php echo esc_html(get_the_date('d M')); ?></span>
              </div>
            </article>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <div class="bj-rail-bar">
          <div class="bj-rail-track"><div class="bj-rail-thumb" data-thumb-for="rail-community"></div></div>
        </div>
      </div>
    <?php else: ?>
      <div class="bj-notice-invite">
        <a href="<?php echo esc_url(home_url('/contribute/')); ?>" class="bj-note-tile bj-note-card--rust">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          <div>
            <span class="bj-note-card__type">Noticeboard</span>
            <h3>Share an update or concern</h3>
          </div>
          <span class="bj-note-tile__arrow" aria-hidden="true">&rarr;</span>
        </a>
        <a href="<?php echo esc_url(home_url('/submit-business/')); ?>" class="bj-note-tile bj-note-card--sage">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg>
          <div>
            <span class="bj-note-card__type">Directory</span>
            <h3>Suggest a local business</h3>
          </div>
          <span class="bj-note-tile__arrow" aria-hidden="true">&rarr;</span>
        </a>
        <a href="<?php echo esc_url(home_url('/stories/')); ?>" class="bj-note-tile bj-note-card--slate">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          <div>
            <span class="bj-note-card__type">Editorial</span>
            <h3>Browse neighbourhood Stories</h3>
          </div>
          <span class="bj-note-tile__arrow" aria-hidden="true">&rarr;</span>
        </a>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- SECTION 04: DISCOVER BUKIT JELUTONG -->
<?php if ($businesses->have_posts() || (!is_wp_error($areas) && $areas)): ?>
  <section class="bj-chapter bj-chapter--white" id="discover">
    <div class="container">
      <div class="bj-chapter-head">
        <div class="bj-chapter-title-wrap">
          <div class="bj-chapter-id">
            <span class="bj-chapter-num">04</span>
            <span class="bj-chapter-slash">/</span>
            <span class="bj-chapter-label">Discover</span>
          </div>
          <h2>Places &amp; services</h2>
        </div>
        <div class="bj-chapter-actions">
          <?php if ($businesses->have_posts()): ?>
            <div class="bj-rail-controls" data-rail-controls="rail-businesses">
              <button type="button" class="bj-rail-btn" data-dir="-1" aria-label="Scroll left">&lsaquo;</button>
              <button type="button" class="bj-rail-btn" data-dir="1" aria-label="Scroll right">&rsaquo;</button>
            </div>
          <?php endif; ?>
          <a href="<?php echo esc_url(home_url('/business/')); ?>" class="bj-view-all">Directory &rarr;</a>
        </div>
      </div>

      <?php if (!is_wp_error($areas) && $areas): ?>
        <nav class="bj-areas-strip" aria-label="Browse by commercial area">
          <a class="bj-area-link is-active" href="<?php echo esc_url(home_url('/business/')); ?>">All areas</a>
          <?php foreach ($areas as $term): ?>
            <a class="bj-area-link" href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($term->name); ?></a>
          <?php endforeach; ?>
        </nav>
      <?php endif; ?>

      <?php if ($businesses->have_posts()): ?>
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
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>

<!-- SECTION 05: USEFUL BUKIT JELUTONG -->
<section class="bj-chapter bj-chapter--grouped bj-chapter--last" id="useful">
  <div class="container">
    <div class="bj-chapter-head">
      <div class="bj-chapter-title-wrap">
        <div class="bj-chapter-id">
          <span class="bj-chapter-num">05</span>
          <span class="bj-chapter-slash">/</span>
          <span class="bj-chapter-label">Useful BJ</span>
        </div>
        <h2>Quick reference</h2>
      </div>
      <div class="bj-chapter-actions">
        <a href="<?php echo esc_url(home_url('/stories/')); ?>" class="bj-view-all">All guides &rarr;</a>
      </div>
    </div>

    <?php if ($guides_posts && $guides_posts->have_posts()): ?>
      <div class="bj-rail-wrap">
        <div class="bj-rail" id="rail-useful" tabindex="0" aria-label="Useful Bukit Jelutong guides">
          <?php while ($guides_posts->have_posts()): $guides_posts->the_post(); ?>
            <a href="<?php the_permalink(); ?>" class="bj-guide-tile">
              <span class="bj-guide-tile__icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
              </span>
              <span class="bj-guide-tile__label">Guide</span>
              <h3><?php the_title(); ?></h3>
            </a>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      </div>
    <?php else: ?>
      <div class="bj-guide-grid">
        <a href="<?php echo esc_url(home_url('/business/')); ?>" class="bj-guide-tile">
          <span class="bj-guide-tile__icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg>
          </span>
          <span class="bj-guide-tile__label">Directory</span>
          <h3>Local businesses</h3>
        </a>
        <a href="<?php echo esc_url(home_url('/event/')); ?>" class="bj-guide-tile">
          <span class="bj-guide-tile__icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
          </span>
          <span class="bj-guide-tile__label">Calendar</span>
          <h3>Events</h3>
        </a>
        <a href="<?php echo esc_url(home_url('/offer/')); ?>" class="bj-guide-tile">
          <span class="bj-guide-tile__icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5"/></svg>
          </span>
          <span class="bj-guide-tile__label">Deals</span>
          <h3>Local offers</h3>
        </a>
        <a href="<?php echo esc_url(home_url('/stories/')); ?>" class="bj-guide-tile">
          <span class="bj-guide-tile__icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          </span>
          <span class="bj-guide-tile__label">Editorial</span>
          <h3>Stories</h3>
        </a>
        <a href="<?php echo esc_url(home_url('/contribute/')); ?>" class="bj-guide-tile">
          <span class="bj-guide-tile__icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
          </span>
          <span class="bj-guide-tile__label">Community</span>
          <h3>Contribute</h3>
        </a>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
