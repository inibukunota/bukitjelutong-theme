<?php get_header(); ?>
<div class="container">
<header class="page-header"><p class="eyebrow">Local offers</p><h1>Offers</h1><p class="lead">Deals and promotions from local businesses.</p></header>

<?php if(have_posts()): ?>
<?php
global $wp_query;
$offer_business_ids = array_values(array_unique(array_filter(array_map(
    static fn($post) => absint(get_post_meta($post->ID, '_bjdc_offer_business', true)),
    $wp_query->posts
))));
if ($offer_business_ids) {
    _prime_post_caches($offer_business_ids, false, false);
}
?>
<div class="entity-grid">
<?php while(have_posts()): the_post(); $business=bjdc_get_offer_business(get_the_ID()); $start=get_post_meta(get_the_ID(),'_bjdc_offer_start',true); $end=get_post_meta(get_the_ID(),'_bjdc_offer_end',true); ?>
<article class="entity-card">
<?php if(has_post_thumbnail()): ?>
<a class="entity-card__image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium_large'); ?></a>
<?php else: ?>
<a class="entity-card__image" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>"><span class="entity-card__image-placeholder" aria-hidden="true"></span></a>
<?php endif; ?>
<div class="entity-card__body">
<p class="eyebrow">Offer</p>
<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
<?php if($business): ?><p class="meta">From <a href="<?php echo esc_url(get_permalink($business)); ?>"><?php echo esc_html(get_the_title($business)); ?></a></p><?php endif; ?>
<?php if($start || $end): ?><p class="meta"><?php echo esc_html($start ? wp_date('d M Y', strtotime($start)) : ''); ?><?php if($start && $end): ?> to <?php endif; ?><?php echo esc_html($end ? wp_date('d M Y', strtotime($end)) : ''); ?></p><?php endif; ?>
</div>
</article>
<?php endwhile; ?>
</div>
<?php the_posts_pagination(['mid_size'=>1,'prev_text'=>'Previous','next_text'=>'Next']); ?>
<?php else: ?>
<section class="empty-state"><h2>No offers found</h2><p>There are no current offers from local businesses.</p></section>
<?php endif; ?>
</div>
<?php get_footer(); ?>