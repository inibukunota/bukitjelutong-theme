</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <p class="footer-title"><?php bloginfo('name'); ?></p>
      <p class="footer-copy">A local guide to businesses, events, offers and stories in Bukit Jelutong.</p>
    </div>
    <nav aria-label="Footer">
      <ul class="footer-links">
        <li><a href="<?php echo esc_url(home_url('/business/')); ?>">Businesses</a></li>
        <li><a href="<?php echo esc_url(home_url('/event/')); ?>">Events</a></li>
        <li><a href="<?php echo esc_url(home_url('/offer/')); ?>">Offers</a></li>
        <li><a href="<?php echo esc_url(home_url('/stories/')); ?>">Stories</a></li>
        <li><a href="<?php echo esc_url(home_url('/contribute/')); ?>">Contribute</a></li>
      </ul>
    </nav>
  </div>
  <div class="container footer-bottom">
    <p>&copy; <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?></p>
  </div>
</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>