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
      <span class="site-title__name"><?php bloginfo('name'); ?></span>
      <span class="site-title__tag"><?php echo esc_html(get_theme_mod('bjdc_tagline', 'Bukit Jelutong local guide')); ?></span>
    </a>
    <?php bjdc_nav(); ?>
  </div>
</header>
<main id="main-content" class="site-main">