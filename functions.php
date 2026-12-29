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
    if (is_front_page()) {
        return 'A local guide to businesses, events, offers and useful stories in Bukit Jelutong.';
    }

    if (is_singular()) {
        $seo_description = get_post_meta(get_queried_object_id(), '_bjdc_seo_description', true);

        if ($seo_description) {
            return $seo_description;
        }

        $description = get_the_excerpt();

        if (!$description) {
            $description = wp_trim_words(
                wp_strip_all_tags(strip_shortcodes(get_the_content())),
                28,
                '...'
            );
        }

        if ($description) {
            return $description;
        }
    }

    if (is_post_type_archive('business')) {
        return 'Find local businesses, services and places around Bukit Jelutong.';
    }

    if (is_post_type_archive('event')) {
        return 'Discover events and activities happening in Bukit Jelutong.';
    }

    if (is_post_type_archive('offer')) {
        return 'Discover deals and promotions from businesses in Bukit Jelutong.';
    }

    if (get_query_var('bjdc_stories')) {
        return 'Read local stories, useful guides and community updates from Bukit Jelutong.';
    }

    if (is_tax()) {
        $description = term_description();

        if ($description) {
            return wp_trim_words(wp_strip_all_tags($description), 28, '...');
        }

        $term = get_queried_object();

        if ($term && !empty($term->name)) {
            return sprintf(
                'Browse businesses in Bukit Jelutong under %s.',
                $term->name
            );
        }
    }

    return 'A local guide to Bukit Jelutong businesses, events, offers and stories.';
}

function bjdc_output_meta_description() {
    if (is_search() || is_404()) {
        return;
    }

    $description = bjdc_seo_description();

    if ($description) {
        printf(
            '<meta name="description" content="%s">' . PHP_EOL,
            esc_attr(wp_strip_all_tags($description))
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

function bjdc_get_homepage_business_ids($count = 6) {
    $count = max(1, (int) $count);
    $cache_key = 'bjdc_home_business_ids';
    $ids = get_transient($cache_key);

    if (!is_array($ids)) {
        $ids = get_posts([
            'post_type' => 'business',
            'post_status' => 'publish',
            'fields' => 'ids',
            'posts_per_page' => -1,
            'no_found_rows' => true,
        ]);

        if ($ids) {
            shuffle($ids);
            $ids = array_slice($ids, 0, $count);
        }

        set_transient($cache_key, $ids, 30 * MINUTE_IN_SECONDS);
    }

    return array_slice($ids, 0, $count);
}

function bjdc_get_homepage_hub_businesses($limit = 30) {
    $limit = max(1, (int) $limit);
    $cache_key = 'bjdc_home_hub_businesses';
    $cached = get_transient($cache_key);

    if (is_array($cached)) {
        return array_slice($cached, 0, $limit);
    }

    $posts = get_posts([
        'post_type'      => 'business',
        'post_status'    => 'publish',
        'posts_per_page' => $limit,
        'orderby'        => 'title',
        'order'          => 'ASC',
        'no_found_rows'  => true,
    ]);

    if ($posts) {
        $ids = wp_list_pluck($posts, 'ID');
        update_object_term_cache($ids, 'business');
        update_meta_cache('post', $ids);
    }

    $items = [];
    foreach ($posts as $biz) {
        $areas = get_the_terms($biz->ID, 'commercial_area');
        $cats  = get_the_terms($biz->ID, 'business_category');
        $area_slugs = ($areas && !is_wp_error($areas)) ? wp_list_pluck($areas, 'slug') : [];
        $cat_slugs  = ($cats && !is_wp_error($cats)) ? wp_list_pluck($cats, 'slug') : [];
        $area_name  = ($areas && !is_wp_error($areas)) ? $areas[0]->name : '';
        $cat_name   = ($cats && !is_wp_error($cats)) ? $cats[0]->name : 'Business';
        $hours      = trim((string) get_post_meta($biz->ID, '_bjdc_opening_hours', true));

        $items[] = [
            'id'         => $biz->ID,
            'title'      => get_the_title($biz->ID),
            'url'        => get_permalink($biz->ID),
            'hub_slugs'  => implode(' ', $area_slugs),
            'hub_name'   => $area_name,
            'cat_slugs'  => implode(' ', $cat_slugs),
            'cat_name'   => $cat_name,
            'hours'      => $hours,
        ];
    }

    set_transient($cache_key, $items, 30 * MINUTE_IN_SECONDS);
    return $items;
}

function bjdc_flush_homepage_business_cache($post_id) {
    if (get_post_type($post_id) === 'business') {
        delete_transient('bjdc_home_business_ids');
        delete_transient('bjdc_home_hub_businesses');
    }
}
add_action('save_post_business', 'bjdc_flush_homepage_business_cache');
add_action('deleted_post', 'bjdc_flush_homepage_business_cache');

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
