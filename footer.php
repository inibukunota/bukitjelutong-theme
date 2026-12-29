</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <p class="footer-title"><?php bloginfo('name'); ?></p>
      <p class="footer-copy">The local guide and digital neighbourhood noticeboard for Bukit Jelutong — businesses, events, offers, stories and community updates.</p>
    </div>
    <nav aria-label="Footer">
      <ul class="footer-links">
        <li><a href="<?php echo esc_url(home_url('/stories/')); ?>">Stories</a></li>
        <li><a href="<?php echo esc_url(home_url('/event/')); ?>">Events</a></li>
        <li><a href="<?php echo esc_url(home_url('/offer/')); ?>">Offers</a></li>
        <li><a href="<?php echo esc_url(home_url('/business/')); ?>">Businesses</a></li>
        <li><a href="<?php echo esc_url(home_url('/contribute/')); ?>">Contribute</a></li>
      </ul>
    </nav>
  </div>
  <div class="container footer-bottom">
    <p>&copy; <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?></p>
  </div>
</footer>
</div>
<?php
$tab_is_home = is_front_page();
$tab_is_stories = (bool) get_query_var('bjdc_stories') || is_singular('post') || is_home() || is_post_type_archive('event') || is_singular('event');
$tab_is_offer = is_post_type_archive('offer') || is_singular('offer');
$tab_is_business = is_post_type_archive('business') || is_singular('business') || is_tax('business_category') || is_tax('commercial_area');
$tab_is_community = is_page('contribute') || is_page('submit-business');
?>
<nav class="hig-tabbar" aria-label="Mobile navigation">
  <a href="<?php echo esc_url(home_url('/')); ?>" class="hig-tabbar__item<?php echo $tab_is_home ? ' is-active' : ''; ?>">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
    <span>Home</span>
  </a>
  <a href="<?php echo esc_url(home_url('/stories/')); ?>" class="hig-tabbar__item<?php echo $tab_is_stories ? ' is-active' : ''; ?>">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
    <span>Stories</span>
  </a>
  <a href="<?php echo esc_url(home_url('/offer/')); ?>" class="hig-tabbar__item<?php echo $tab_is_offer ? ' is-active' : ''; ?>">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5"/></svg>
    <span>Offers</span>
  </a>
  <a href="<?php echo esc_url(home_url('/business/')); ?>" class="hig-tabbar__item<?php echo $tab_is_business ? ' is-active' : ''; ?>">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg>
    <span>Businesses</span>
  </a>
  <a href="<?php echo esc_url(home_url('/contribute/')); ?>" class="hig-tabbar__item<?php echo $tab_is_community ? ' is-active' : ''; ?>">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
    <span>Contribute</span>
  </a>
</nav>
<?php wp_footer(); ?>
</body>
</html>