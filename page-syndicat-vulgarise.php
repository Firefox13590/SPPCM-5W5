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

  <div class="video-grid">
    <?php if ( $videos->have_posts() ) : ?>
      <?php while ( $videos->have_posts() ) : $videos->the_post(); ?>
        <?php $video = get_field( 'video' ); ?>
        <div class="video-item">
          <h3><?php the_title(); ?></h3>
          <div class="video-embed">
            <?php if ( $video ) : ?>
              <?php echo $video; ?>
            <?php else : ?>
              <div class="video-placeholder">Vidéo à venir</div>
            <?php endif; ?>
          </div>
        </div>
      <?php endwhile; wp_reset_postdata(); ?>
    <?php else : ?>
      <?php for ( $i = 0; $i < 4; $i++ ) : ?>
        <div class="video-item">
          <h3>Vidéo à venir</h3>
          <div class="video-embed">
            <div class="video-placeholder">Bientôt disponible</div>
          </div>
        </div>
      <?php endfor; ?>
    <?php endif; ?>
  </div>
</main>

<?php
get_sidebar();
get_footer();
?>