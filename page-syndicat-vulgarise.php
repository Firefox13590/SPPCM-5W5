<?php
    get_header(); 
?>

<main id="syndicat-vulgarise">

  <h2>Syndicat Vulgarisé</h2>

  <?php
  $videos = new WP_Query( array(
    'post_type'      => 'video',
    'posts_per_page' => -1,
  ) );
  ?>

  <?php if ( $videos->have_posts() ) : ?>    
    <div class="video-grid">
      <?php while ( $videos->have_posts() ) : $videos->the_post(); ?>
        <div class="video-item">
          <h3><?php the_title(); ?></h3>
          <div class="video-embed">
            <?php echo get_field( 'video' ); ?>
          </div>
        </div>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  <?php endif; ?>
</main>


<?php
get_sidebar();
get_footer();
?>