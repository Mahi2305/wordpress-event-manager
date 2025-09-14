<?php get_header(); ?>
<div class="event-detail">
    <h1><?php the_title(); ?></h1>
    <div><?php the_content(); ?></div>
    <?php echo do_shortcode('[event_register id="' . get_the_ID() . '"]'); ?>
</div>
<?php get_footer(); ?>
