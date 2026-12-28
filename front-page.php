<?php
defined('ABSPATH') || exit;

get_header();

$now = current_time('Y-m-d');

// Dynamic category chips mapped to existing business_category slugs
$hero_category_map = [
    'Eat & Drink' => 'food-beverage',
    'Shopping' => 'retail',
    'Services' => 'professional-services',
    'Health & Wellness' => 'health-medical',
    'Automotive' => 'automotive',
    'Home & Living' => 'home-living',
    'Education' => 'education',
    'Things to Do' => 'entertainment',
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

// Build compact "On the board today" pulse items from real content
$pulse_items = [];
if ($latest_stories->have_posts()) {
    $first_story = $latest_stories->posts[0];
    $pulse_items[] = [
        'title' => get_the_title($first_story),
        'url' => get_permalink($first_story),
        'label' => 'Story',
    ];
}
if ($events->have_posts()) {
    $first_event = $events->posts[0];
    $pulse_items[] = [
        'title' => get_the_title($first_event),
        'url' => get_permalink($first_event),
        'label' => 'Event',
    ];
}
if ($offers->have_posts()) {
    $offer_count = count($offers->posts);
    $pulse_items[] = [
        'title' => sprintf(_n('%d active local offer', '%d active local offers', $offer_count, 'bjdc'), $offer_count),
        'url' => home_url('/offer/'),
        'label' => 'Offers',
    ];
}

// Build combined "01 / What's Happening" rail items (featured story + upcoming events + recent stories)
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
          Neighbourhood Portal &middot; Shah Alam U8
        </p>
        <h1>Your Guide to Bukit Jelutong</h1>
        <p class="bj-hero__lead">A calm, useful noticeboard for residents and visitors &mdash; what&rsquo;s happening around the neighbourhood, local offers, community updates and places worth knowing.</p>
      </div>
      <?php if ($pulse_items): ?>
        <aside class="bj-pulse" aria-label="On the board today">
          <p class="bj-pulse__label">On the board today</p>
          <ul class="bj-pulse__list">
            <?php foreach ($pulse_items as $pulse): ?>
              <li class="bj-pulse__item">
                <a href="<?php echo esc_url($pulse['url']); ?>"><?php echo esc_html($pulse['title']); ?></a>
                <span class="bj-pulse__meta"><?php echo esc_html($pulse['label']); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </aside>
      <?php endif; ?>
    </div>

    <div class="bj-explore-prompt">
      <p class="bj-explore-prompt__title">What are you looking for?</p>
      <nav class="bj-cat-row" aria-label="Explore local categories">
        <?php foreach ($hero_category_map as $label => $slug):
          $term = get_term_by('slug', $slug, 'business_category');
          $url = ($term && !is_wp_error($term))
              ? get_term_link($term)
              : add_query_arg('business_category', $slug, home_url('/business/'));
          if (is_wp_error($url)) {
              $url = home_url('/business/');
          }
        ?>
          <a class="bj-cat-chip" href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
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
        <div>
          <div class="bj-chapter-id">
            <span class="bj-chapter-num">01</span>
            <span class="bj-chapter-slash">/</span>
            <span class="bj-chapter-label">What&rsquo;s Happening</span>
          </div>
          <h2>Stories, updates &amp; local events</h2>
          <p class="bj-chapter-sub">A quick read on what is changing, opening or coming up around Bukit Jelutong.</p>
        </div>
        <div class="bj-chapter-actions">
          <div class="bj-rail-controls" data-rail-controls="rail-happening">
            <button type="button" class="bj-rail-btn" data-dir="-1" aria-label="Scroll left">&lsaquo;</button>
            <button type="button" class="bj-rail-btn" data-dir="1" aria-label="Scroll right">&rsaquo;</button>
          </div>
          <a href="<?php echo esc_url(home_url('/stories/')); ?>" class="bj-view-all">View all stories &rarr;</a>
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
            $excerpt = has_excerpt($post_id) ? get_the_excerpt($post_id) : wp_trim_words(wp_strip_all_tags($post_obj->post_content), 22);
            $event_start = $is_event ? get_post_meta($post_id, '_bjdc_event_start', true) : '';
            $event_end = $is_event ? get_post_meta($post_id, '_bjdc_event_end', true) : '';
          ?>
            <article class="bj-card<?php echo $is_featured ? ' bj-card--featured' : ''; ?>">
              <a class="bj-card__media" href="<?php echo esc_url($permalink); ?>" aria-label="<?php echo esc_attr($title); ?>">
                <?php if ($has_thumb): ?>
                  <?php echo get_the_post_thumbnail($post_id, $is_featured ? 'large' : 'medium_large'); ?>
                <?php else: ?>
                  <span class="bj-card__placeholder<?php echo $is_event ? ' bj-card__placeholder--event' : ' bj-card__placeholder--story'; ?>" aria-hidden="true">
                    <span class="bj-card__placeholder-tag"><?php echo esc_html($is_event ? 'Event' : ($is_featured ? 'Featured Story' : 'Story')); ?></span>
                  </span>
                <?php endif; ?>
              </a>
              <div class="bj-card__body">
                <div class="bj-card__meta-row">
                  <?php if ($is_event && $event_start):
                    $start_date = wp_date('d M Y', strtotime($event_start));
                    $end_date = $event_end ? wp_date('d M Y', strtotime($event_end)) : '';
                  ?>
                    <span class="pill pill--date"><?php echo esc_html($end_date && $end_date !== $start_date ? $start_date . ' – ' . $end_date : $start_date); ?></span>
                  <?php else: ?>
                    <span class="bj-meta-label"><?php echo esc_html($is_featured ? 'Featured Story' : 'Story'); ?></span>
                    <span><?php echo esc_html(get_the_date('d M Y', $post_id)); ?></span>
                  <?php endif; ?>
                </div>
                <h3><a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a></h3>
                <?php if ($excerpt): ?>
                  <p><?php echo esc_html($excerpt); ?></p>
                <?php endif; ?>
                <div class="bj-card__foot">
                  <a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($is_event ? 'Event details' : 'Read story'); ?></a>
                  <span aria-hidden="true">&rarr;</span>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
        <div class="bj-rail-hint">
          <span>Scroll horizontally to explore &rarr;</span>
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
        <div>
          <div class="bj-chapter-id">
            <span class="bj-chapter-num">02</span>
            <span class="bj-chapter-slash">/</span>
            <span class="bj-chapter-label">Local Offers</span>
          </div>
          <h2>Deals from nearby businesses</h2>
          <p class="bj-chapter-sub">Useful promotions happening locally across Bukit Jelutong.</p>
        </div>
        <div class="bj-chapter-actions">
          <div class="bj-rail-controls" data-rail-controls="rail-offers">
            <button type="button" class="bj-rail-btn" data-dir="-1" aria-label="Scroll left">&lsaquo;</button>
            <button type="button" class="bj-rail-btn" data-dir="1" aria-label="Scroll right">&rsaquo;</button>
          </div>
          <a href="<?php echo esc_url(home_url('/offer/')); ?>" class="bj-view-all">View all offers &rarr;</a>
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
                    <span>Until <?php echo esc_html(wp_date('d M Y', strtotime($offer_end))); ?></span>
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
        <div class="bj-rail-hint">
          <span>Promotions from local Bukit Jelutong businesses</span>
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
      <div>
        <div class="bj-chapter-id">
          <span class="bj-chapter-num">03</span>
          <span class="bj-chapter-slash">/</span>
          <span class="bj-chapter-label">From the Community</span>
        </div>
        <h2>The neighbourhood noticeboard</h2>
        <p class="bj-chapter-sub">Resident opinions, notices, local concerns and everyday recommendations from Bukit Jelutong.</p>
      </div>
      <div class="bj-chapter-actions">
        <?php if ($community_posts && $community_posts->have_posts()): ?>
          <div class="bj-rail-controls" data-rail-controls="rail-community">
            <button type="button" class="bj-rail-btn" data-dir="-1" aria-label="Scroll left">&lsaquo;</button>
            <button type="button" class="bj-rail-btn" data-dir="1" aria-label="Scroll right">&rsaquo;</button>
          </div>
        <?php endif; ?>
        <a href="<?php echo esc_url(home_url('/contribute/')); ?>" class="bj-view-all bj-view-all--notice">Contribute &rarr;</a>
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
              <div class="bj-note-card__type">Community Note</div>
              <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
              <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
              <div class="bj-note-card__footer">
                <span><?php echo esc_html(get_the_author()); ?></span>
                <span><?php echo esc_html(get_the_date('d M Y')); ?></span>
              </div>
            </article>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <div class="bj-rail-hint">
          <span>Scroll horizontally for more community notes</span>
          <div class="bj-rail-track"><div class="bj-rail-thumb" data-thumb-for="rail-community"></div></div>
        </div>
      </div>
    <?php else: ?>
      <div class="bj-notice-invite">
        <article class="bj-note-card bj-note-card--rust">
          <div class="bj-note-card__type">Share a Notice</div>
          <h3>Have a local update, concern or recommendation?</h3>
          <p>Residents can submit community notices, observations or ideas to appear on the Bukit Jelutong noticeboard.</p>
          <div class="bj-note-card__footer">
            <a href="<?php echo esc_url(home_url('/contribute/')); ?>">Submit a note &rarr;</a>
          </div>
        </article>
        <article class="bj-note-card bj-note-card--sage">
          <div class="bj-note-card__type">Local Businesses</div>
          <h3>Know a place worth adding to the directory?</h3>
          <p>Help neighbours discover new cafés, workshops, clinics and services across every commercial area in Bukit Jelutong.</p>
          <div class="bj-note-card__footer">
            <a href="<?php echo esc_url(home_url('/submit-business/')); ?>">Suggest a business &rarr;</a>
          </div>
        </article>
        <article class="bj-note-card bj-note-card--slate">
          <div class="bj-note-card__type">Editorial</div>
          <h3>Read the latest stories from around Bukit Jelutong</h3>
          <p>Browse neighbourhood updates, guides and local stories published on BJDC.</p>
          <div class="bj-note-card__footer">
            <a href="<?php echo esc_url(home_url('/stories/')); ?>">Browse Stories &rarr;</a>
          </div>
        </article>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- SECTION 04: DISCOVER BUKIT JELUTONG -->
<?php if ($businesses->have_posts() || (!is_wp_error($areas) && $areas)): ?>
  <section class="bj-chapter bj-chapter--white" id="discover">
    <div class="container">
      <div class="bj-chapter-head">
        <div>
          <div class="bj-chapter-id">
            <span class="bj-chapter-num">04</span>
            <span class="bj-chapter-slash">/</span>
            <span class="bj-chapter-label">Discover Bukit Jelutong</span>
          </div>
          <h2>Places &amp; local services</h2>
          <p class="bj-chapter-sub">Explore by commercial area or browse a curated slice of the local directory.</p>
        </div>
        <div class="bj-chapter-actions">
          <?php if ($businesses->have_posts()): ?>
            <div class="bj-rail-controls" data-rail-controls="rail-businesses">
              <button type="button" class="bj-rail-btn" data-dir="-1" aria-label="Scroll left">&lsaquo;</button>
              <button type="button" class="bj-rail-btn" data-dir="1" aria-label="Scroll right">&rsaquo;</button>
            </div>
          <?php endif; ?>
          <a href="<?php echo esc_url(home_url('/business/')); ?>" class="bj-view-all">Full directory &rarr;</a>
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
              $cat_label = ($cat_terms && !is_wp_error($cat_terms)) ? implode(' · ', wp_list_pluck(array_slice($cat_terms, 0, 2), 'name')) : 'Local Business';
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
                  <div class="bj-card__meta-row"><span><?php echo esc_html($cat_label); ?></span></div>
                  <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                  <div class="bj-card__foot">
                    <span><?php echo esc_html($area_label ?: 'Bukit Jelutong'); ?></span>
                    <span aria-hidden="true">&rarr;</span>
                  </div>
                </div>
              </article>
            <?php endwhile; wp_reset_postdata(); ?>
          </div>
          <div class="bj-rail-hint">
            <span>Randomly refreshed selection from the BJDC directory</span>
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
      <div>
        <div class="bj-chapter-id">
          <span class="bj-chapter-num">05</span>
          <span class="bj-chapter-slash">/</span>
          <span class="bj-chapter-label">Useful Bukit Jelutong</span>
        </div>
        <h2>Evergreen guides &amp; local reference</h2>
        <p class="bj-chapter-sub">Practical information you come back to &mdash; directory links, events, stories and neighbourhood essentials.</p>
      </div>
      <div class="bj-chapter-actions">
        <div class="bj-rail-controls" data-rail-controls="rail-useful">
          <button type="button" class="bj-rail-btn" data-dir="-1" aria-label="Scroll left">&lsaquo;</button>
          <button type="button" class="bj-rail-btn" data-dir="1" aria-label="Scroll right">&rsaquo;</button>
        </div>
        <a href="<?php echo esc_url(home_url('/stories/')); ?>" class="bj-view-all">All guides &rarr;</a>
      </div>
    </div>

    <div class="bj-rail-wrap">
      <div class="bj-rail" id="rail-useful" tabindex="0" aria-label="Useful Bukit Jelutong links and guides">
        <?php if ($guides_posts && $guides_posts->have_posts()): ?>
          <?php while ($guides_posts->have_posts()): $guides_posts->the_post(); ?>
            <a href="<?php the_permalink(); ?>" class="bj-guide-card">
              <div class="bj-guide-card__cat">Local Guide</div>
              <h3><?php the_title(); ?></h3>
              <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 18)); ?></p>
              <div class="bj-guide-card__arrow">Open guide &rarr;</div>
            </a>
          <?php endwhile; wp_reset_postdata(); ?>
        <?php else: ?>
          <a href="<?php echo esc_url(home_url('/business/')); ?>" class="bj-guide-card">
            <div class="bj-guide-card__cat">Directory</div>
            <h3>Browse all local businesses</h3>
            <p>Search and filter services, food, retail and clinics across every commercial area in Bukit Jelutong.</p>
            <div class="bj-guide-card__arrow">Open directory &rarr;</div>
          </a>
          <a href="<?php echo esc_url(home_url('/event/')); ?>" class="bj-guide-card">
            <div class="bj-guide-card__cat">Calendar</div>
            <h3>Upcoming neighbourhood events</h3>
            <p>Keep track of community gatherings, pop-ups, workshops and activities around U8.</p>
            <div class="bj-guide-card__arrow">View events &rarr;</div>
          </a>
          <a href="<?php echo esc_url(home_url('/offer/')); ?>" class="bj-guide-card">
            <div class="bj-guide-card__cat">Promotions</div>
            <h3>Current local offers</h3>
            <p>Useful promotions and deals shared by businesses operating in Bukit Jelutong.</p>
            <div class="bj-guide-card__arrow">View offers &rarr;</div>
          </a>
          <a href="<?php echo esc_url(home_url('/stories/')); ?>" class="bj-guide-card">
            <div class="bj-guide-card__cat">Editorial</div>
            <h3>Stories &amp; local updates</h3>
            <p>Read articles, features and updates from across the Bukit Jelutong neighbourhood.</p>
            <div class="bj-guide-card__arrow">Read Stories &rarr;</div>
          </a>
          <a href="<?php echo esc_url(home_url('/contribute/')); ?>" class="bj-guide-card">
            <div class="bj-guide-card__cat">Community</div>
            <h3>Contribute to BJDC</h3>
            <p>Share a story tip, event, offer or correction to help keep the local guide accurate.</p>
            <div class="bj-guide-card__arrow">Get involved &rarr;</div>
          </a>
        <?php endif; ?>
      </div>
      <div class="bj-rail-hint">
        <span>Evergreen reference for residents &amp; newcomers</span>
        <div class="bj-rail-track"><div class="bj-rail-thumb" data-thumb-for="rail-useful"></div></div>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
