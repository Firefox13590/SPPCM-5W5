<?php

/**
 * Page de Régie interne
 *
 * @package Underscores
 */
get_header();
?>

<main id="convention-collective">
    <h2 id="titre-convention">Convention collective et outils</h2>
    <?php
    $argConvention = array(
        'post_type' => 'convention',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC'
    );
    $queryConvention = new WP_Query($argConvention);
    ?>
    <div class="documents-convention">
    <?php
    if ($queryConvention && $queryConvention->have_posts()):
        while ($queryConvention->have_posts()):
            $queryConvention->the_post();

            $icone = get_field('icone');
            $lien = get_field('lien');
    ?>
            <article class="document-convention <?php if ($queryConvention->current_post === 0) echo 'latest'; ?> <?php if ($queryConvention->current_post === $queryConvention->post_count - 1 && $queryConvention->post_count % 2 === 0) echo 'last-even'; ?>">
                <div id="document-convention-header">
                    <?php if ($icone) : ?>
                        <div class="icone-document">
                            <img src="<?php echo esc_url($icone['url']); ?>" alt="<?php echo esc_attr($icone['alt']); ?>">
                        </div>
                    <?php endif; ?>
                    <h3 class="titre-document"><?php the_title(); ?></h3>
                </div>
                <?php if ($lien) : ?>
                    <a class="lien-document-container" href="<?php echo esc_url($lien); ?>"
                        target="_blank"
                        rel="noopener noreferrer">
                        Voir le document
                    </a>
                <?php endif; ?>
            </article>
    <?php
        endwhile;
    endif;
    ?>
    </div>
</main>
<?php
get_footer();
?>