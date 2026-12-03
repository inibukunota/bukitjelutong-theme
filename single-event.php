<?php get_header(); ?>
<div class="container">
<?php while (have_posts()): the_post(); ?>
<article class="single-entry">
<?php if (has_post_thumbnail()) the_post_thumbnail('large'); ?>
<h1><?php the_title(); ?></h1>
<?php
$event_start = get_post_meta(get_the_ID(), '_bjdc_event_start', true);
$event_end = get_post_meta(get_the_ID(), '_bjdc_event_end', true);
$event_location = get_post_meta(get_the_ID(), '_bjdc_event_location', true);

if ($event_start) {
    $start_timestamp = strtotime($event_start);
    $end_timestamp = $event_end ? strtotime($event_end) : false;
    $start_date = wp_date('j M Y', $start_timestamp);
    $end_date = $end_timestamp ? wp_date('j M Y', $end_timestamp) : '';

    echo '<p><strong>' . esc_html($end_date && $end_date !== $start_date ? 'Dates' : 'Date') . ':</strong> ' . esc_html($end_date && $end_date !== $start_date ? $start_date . ' – ' . $end_date : $start_date) . '</p>';

    $start_time = wp_date('g:i A', $start_timestamp);
    $end_time = $end_timestamp ? wp_date('g:i A', $end_timestamp) : '';
    if ($start_time !== '12:00 AM' || ($end_time && $end_time !== '12:00 AM')) {
        echo '<p><strong>Time:</strong> ' . esc_html($end_time && $end_time !== $start_time ? $start_time . ' – ' . $end_time : $start_time) . '</p>';
    }
}
if ($event_location) {
    echo '<p><strong>Location:</strong> ' . esc_html($event_location) . '</p>';
}
?>
<div class="entry-content"><?php the_content(); ?></div>
<?php $bs = bjdc_get_related_businesses(get_the_ID()); if ($bs): ?>
<section>
<h2>Related businesses</h2>
<div class="card-grid">
<?php foreach ($bs as $id): ?>
<article class="card"><h3><a href="<?php echo esc_url(get_permalink($id)); ?>"><?php echo esc_html(get_the_title($id)); ?></a></h3></article>
<?php endforeach; ?>
</div>
</section>
<?php endif; ?>
</article>
<?php endwhile; ?>
</div>
<?php get_footer(); ?>