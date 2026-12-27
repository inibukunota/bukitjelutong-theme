<?php get_header(); ?>

<div class="container">
<?php if (is_search()): ?>
  <header class="page-header search-results-header">
    <p class="eyebrow">Search</p>
    <h1>Search results<?php if (get_search_query()): ?> for “<?php echo esc_html(get_search_query()); ?>”<?php endif; ?></h1>
    <form class="home-search search-results-form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
      <label for="search-results-input">Search Bukit Jelutong</label>
      <div class="home-search__row">
        <input id="search-results-input" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Search businesses, stories and more">
        <button class="button" type="submit">Search</button>
      </div>
    </form>
  </header>

  <?php if (have_posts()): ?>
    <p class="results-count"><?php echo esc_html(sprintf(_n('%d result', '%d results', $wp_query->found_posts, 'bjdc'), $wp_query->found_posts)); ?></p>
    <div class="list-stack search-results-list">
      <?php while (have_posts()): the_post(); ?>
        <article class="list-item search-result-item">
          <p class="meta"><?php echo esc_html(get_the_date()); ?></p>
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
  <header class="page-header"><h1>Latest stories</h1></header>
  <div class="entity-grid">
    <?php if(have_posts()):while(have_posts()):the_post(); ?>
      <article class="entity-card"><div class="entity-card__body"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p class="meta"><?php echo esc_html(get_the_date()); ?></p><?php the_excerpt(); ?></div></article>
    <?php endwhile;else:?><p class="empty-state">No results found.</p><?php endif; ?>
  </div>
<?php endif; ?>
</div>

<?php get_footer(); ?>