<?php get_header(); ?>
<div class="container">
<header class="page-header"><p class="eyebrow">What's happening around Bukit Jelutong</p><h1>Events</h1><p class="lead">Discover events and activities happening in the community.</p></header>

<?php if(have_posts()): ?>
<div class="entity-grid">
<?php while(have_posts()): the_post(); $start=get_post_meta(get_the_ID(),'_bjdc_event_start',true); $end=get_post_meta(get_the_ID(),'_bjdc_event_end',true); $location=get_post_meta(get_the_ID(),'_bjdc_event_location',true); ?>
<article class="entity-card">
<?php if(has_post_thumbnail()): ?>
<a class="entity-card__image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium_large'); ?></a>
<?php else: ?>
<a class="entity-card__image" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>"><span class="entity-card__image-placeholder" aria-hidden="true"></span></a>
<?php endif; ?>
<div class="entity-card__body">
<p class="eyebrow">Event</p>
<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
<?php if($start || $end): ?><p class="meta"><?php echo esc_html($start ? date_i18n(get_option('date_format').' '.get_option('time_format'), strtotime($start)) : ''); ?><?php if($start && $end): ?> to <?php endif; ?><?php echo esc_html($end ? date_i18n(get_option('date_format').' '.get_option('time_format'), strtotime($end)) : ''); ?></p><?php endif; ?>
<?php if($location): ?><p class="meta"><?php echo esc_html($location); ?></p><?php endif; ?>
</div>
</article>
<?php endwhile; ?>
</div>
<?php the_posts_pagination(['mid_size'=>1,'prev_text'=>'Previous','next_text'=>'Next']); ?>
<?php else: ?>
<section class="empty-state"><h2>No events found</h2><p>There are no upcoming events in the community.</p></section>
<?php endif; ?>
</div>
<?php get_footer(); ?>