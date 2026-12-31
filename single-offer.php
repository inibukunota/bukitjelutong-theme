<?php get_header(); ?>

<div class="container">
  <?php while (have_posts()): the_post(); ?>
    <?php
    $offer_start = get_post_meta(get_the_ID(), '_bjdc_offer_start', true);
    $offer_end = get_post_meta(get_the_ID(), '_bjdc_offer_end', true);
    $business = function_exists('bjdc_get_offer_business') ? bjdc_get_offer_business(get_the_ID()) : null;
    $status = bjdc_offer_status(get_the_ID());

    $start_date = $offer_start ? wp_date('d M Y', strtotime($offer_start)) : '';
    $end_date = $offer_end ? wp_date('d M Y', strtotime($offer_end)) : '';
    $valid_label = '';
    $valid_dates = '';

    if ($offer_start && $offer_end) {
        $valid_label = 'Valid';
        $valid_dates = $start_date . ' – ' . $end_date;
    } elseif ($offer_start) {
        $valid_label = 'Valid from';
        $valid_dates = $start_date;
    } elseif ($offer_end) {
        $valid_label = 'Valid until';
        $valid_dates = $end_date;
    }
    ?>
    <article class="business-profile">
      <header class="page-header">
        <a class="single-back-link" href="<?php echo esc_url(home_url('/offer/')); ?>">&lsaquo; Back to Offers</a>
        <p class="eyebrow">Offer</p>
        <h1><?php the_title(); ?></h1>
        <div class="pill-row">
          <span class="pill <?php echo esc_attr($status['class']); ?>"><span class="pill-dot" aria-hidden="true"></span><?php echo esc_html($status['label']); ?></span>
          <?php if ($business): ?>
            <span class="meta">From <a href="<?php echo esc_url(get_permalink($business)); ?>"><?php echo esc_html(get_the_title($business)); ?></a></span>
          <?php endif; ?>
        </div>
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
        </div>

        <aside class="business-sidebar">
          <section class="details-panel">
            <h2>Offer details</h2>
            <dl>
              <div class="detail-row">
                <dt>Status</dt>
                <dd><span class="pill <?php echo esc_attr($status['class']); ?>"><span class="pill-dot" aria-hidden="true"></span><?php echo esc_html($status['label']); ?></span></dd>
              </div>
              <?php if ($valid_dates): ?>
                <div class="detail-row">
                  <dt><?php echo esc_html($valid_label); ?></dt>
                  <dd><?php echo esc_html($valid_dates); ?></dd>
                </div>
              <?php endif; ?>
              <?php if ($business): ?>
                <div class="detail-row">
                  <dt>Business</dt>
                  <dd><a href="<?php echo esc_url(get_permalink($business)); ?>"><?php echo esc_html(get_the_title($business)); ?></a></dd>
                </div>
              <?php endif; ?>
            </dl>
            <?php if ($business): ?>
              <p class="details-panel__action"><a class="button button--full" href="<?php echo esc_url(get_permalink($business)); ?>">View business</a></p>
            <?php endif; ?>
          </section>
        </aside>
      </div>
    </article>
  <?php endwhile; ?>
</div>

<?php get_footer(); ?>