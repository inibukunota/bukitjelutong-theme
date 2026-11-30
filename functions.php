<?php
defined('ABSPATH') || exit;

function bjdc_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'gallery', 'caption', 'style', 'script']);
}
add_action('after_setup_theme', 'bjdc_setup');

function bjdc_customize($wp_customize) {
    $wp_customize->add_setting('bjdc_tagline', [
        'default' => 'Bukit Jelutong local guide',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('bjdc_tagline', [
        'label' => 'Header tagline',
        'section' => 'title_tagline',
        'type' => 'text',
    ]);
}
add_action('customize_register', 'bjdc_customize');

function bjdc_assets() {
    $style_path = get_stylesheet_directory() . '/style.css';
    $style_version = file_exists($style_path) ? filemtime($style_path) : '0.4.7';
    wp_enqueue_style('bjdc-style', get_stylesheet_uri(), [], $style_version);
}
add_action('wp_enqueue_scripts', 'bjdc_assets');

function bjdc_register_rewrites() {
    add_rewrite_rule('^stories/?$', 'index.php?bjdc_stories=1', 'top');
}
add_action('init', 'bjdc_register_rewrites');

function bjdc_query_vars($vars) {
    $vars[] = 'bjdc_stories';
    return $vars;
}
add_filter('query_vars', 'bjdc_query_vars');

function bjdc_stories_template($template) {
    if (get_query_var('bjdc_stories')) {
        return get_template_directory() . '/index.php';
    }
    return $template;
}
add_filter('template_include', 'bjdc_stories_template');

function bjdc_flush_rewrites_once() {
    if (get_option('bjdc_rewrite_version') !== '1') {
        flush_rewrite_rules(false);
        update_option('bjdc_rewrite_version', '1');
    }
}
add_action('init', 'bjdc_flush_rewrites_once', 99);

function bjdc_nav() {
    $blog_url = get_option('page_for_posts')
        ? get_permalink(get_option('page_for_posts'))
        : home_url('/stories/');

    $links = [
        'Businesses' => get_post_type_archive_link('business') ?: home_url('/business/'),
        'Events' => get_post_type_archive_link('event') ?: home_url('/event/'),
        'Offers' => get_post_type_archive_link('offer') ?: home_url('/offer/'),
        'Blog' => $blog_url,
    ];
    echo '<nav class="site-nav" aria-label="Primary"><ul>';
    foreach ($links as $label => $url) {
        printf('<li><a href="%s">%s</a></li>', esc_url($url), esc_html($label));
    }
    echo '</nav>';
}
