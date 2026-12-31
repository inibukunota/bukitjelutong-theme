<?php defined('ABSPATH') || exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="google-adsense-account" content="ca-pub-2296271147296221">
<?php if (!is_user_logged_in()): ?>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-3P47C0BHEE"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-3P47C0BHEE');
</script>
<?php endif; ?>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content">Skip to main content</a>
<div class="site">
<header class="site-header">
  <div class="container site-header-inner">
    <a class="site-title" href="<?php echo esc_url(home_url('/')); ?>">
      <?php if (is_front_page()): ?>
        <h1 class="site-title__name"><?php bloginfo('name'); ?></h1>
      <?php else: ?>
        <span class="site-title__name"><?php bloginfo('name'); ?></span>
      <?php endif; ?>
      <span class="site-title__tag"><?php echo esc_html(get_theme_mod('bjdc_tagline', 'Bukit Jelutong local guide')); ?></span>
    </a>
    <div class="site-header__actions">
      <?php bjdc_nav(); ?>
      <button type="button" class="site-search-toggle" id="bjdc-search-toggle" aria-expanded="false" aria-controls="bjdc-search-drawer">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <span class="site-search-toggle__label">Search</span>
      </button>
    </div>
  </div>
  <div class="site-search-drawer" id="bjdc-search-drawer" hidden>
    <div class="container">
      <form class="site-search-drawer__form" action="<?php echo esc_url(home_url('/')); ?>" method="get" role="search">
        <label class="screen-reader-text" for="bjdc-drawer-search-input">Search Bukit Jelutong</label>
        <input id="bjdc-drawer-search-input" type="search" name="s" placeholder="Search businesses, events, offers or stories">
        <button class="button" type="submit">Search</button>
      </form>
    </div>
  </div>
</header>
<main id="main-content" class="site-main">