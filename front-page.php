<?php get_header(); ?>

<div class="container">
  <section class="home-hero">
    <p class="eyebrow">Bukit Jelutong Digital Community</p>
    <h1>Find what you need in Bukit Jelutong.</h1>
    <p class="lead">Discover local businesses, see what’s happening and read useful stories from the neighbourhood.</p>
    <form class="home-search" action="<?php echo esc_url(home_url('/')); ?>" method="get">
      <label for="home-search-input">Search Bukit Jelutong</label>
      <div class="home-search__row">
        <input id="home-search-input" type="search" name="s" placeholder="Businesses, events or stories">
        <button class="button" type="submit">Search</button>
      </div>
    </form>
  </section>

  <?php
  $now = current_time('Y-m-d H:i:s');

  $events = new WP_Query([
      'post_type' => 'event',
      'post_status' => 'publish',
      'posts_per_page' => 3,
      'meta_key' => '_bjdc_event_start',
      'meta_query' => [[
          'key' => '_bjdc_event_start',
          'value' => $now,
          'compare' => '>=',
          'type' => 'DATETIME',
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

      <div class="home-event-carousel">
        <button class="home-event-carousel__button home-event-carousel__button--prev" type="button" aria-label="Previous event">←</button>
        <div class="home-event-rail">
        <?php while ($events->have_posts()): $events->the_post(); ?>
          <?php
          $event_start = get_post_meta(get_the_ID(), '_bjdc_event_start', true);
          $event_end = get_post_meta(get_the_ID(), '_bjdc_event_end', true);
          $event_location = get_post_meta(get_the_ID(), '_bjdc_event_location', true);
          ?>
          <article class="home-event-card">
            <?php if (has_post_thumbnail()): ?>
              <a class="home-event-card__image" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
                <?php the_post_thumbnail('large'); ?>
              </a>
            <?php else: ?>
              <a class="home-event-card__image" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
                <span class="home-event-card__image-placeholder" aria-hidden="true"></span>
              </a>
            <?php endif; ?>
            <div class="home-event-card__body">
              <?php if ($event_start): ?>
                <p class="meta">
                  <?php
                  $start_date = wp_date('d/M/Y', strtotime($event_start));
                  $end_date = $event_end ? wp_date('d/M/Y', strtotime($event_end)) : '';
                  echo esc_html($end_date && $end_date !== $start_date ? $start_date . ' – ' . $end_date : $start_date);
                  ?>
                </p>
              <?php endif; ?>
              <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
              <?php if ($event_location): ?>
                <p class="meta"><?php echo esc_html($event_location); ?></p>
              <?php endif; ?>
              <?php if (get_the_excerpt()): ?>
                <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 30)); ?></p>
              <?php endif; ?>
            </div>
          </article>
        <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <button class="home-event-carousel__button home-event-carousel__button--next" type="button" aria-label="Next event">→</button>
      </div>
      <script>
        document.querySelectorAll('.home-event-carousel').forEach(function(carousel) {
          const rail = carousel.querySelector('.home-event-rail');
          const cards = rail.querySelectorAll('.home-event-card');
          const prev = carousel.querySelector('.home-event-carousel__button--prev');
          const next = carousel.querySelector('.home-event-carousel__button--next');
          if (!rail || !cards.length) return;
          const update = function() {
            const max = rail.scrollWidth - rail.clientWidth - 1;
            prev.disabled = rail.scrollLeft <= 1;
            next.disabled = rail.scrollLeft >= max;
          };
          const move = function(direction) {
            const gap = parseFloat(getComputedStyle(rail).gap) || 0;
            rail.scrollBy({ left: direction * (cards[0].offsetWidth + gap), behavior: 'smooth' });
          };
          prev.addEventListener('click', function() { move(-1); });
          next.addEventListener('click', function() { move(1); });
          rail.addEventListener('scroll', update, { passive: true });
          window.addEventListener('resize', update);
          update();
        });
      </script>
    </section>
  <?php endif; ?>

  <?php
  $now_offer = current_time('Y-m-d H:i:s');
  $offers = new WP_Query([
      'post_type' => 'offer',
      'post_status' => 'publish',
      'posts_per_page' => -1,
      'orderby' => 'title',
      'order' => 'ASC',
      'no_found_rows' => true,
  ]);
  ?>

  <?php if ($offers->have_posts()): ?>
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
          $offer_end = get_post_meta(get_the_ID(), '_bjdc_offer_end', true);
          $offer_is_active = !$offer_end || $offer_end >= $now_offer;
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
              <p class="meta">
                <?php echo esc_html($offer_is_active ? 'Active' : 'Ended'); ?>
                <?php if ($offer_business): ?>
                  · <?php echo esc_html(get_the_title($offer_business)); ?>
                <?php endif; ?>
              </p>
              <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            </div>
          </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    </section>
  <?php endif; ?>

  <?php
  $businesses = new WP_Query([
      'post_type' => 'business',
      'post_status' => 'publish',
      'posts_per_page' => 6,
      'orderby' => 'rand',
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
            <span class="area-card__name"><?php echo esc_html($term->name); ?></span>
            <span class="area-card__arrow" aria-hidden="true">→</span>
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
            <p class="meta"><?php echo esc_html(get_the_date()); ?></p>
            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
          </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    </section>
  <?php endif; ?>
</div>

<?php get_footer(); ?>
