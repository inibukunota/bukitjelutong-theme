<?php get_header(); ?>

<div class="container">
  <?php while (have_posts()): the_post(); ?>
    <?php
    $post_id = get_the_ID();
    $related_businesses = function_exists('bjdc_get_related_businesses')
        ? bjdc_get_related_businesses($post_id)
        : [];
    if ($related_businesses) {
        update_object_term_cache(wp_list_pluck($related_businesses, 'ID'), 'business');
    }

    $cat_ids = wp_get_post_categories($post_id);
    $related_args = [
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 3,
        'post__not_in'   => [$post_id],
        'no_found_rows'  => true,
    ];
    if ($cat_ids) {
        $related_args['category__in'] = $cat_ids;
    }
    $related_stories = get_posts($related_args);

    if (!$related_stories && $cat_ids) {
        unset($related_args['category__in']);
        $related_stories = get_posts($related_args);
    }
    ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class('business-profile'); ?>>
      <header class="page-header">
        <a class="single-back-link" href="<?php echo esc_url(home_url('/stories/')); ?>">&lsaquo; Back to Stories</a>
        <p class="eyebrow">Stories</p>
        <h1><?php the_title(); ?></h1>
        <p class="meta"><?php echo esc_html(get_the_date()); ?></p>
      </header>

      <div class="business-layout">
        <div class="business-main">
          <?php if (has_post_thumbnail()): ?>
            <figure class="business-featured-image">
              <?php the_post_thumbnail('large'); ?>
            </figure>
          <?php endif; ?>

          <div class="entry-content">
            <?php the_content(); ?>
          </div>
        </div>

        <aside class="business-sidebar">
          <div class="business-sidebar__sticky">
            <?php if ($related_businesses): ?>
              <section class="details-panel">
                <h2>Related businesses</h2>
                <dl>
                  <?php foreach ($related_businesses as $biz):
                    $biz_id = is_object($biz) ? $biz->ID : absint($biz);
                    $biz_areas = get_the_terms($biz_id, 'commercial_area');
                    $area_name = ($biz_areas && !is_wp_error($biz_areas)) ? $biz_areas[0]->name : '';
                  ?>
                    <div class="detail-row">
                      <dt><?php echo esc_html($area_name ?: 'Business'); ?></dt>
                      <dd><a href="<?php echo esc_url(get_permalink($biz_id)); ?>"><?php echo esc_html(get_the_title($biz_id)); ?></a></dd>
                    </div>
                  <?php endforeach; ?>
                </dl>
              </section>
            <?php endif; ?>

            <?php if ($related_stories): ?>
              <section class="details-panel">
                <h2>Related reading</h2>
                <dl>
                  <?php foreach ($related_stories as $story):
                    $story_cats = get_the_category($story->ID);
                    $story_meta = ($story_cats ? $story_cats[0]->name . ' · ' : '') . get_the_date('d M', $story->ID);
                  ?>
                    <div class="detail-row">
                      <dt><?php echo esc_html($story_meta); ?></dt>
                      <dd><a href="<?php echo esc_url(get_permalink($story->ID)); ?>"><?php echo esc_html(get_the_title($story->ID)); ?></a></dd>
                    </div>
                  <?php endforeach; ?>
                </dl>
                <p class="details-panel__action">
                  <a class="button button--full" href="<?php echo esc_url(home_url('/stories/')); ?>">All stories</a>
                </p>
              </section>
            <?php endif; ?>
          </div>
        </aside>
      </div>
    </article>
  <?php endwhile; ?>
</div>

<?php get_footer(); ?>