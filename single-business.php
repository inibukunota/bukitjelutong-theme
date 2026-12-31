<?php get_header(); ?>

<div class="container">
  <?php while (have_posts()): the_post(); ?>
    <?php
    $id = get_the_ID();
    $cats = get_the_terms($id, 'business_category');
    $areas = get_the_terms($id, 'commercial_area');
    $address = get_post_meta($id, '_bjdc_address', true);
    $phone = get_post_meta($id, '_bjdc_phone', true);
    $website = get_post_meta($id, '_bjdc_website', true);
    $hours = get_post_meta($id, '_bjdc_opening_hours', true);
    $map = get_post_meta($id, '_bjdc_maps_url', true);
    ?>
    <article class="business-profile">
      <header class="page-header">
        <a class="single-back-link" href="<?php echo esc_url(home_url('/business/')); ?>">&lsaquo; Back to Businesses</a>
        <p class="eyebrow">Business</p>
        <h1><?php the_title(); ?></h1>
        <?php if ($cats || $areas): ?>
          <div class="tag-list">
            <?php if ($cats && !is_wp_error($cats)): ?>
              <?php foreach ($cats as $t): ?>
                <a href="<?php echo esc_url(get_term_link($t)); ?>"><?php echo esc_html($t->name); ?></a>
              <?php endforeach; ?>
            <?php endif; ?>
            <?php if ($areas && !is_wp_error($areas)): ?>
              <?php foreach ($areas as $t): ?>
                <a href="<?php echo esc_url(get_term_link($t)); ?>"><?php echo esc_html($t->name); ?></a>
              <?php endforeach; ?>
            <?php endif; ?>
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
              <h2>About</h2>
              <div class="entry-content"><?php the_content(); ?></div>
            </section>
          <?php endif; ?>

          <?php $events = bjdc_get_business_events($id); if ($events): ?>
            <section class="content-section business-events">
              <div class="section-heading">
                <div>
                  <p class="eyebrow">What’s happening</p>
                  <h2>Upcoming events</h2>
                </div>
                <a href="<?php echo esc_url(home_url('/event/')); ?>">View all events</a>
              </div>
              <div class="business-event-list">
                <?php foreach ($events as $e): ?>
                  <article class="business-event-card">
                    <a class="business-event-card__image" href="<?php echo esc_url(get_permalink($e)); ?>">
                      <?php if (has_post_thumbnail($e)): ?>
                        <?php echo get_the_post_thumbnail($e, 'large'); ?>
                      <?php else: ?>
                        <span class="business-event-card__image-placeholder" aria-hidden="true"></span>
                      <?php endif; ?>
                    </a>
                    <div class="business-event-card__body">
                      <?php
                      $start = get_post_meta($e, '_bjdc_event_start', true);
                      $end = get_post_meta($e, '_bjdc_event_end', true);
                      ?>
                      <?php if ($start): ?>
                        <p class="meta">
                          <?php
                          echo esc_html(wp_date(get_option('date_format') . ' · ' . get_option('time_format'), strtotime($start)));
                          if ($end) {
                              echo esc_html(' – ' . wp_date(get_option('time_format'), strtotime($end)));
                          }
                          ?>
                        </p>
                      <?php endif; ?>
                      <h3><a href="<?php echo esc_url(get_permalink($e)); ?>"><?php echo esc_html(get_the_title($e)); ?></a></h3>
                      <?php $location = get_post_meta($e, '_bjdc_event_location', true); if ($location): ?>
                        <p class="meta"><?php echo esc_html($location); ?></p>
                      <?php endif; ?>
                      <?php $excerpt = get_the_excerpt($e); if ($excerpt): ?>
                        <p><?php echo esc_html(wp_trim_words($excerpt, 30)); ?></p>
                      <?php endif; ?>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            </section>
          <?php endif; ?>

          <?php $offers = bjdc_get_business_offers($id); if ($offers): ?>
            <section class="content-section business-offers">
              <div class="section-heading">
                <div>
                  <p class="eyebrow">Deals and promotions</p>
                  <h2>Current offers</h2>
                </div>
                <a href="<?php echo esc_url(home_url('/offer/')); ?>">View all offers</a>
              </div>
              <div class="entity-grid business-offer-grid">
                <?php foreach ($offers as $o): ?>
                  <article class="entity-card">
                    <a class="entity-card__image" href="<?php echo esc_url(get_permalink($o)); ?>">
                      <?php if (has_post_thumbnail($o)): ?>
                        <?php echo get_the_post_thumbnail($o, 'medium_large'); ?>
                      <?php else: ?>
                        <span class="entity-card__image-placeholder" aria-hidden="true"></span>
                      <?php endif; ?>
                    </a>
                    <div class="entity-card__body">
                      <?php
                      $offer_start = get_post_meta($o, '_bjdc_offer_start', true);
                      $offer_end = get_post_meta($o, '_bjdc_offer_end', true);
                      $offer_status = bjdc_offer_status($o);
                      ?>
                      <div class="pill-row">
                        <span class="pill <?php echo esc_attr($offer_status['class']); ?>"><span class="pill-dot" aria-hidden="true"></span><?php echo esc_html($offer_status['label']); ?></span>
                      </div>
                      <h3><a href="<?php echo esc_url(get_permalink($o)); ?>"><?php echo esc_html(get_the_title($o)); ?></a></h3>
                      <?php if ($offer_start || $offer_end): ?>
                        <p class="meta">
                          <?php if ($offer_start && $offer_end): ?>
                            <?php echo esc_html(wp_date('d M Y', strtotime($offer_start)) . ' – ' . wp_date('d M Y', strtotime($offer_end))); ?>
                          <?php elseif ($offer_start): ?>
                            <?php echo esc_html('Valid from ' . wp_date('d M Y', strtotime($offer_start))); ?>
                          <?php else: ?>
                            <?php echo esc_html('Valid until ' . wp_date('d M Y', strtotime($offer_end))); ?>
                          <?php endif; ?>
                        </p>
                      <?php endif; ?>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            </section>
          <?php endif; ?>
        </div>

        <aside class="business-sidebar">
          <section class="details-panel">
            <h2>Business details</h2>
            <dl>
              <?php if ($address): ?>
                <div class="detail-row"><dt>Address</dt><dd><?php echo nl2br(esc_html($address)); ?></dd></div>
              <?php endif; ?>
              <?php if ($phone): ?>
                <div class="detail-row"><dt>Phone</dt><dd><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a></dd></div>
              <?php endif; ?>
              <?php if ($website): ?>
                <div class="detail-row"><dt>Website</dt><dd><a href="<?php echo esc_url($website); ?>" target="_blank" rel="noopener"><?php echo esc_html(wp_parse_url($website, PHP_URL_HOST) ?: $website); ?></a></dd></div>
              <?php endif; ?>
              <?php if ($hours): ?>
                <div class="detail-row"><dt>Opening hours</dt><dd><?php echo nl2br(esc_html($hours)); ?></dd></div>
              <?php endif; ?>
            </dl>
            <?php if ($map): ?>
              <p class="details-panel__action"><a class="button button--full" href="<?php echo esc_url($map); ?>" target="_blank" rel="noopener">Open in Google Maps</a></p>
            <?php endif; ?>
          </section>
        </aside>
      </div>
    </article>
  <?php endwhile; ?>
</div>

<?php get_footer(); ?>