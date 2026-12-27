<?php get_header(); ?>

<?php
$queried_term = get_queried_object();
$taxonomy_eyebrow = 'Directory';
if ($queried_term && !is_wp_error($queried_term) && isset($queried_term->taxonomy)) {
    if ($queried_term->taxonomy === 'commercial_area') {
        $taxonomy_eyebrow = 'Commercial area';
    } elseif ($queried_term->taxonomy === 'business_category') {
        $taxonomy_eyebrow = 'Business category';
    }
}
?>

<div class="container">
  <header class="page-header">
    <p class="eyebrow"><?php echo esc_html($taxonomy_eyebrow); ?></p>
    <h1><?php single_term_title(); ?></h1>
    <?php the_archive_description('<div class="lead">', '</div>'); ?>
  </header>

  <?php if (have_posts()): ?>
    <div class="entity-grid area-business-grid">
      <?php while (have_posts()): the_post(); ?>
        <?php
        $cats = get_the_terms(get_the_ID(), 'business_category');
        $areas = get_the_terms(get_the_ID(), 'commercial_area');
        ?>
        <article class="entity-card">
          <a class="entity-card__image" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
            <?php if (has_post_thumbnail()): ?>
              <?php the_post_thumbnail('medium_large'); ?>
            <?php else: ?>
              <span class="entity-card__image-placeholder" aria-hidden="true"></span>
            <?php endif; ?>
          </a>
          <div class="entity-card__body">
            <?php if ($cats && !is_wp_error($cats)): ?>
              <p class="meta"><?php echo esc_html(implode(' · ', wp_list_pluck(array_slice($cats, 0, 2), 'name'))); ?></p>
            <?php endif; ?>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <?php if ($areas && !is_wp_error($areas)): ?>
              <p class="meta"><?php echo esc_html($areas[0]->name); ?></p>
            <?php endif; ?>
          </div>
        </article>
      <?php endwhile; ?>
    </div>

    <?php the_posts_pagination(['mid_size' => 1, 'prev_text' => 'Previous', 'next_text' => 'Next']); ?>
  <?php else: ?>
    <p class="empty-state">No businesses found.</p>
  <?php endif; ?>
</div>

<?php get_footer(); ?>
