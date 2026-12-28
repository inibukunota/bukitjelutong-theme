<?php get_header(); ?>

<div class="container">
<?php if (is_search()): ?>
  <header class="page-header search-results-header">
    <p class="eyebrow">Search</p>
    <h1>Search results<?php if (get_search_query()): ?> for “<?php echo esc_html(get_search_query()); ?>”<?php endif; ?></h1>
    <form class="home-search search-results-form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
      <label class="screen-reader-text" for="search-results-input">Search Bukit Jelutong</label>
      <div class="home-search__shell">
        <svg class="home-search__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <input id="search-results-input" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Search businesses, events, offers or stories">
        <button class="button" type="submit">Search</button>
      </div>
    </form>
  </header>

  <?php if (have_posts()): ?>
    <p class="results-count"><?php echo esc_html(sprintf(_n('%d result', '%d results', $wp_query->found_posts, 'bjdc'), $wp_query->found_posts)); ?></p>
    <div class="list-stack search-results-list">
      <?php
      $type_labels = [
          'business' => 'Business',
          'event' => 'Event',
          'offer' => 'Offer',
          'post' => 'Story',
          'page' => 'Page',
      ];
      ?>
      <?php while (have_posts()): the_post(); ?>
        <?php
        $post_type = get_post_type();
        $type_label = $type_labels[$post_type] ?? ucfirst($post_type);
        ?>
        <article class="list-item search-result-item">
          <div class="search-result-item__meta">
            <span class="pill pill--type"><?php echo esc_html($type_label); ?></span>
            <span class="meta"><?php echo esc_html(get_the_date()); ?></span>
          </div>
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <?php if (get_the_excerpt()): ?><p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 30)); ?></p><?php endif; ?>
        </article>
      <?php endwhile; ?>
    </div>
    <div class="pagination"><?php the_posts_pagination(); ?></div>
  <?php else: ?>
    <div class="empty-state">
      <h2>No results found</h2>
      <p>Try a different search term.</p>
    </div>
  <?php endif; ?>

<?php else: ?>
  <header class="page-header">
    <p class="eyebrow">From the neighbourhood</p>
    <h1>Latest stories</h1>
  </header>
  <div class="story-grid story-archive-grid">
    <?php if (have_posts()): while (have_posts()): the_post(); ?>
      <article class="story-item">
        <a href="<?php the_permalink(); ?>" class="story-item__image" aria-label="<?php echo esc_attr(get_the_title()); ?>">
          <?php if (has_post_thumbnail()): ?>
            <?php the_post_thumbnail('medium_large'); ?>
          <?php else: ?>
            <span class="story-item__image-placeholder" aria-hidden="true"></span>
          <?php endif; ?>
        </a>
        <div class="story-item__body">
          <p class="meta"><?php echo esc_html(get_the_date()); ?></p>
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
        </div>
      </article>
    <?php endwhile; else: ?>
      <p class="empty-state">No results found.</p>
    <?php endif; ?>
  </div>
<?php endif; ?>
</div>

<?php get_footer(); ?>