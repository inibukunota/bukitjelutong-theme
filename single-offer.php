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

if ($offer_start) {
    $start_date = wp_date('d M Y', strtotime($offer_start));
    $end_date = $offer_end ? wp_date('d M Y', strtotime($offer_end)) : '';

    echo '<p><strong>' . esc_html($end_date ? 'Valid:' : 'Valid from:') . '</strong> ' . esc_html($end_date ? $start_date . ' – ' . $end_date : $start_date) . '</p>';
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