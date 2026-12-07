<?php get_header(); ?>

<main id="primary" class="page-recherche">
    <h1>Résultats pour « <?php echo esc_html(get_search_query(false)); ?> »</h1>

    <?php get_search_form(); ?>

    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article class="resultat-recherche">
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <?php the_excerpt(); ?>
            </article>
        <?php endwhile; ?>

        <?php the_posts_pagination(array('prev_text' => 'Précédent', 'next_text' => 'Suivant')); ?>
    <?php else : ?>
        <p>Aucun résultat. Essayez un autre mot-clé.</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
