<?php get_header(); ?>
<div class="container">
<?php while (have_posts()): the_post(); ?>
<article class="single-entry">
<?php if (has_post_thumbnail()) the_post_thumbnail('large'); ?>
<h1><?php the_title(); ?></h1>
<?php
$offer_start = get_post_meta(get_the_ID(), '_bjdc_offer_start', true);
$offer_end = get_post_meta(get_the_ID(), '_bjdc_offer_end', true);
$business = bjdc_get_offer_business(get_the_ID());

if ($offer_start || $offer_end) {
    $start_date = $offer_start ? wp_date('d M Y', strtotime($offer_start)) : '';
    $end_date = $offer_end ? wp_date('d M Y', strtotime($offer_end)) : '';

    if ($offer_start && $offer_end) {
        $valid_label = 'Valid:';
        $valid_dates = $start_date . ' – ' . $end_date;
    } elseif ($offer_start) {
        $valid_label = 'Valid from:';
        $valid_dates = $start_date;
    } else {
        $valid_label = 'Valid until:';
        $valid_dates = $end_date;
    }

    echo '<p><strong>' . esc_html($valid_label) . '</strong> ' . esc_html($valid_dates) . '</p>';
}

if ($business) {
    echo '<p><strong>Business:</strong> <a href="' . esc_url(get_permalink($business)) . '">' . esc_html(get_the_title($business)) . '</a></p>';
}
?>
<div class="entry-content"><?php the_content(); ?></div>
</article>
<?php endwhile; ?>
</div>
<?php get_footer(); ?>