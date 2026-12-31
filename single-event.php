<?php get_header(); ?>

<div class="container">
  <?php while (have_posts()): the_post(); ?>
    <?php
    $event_start = get_post_meta(get_the_ID(), '_bjdc_event_start', true);
    $event_end = get_post_meta(get_the_ID(), '_bjdc_event_end', true);
    $event_location = get_post_meta(get_the_ID(), '_bjdc_event_location', true);
    $start_date = $event_start ? wp_date('j M Y', strtotime($event_start)) : '';
    $end_date = $event_end ? wp_date('j M Y', strtotime($event_end)) : '';
    $date_range = $start_date && $end_date && $end_date !== $start_date ? $start_date . ' – ' . $end_date : ($start_date ?: $end_date);
    $related_businesses = function_exists('bjdc_get_related_businesses') ? bjdc_get_related_businesses(get_the_ID()) : [];
    ?>
    <article class="business-profile">
      <header class="page-header">
        <a class="single-back-link" href="<?php echo esc_url(home_url('/event/')); ?>">&lsaquo; Back to Events</a>
        <p class="eyebrow">Event</p>
        <h1><?php the_title(); ?></h1>
        <?php if ($date_range): ?>
          <div class="pill-row">
            <span class="pill pill--date"><?php echo esc_html($date_range); ?></span>
          </div>
        <?php endif; ?>
      </header>

      <div class="business-layout">
        <div class="business-main">
          <?php if (has_post_thumbnail()): ?>
            <figure class="business-featured-image"><?php the_post_thumbnail('large'); ?></figure>
          <?php endif; ?>

          <?php if (get_the_content()): ?>
            <section class="content-section">
              <div class="entry-content"><?php the_content(); ?></div>
            </section>
          <?php endif; ?>

          <?php if ($related_businesses): ?>
            <section class="content-section">
              <h2>Related businesses</h2>
              <div class="entity-grid business-offer-grid">
                <?php foreach ($related_businesses as $business_id): ?>
                  <?php
                  $cats = get_the_terms($business_id, 'business_category');
                  $areas = get_the_terms($business_id, 'commercial_area');
                  ?>
                  <article class="entity-card">
                    <a class="entity-card__image" href="<?php echo esc_url(get_permalink($business_id)); ?>" aria-label="<?php echo esc_attr(get_the_title($business_id)); ?>">
                      <?php if (has_post_thumbnail($business_id)): ?>
                        <?php echo get_the_post_thumbnail($business_id, 'medium_large'); ?>
                      <?php else: ?>
                        <span class="entity-card__image-placeholder" aria-hidden="true"></span>
                      <?php endif; ?>
                    </a>
                    <div class="entity-card__body">
                      <?php if ($cats && !is_wp_error($cats)): ?>
                        <p class="meta"><?php echo esc_html(implode(' · ', wp_list_pluck(array_slice($cats, 0, 2), 'name'))); ?></p>
                      <?php endif; ?>
                      <h3><a href="<?php echo esc_url(get_permalink($business_id)); ?>"><?php echo esc_html(get_the_title($business_id)); ?></a></h3>
                      <?php if ($areas && !is_wp_error($areas)): ?>
                        <p class="meta"><?php echo esc_html($areas[0]->name); ?></p>
                      <?php endif; ?>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            </section>
          <?php endif; ?>
        </div>

        <?php if ($date_range || $event_location): ?>
          <aside class="business-sidebar">
            <section class="details-panel">
              <h2>Event details</h2>
              <dl>
                <?php if ($date_range): ?>
                  <div class="detail-row">
                    <dt><?php echo esc_html($end_date && $end_date !== $start_date ? 'Dates' : 'Date'); ?></dt>
                    <dd><?php echo esc_html($date_range); ?></dd>
                  </div>
                <?php endif; ?>
                <?php if ($event_location): ?>
                  <div class="detail-row">
                    <dt>Location</dt>
                    <dd><?php echo esc_html($event_location); ?></dd>
                  </div>
                <?php endif; ?>
              </dl>
              <p class="details-panel__action"><a class="button button--full" href="<?php echo esc_url(home_url('/event/')); ?>">View all events</a></p>
            </section>
          </aside>
        <?php endif; ?>
      </div>
    </article>
  <?php endwhile; ?>
</div>

<?php get_footer(); ?>