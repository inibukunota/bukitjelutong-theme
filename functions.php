<?php
defined('ABSPATH') || exit;

function bjdc_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'gallery', 'caption', 'style', 'script']);
}
add_action('after_setup_theme', 'bjdc_setup');

function bjdc_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'bjdc_disable_emojis');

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
    $style_version = file_exists($style_path) ? filemtime($style_path) : '0.5.0';
    wp_enqueue_style('bjdc-style', get_stylesheet_uri(), [], $style_version);

    $script_path = get_stylesheet_directory() . '/assets/portal.js';
    if (file_exists($script_path)) {
        wp_enqueue_script('bjdc-portal', get_stylesheet_directory_uri() . '/assets/portal.js', [], filemtime($script_path), true);
    }
}
add_action('wp_enqueue_scripts', 'bjdc_assets');

function bjdc_register_rewrites() {
    add_rewrite_rule('^stories/page/([0-9]+)/?$', 'index.php?bjdc_stories=1&paged=$matches[1]', 'top');
    add_rewrite_rule('^stories/?$', 'index.php?bjdc_stories=1', 'top');
}
add_action('init', 'bjdc_register_rewrites');

function bjdc_stories_document_title($parts) {
    if (get_query_var('bjdc_stories')) {
        $parts['title'] = 'Stories';
    }
    return $parts;
}
add_filter('document_title_parts', 'bjdc_stories_document_title');

function bjdc_query_vars($vars) {
    $vars[] = 'bjdc_stories';
    return $vars;
}
add_filter('query_vars', 'bjdc_query_vars');

function bjdc_stories_template($template) {
    if (get_query_var('bjdc_stories')) {
        return get_template_directory() . '/stories.php';
    }
    return $template;
}
add_filter('template_include', 'bjdc_stories_template');

function bjdc_body_classes($classes) {
    if (is_front_page() && !get_query_var('bjdc_stories')) {
        $classes[] = 'bjdc-portal-home';
    }
    return $classes;
}
add_filter('body_class', 'bjdc_body_classes');

function bjdc_remove_hentry($classes) {
    return array_diff($classes, ['hentry']);
}
add_filter('post_class', 'bjdc_remove_hentry');

function bjdc_redirect_blog_to_stories() {
    if (is_admin() || wp_doing_ajax()) {
        return;
    }

    $request_path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');

    if ($request_path === 'blog' || str_starts_with($request_path, 'blog/')) {
        wp_safe_redirect(home_url('/stories/'), 301);
        exit;
    }
}
add_action('template_redirect', 'bjdc_redirect_blog_to_stories');

function bjdc_flush_rewrites_on_theme_switch() {
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'bjdc_flush_rewrites_on_theme_switch');

function bjdc_seo_description() {
    static $cache = [];

    $paged = max(1, (int) (get_query_var('paged') ?: get_query_var('page')));
    $cache_key = implode(':', [
        is_front_page() ? 'home' : 'other',
        is_singular() ? 's' . get_queried_object_id() : 'ns',
        get_query_var('bjdc_stories') ? 'stories' : '',
        is_post_type_archive() ? (string) get_query_var('post_type') : '',
        is_tax() ? 't' . get_queried_object_id() : '',
        $paged,
    ]);

    if (array_key_exists($cache_key, $cache)) {
        return $cache[$cache_key];
    }

    $description = '';

    if (is_front_page()) {
        $description = 'A local guide to businesses, events, offers and useful stories in Bukit Jelutong.';
    } elseif (is_singular()) {
        $post_id = get_queried_object_id();
        $seo_description = get_post_meta($post_id, '_bjdc_seo_description', true);

        if ($seo_description) {
            $description = $seo_description;
        } else {
            $description = get_the_excerpt($post_id);

            if (!$description) {
                $content = get_post_field('post_content', $post_id);
                $description = wp_trim_words(
                    wp_strip_all_tags(strip_shortcodes((string) $content)),
                    28,
                    '...'
                );
            }
        }
    } elseif (is_post_type_archive('business')) {
        $description = 'Find local businesses, services and places around Bukit Jelutong.';
    } elseif (is_post_type_archive('event')) {
        $description = 'Discover events and activities happening in Bukit Jelutong.';
    } elseif (is_post_type_archive('offer')) {
        $description = 'Discover deals and promotions from businesses in Bukit Jelutong.';
    } elseif (get_query_var('bjdc_stories')) {
        $description = 'Read local stories, useful guides and community updates from Bukit Jelutong.';
    } elseif (is_tax()) {
        $term_desc = term_description();

        if ($term_desc) {
            $description = wp_trim_words(wp_strip_all_tags($term_desc), 28, '...');
        } else {
            $term = get_queried_object();

            if ($term && !empty($term->name)) {
                $description = sprintf(
                    'Browse businesses in Bukit Jelutong under %s.',
                    $term->name
                );
            }
        }
    }

    if (!$description) {
        $description = 'A local guide to Bukit Jelutong businesses, events, offers and stories.';
    }

    $cache[$cache_key] = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($description)));

    return $cache[$cache_key];
}

function bjdc_canonical_url() {
    if (is_search() || is_404()) {
        return '';
    }

    if (is_singular()) {
        return wp_get_canonical_url(get_queried_object_id()) ?: get_permalink(get_queried_object_id());
    }

    if (is_front_page()) {
        return home_url('/');
    }

    $paged = max(1, (int) (get_query_var('paged') ?: get_query_var('page')));
    $url = '';

    if (get_query_var('bjdc_stories')) {
        $url = home_url('/stories/');
    } elseif (is_post_type_archive()) {
        $url = get_post_type_archive_link(get_query_var('post_type')) ?: '';
    } elseif (is_tax() || is_category() || is_tag()) {
        $term_link = get_term_link(get_queried_object());
        $url = !is_wp_error($term_link) ? $term_link : '';
    }

    if ($url && $paged > 1) {
        $url = trailingslashit($url) . 'page/' . $paged . '/';
    }

    return $url;
}

function bjdc_output_canonical() {
    if (is_singular() || is_search() || is_404()) {
        return;
    }

    $url = bjdc_canonical_url();

    if ($url) {
        printf('<link rel="canonical" href="%s">' . PHP_EOL, esc_url($url));
    }
}
add_action('wp_head', 'bjdc_output_canonical', 1);

function bjdc_output_meta_description() {
    if (is_search() || is_404()) {
        return;
    }

    $description = bjdc_seo_description();

    if ($description) {
        printf(
            '<meta name="description" content="%s">' . PHP_EOL,
            esc_attr($description)
        );
    }
}
add_action('wp_head', 'bjdc_output_meta_description', 1);

function bjdc_robots($robots) {
    if (is_search() || is_404()) {
        $robots['noindex'] = true;
        $robots['follow'] = true;
    }

    if (is_category('uncategorized')) {
        $robots['noindex'] = true;
        $robots['follow'] = true;
    }

    if (is_post_type_archive('business') && (isset($_GET['business_category']) || isset($_GET['commercial_area']))) {
        $robots['noindex'] = true;
        $robots['follow'] = true;
    }

    if (is_tax() && !is_paged()) {
        $term = get_queried_object();

        if ($term && isset($term->count) && (int) $term->count === 0) {
            $robots['noindex'] = true;
            $robots['follow'] = true;
        }
    }

    return $robots;
}

add_filter('wp_robots', 'bjdc_robots');

function bjdc_offer_status($post_id) {
    $offer_end = get_post_meta($post_id, '_bjdc_offer_end', true);
    $today = current_time('Y-m-d');

    if (!$offer_end) {
        return ['label' => 'Active', 'class' => 'pill--active'];
    }

    $end_date = substr($offer_end, 0, 10);

    if ($end_date < $today) {
        return ['label' => 'Ended', 'class' => 'pill--ended'];
    }

    $soon_threshold = wp_date('Y-m-d', strtotime($today . ' +7 days'));
    if ($end_date <= $soon_threshold) {
        return ['label' => 'Ending soon', 'class' => 'pill--ending'];
    }

    return ['label' => 'Active', 'class' => 'pill--active'];
}

function bjdc_nav() {
    $links = [
        'Stories' => [
            'url' => home_url('/stories/'),
            'active' => (bool) get_query_var('bjdc_stories') || is_singular('post') || is_home() || is_post_type_archive('event') || is_singular('event'),
        ],
        'Offers' => [
            'url' => get_post_type_archive_link('offer') ?: home_url('/offer/'),
            'active' => is_post_type_archive('offer') || is_singular('offer'),
        ],
        'Businesses' => [
            'url' => get_post_type_archive_link('business') ?: home_url('/business/'),
            'active' => is_post_type_archive('business') || is_singular('business') || is_tax('business_category') || is_tax('commercial_area'),
        ],
        'Contribute' => [
            'url' => home_url('/contribute/'),
            'active' => is_page('contribute') || is_page('submit-business'),
        ],
    ];

    echo '<nav class="site-nav" aria-label="Primary"><ul>';

    foreach ($links as $label => $item) {
        $classes = $item['active'] ? ' class="is-active" aria-current="page"' : '';
        printf('<li><a href="%s"%s>%s</a></li>', esc_url($item['url']), $classes, esc_html($label));
    }

    echo '</ul></nav>';
}
