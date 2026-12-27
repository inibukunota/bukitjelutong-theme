<?php get_header(); ?>

<div class="container">
  <header class="page-header">
    <p class="eyebrow">Local directory</p>
    <h1>Businesses in Bukit Jelutong</h1>
    <p class="lead">Find local businesses, services and places around Bukit Jelutong.</p>
  </header>

  <section class="directory-tools">
    <form class="directory-filters" method="get" action="<?php echo esc_url(get_post_type_archive_link('business')); ?>">
      <div class="filter-search">
        <label for="business-search">Search businesses</label>
        <input id="business-search" name="s" type="search" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Business name or keyword">
      </div>

      <?php
      $categories = get_terms(['taxonomy' => 'business_category', 'hide_empty' => true]);
      $areas = get_terms(['taxonomy' => 'commercial_area', 'hide_empty' => true]);
      $selected_category = isset($_GET['business_category']) ? sanitize_text_field(wp_unslash($_GET['business_category'])) : '';
      $selected_area = isset($_GET['commercial_area']) ? sanitize_text_field(wp_unslash($_GET['commercial_area'])) : '';
      $has_active_filters = get_search_query() !== '' || $selected_category !== '' || $selected_area !== '';
      ?>

      <div class="filter-grid">
        <div>
          <label for="business-category">Category</label>
          <select id="business-category" name="business_category">
            <option value="">All categories</option>
            <?php if (!is_wp_error($categories)): ?>
              <?php foreach ($categories as $term): ?>
                <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($selected_category, $term->slug); ?>><?php echo esc_html($term->name); ?></option>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
        </div>

        <div>
          <label for="commercial-area">Commercial area</label>
          <select id="commercial-area" name="commercial_area">
            <option value="">All areas</option>
            <?php if (!is_wp_error($areas)): ?>
              <?php foreach ($areas as $term): ?>
                <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($selected_area, $term->slug); ?>><?php echo esc_html($term->name); ?></option>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
        </div>
      </div>

      <div class="filter-actions">
        <button class="button" type="submit">Apply filters</button>
        <?php if ($has_active_filters): ?>
          <a href="<?php echo esc_url(get_post_type_archive_link('business')); ?>">Clear</a>
        <?php endif; ?>
      </div>
    </form>
  </section>

  <?php if (have_posts()): ?>
    <div class="directory-results">
      <p class="results-count"><?php echo esc_html(sprintf(_n('%d business', '%d businesses', $wp_query->found_posts, 'bjdc'), $wp_query->found_posts)); ?></p>
      <div class="entity-grid">
        <?php while (have_posts()): the_post(); ?>
          <?php
          $cats = get_the_terms(get_the_ID(), 'business_category');
          $areas_for_business = get_the_terms(get_the_ID(), 'commercial_area');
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
              <p class="eyebrow">Business</p>
              <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
              <?php if ($cats && !is_wp_error($cats)): ?>
                <p class="meta"><?php echo esc_html(implode(' · ', wp_list_pluck($cats, 'name'))); ?></p>
              <?php endif; ?>
              <?php if ($areas_for_business && !is_wp_error($areas_for_business)): ?>
                <p class="meta"><?php echo esc_html(implode(' · ', wp_list_pluck($areas_for_business, 'name'))); ?></p>
              <?php endif; ?>
              <?php if (get_the_excerpt()): ?>
                <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
              <?php endif; ?>
            </div>
          </article>
        <?php endwhile; ?>
      </div>
      <?php the_posts_pagination(['mid_size' => 1, 'prev_text' => 'Previous', 'next_text' => 'Next']); ?>
    </div>
  <?php else: ?>
    <section class="empty-state">
      <h2>No businesses found</h2>
      <p>Try a different search, category or commercial area.</p>
      <p><a href="<?php echo esc_url(get_post_type_archive_link('business')); ?>">View all businesses</a></p>
    </section>
  <?php endif; ?>
</div>

<?php get_footer(); ?>