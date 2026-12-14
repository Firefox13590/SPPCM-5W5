<?php

$formatteurLisible = datefmt_create(
    'fr_CA',
    IntlDateFormatter::NONE,
    IntlDateFormatter::NONE,
    'America/Toronto',
    IntlDateFormatter::GREGORIAN,
    'd MMMM yyyy'
);
$formatteurLogique = datefmt_create(
    'fr_CA',
    IntlDateFormatter::NONE,
    IntlDateFormatter::NONE,
    'America/Toronto',
    IntlDateFormatter::GREGORIAN,
    'yyyyMMdd'
);

?>


<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Underscores-child
 */

get_header();
?>

<main id="infolettres">
    <?php
    $annee_scolaire = isset($_GET['annee_scolaire']) ? sanitize_text_field($_GET['annee_scolaire']) : '';
    $recherche = isset($_GET['recherche']) ? sanitize_text_field($_GET['recherche']) : '';
    $args = array(
        'post_type' => 'infolettre',
        'posts_per_page' => 12,
        'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
        'meta_key' => 'info_date',
        'orderby' => 'meta_value',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'annee-scolaire',
                'field' => 'term_id',
                'terms' => 218,
                'include_children' => false,
                'operator' => 'NOT IN',
            ),
        ),
    );

    if (!empty($annee_scolaire)) {
        $args['tax_query'] = array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'annee-scolaire',
                'field' => 'slug',
                'terms' => $annee_scolaire,
            ),
            array(
                'taxonomy' => 'annee-scolaire',
                'field' => 'term_id',
                'terms' => 218,
                'include_children' => false,
                'operator' => 'NOT IN',
            ),
        );
    }

    if (!empty($recherche)) {
        $args['meta_query'] = array(
            'relation' => 'OR',
            array(
                'key' => 'info_date',
                'value' => $recherche,
                'compare' => 'LIKE'
            ),
            array(
                'key' => 'info_resume',
                'value' => $recherche,
                'compare' => 'LIKE'
            )
        );
    }

    $queryInfolettre = new WP_Query($args);
    ?>
    <section id="infolettre-filtre">
        <form id="infolettre-filtre-form" method="get">
            <input
                type="search"
                name="recherche"
                id="recherche-infolettre"
                placeholder="Rechercher..."

                value="<?= esc_attr($recherche); ?>">
            <select name="annee_scolaire" id="annee-scolaire" onchange="this.form.submit()">
                <?php
                $annees = get_terms(array(
                    'taxonomy' => 'annee-scolaire',
                    'hide_empty' => false,
                ));
                $derniere_annee = end($annees)->slug;
                foreach ($annees as $annee) {
                    $selected = ($annee->slug === ($annee_scolaire ?: $derniere_annee)) ? 'selected' : '';
                    echo '<option value="' . esc_attr($annee->slug) . '" ' . $selected . '>' . esc_html($annee->name) . '</option>';
                }
                ?>
            </select>
        </form>
    </section>
    <section id="infolettre-grid">
        <?php
        if ($queryInfolettre && $queryInfolettre->have_posts()):
            while ($queryInfolettre->have_posts()):
                $queryInfolettre->the_post();


                $infoDate = get_field('info_date');
                $infoDateTimestamp = datefmt_parse($formatteurLogique, str_replace('-', '', $infoDate));
                $infoDateFormattee = datefmt_format($formatteurLisible, $infoDateTimestamp);
        ?>

                <a class="info-item <?php if ($queryInfolettre->current_post === 0) echo ('latest'); ?>"
                    href="<?= the_permalink(); ?>">
                    <h2><?= $infoDateFormattee; ?></h2>
                </a>

        <?php
            endwhile;
        endif;
        wp_reset_postdata();
        ?>
    </section>
    <div class="pagination-infolettre">
        <?php
        echo paginate_links(array(
            'total' => $queryInfolettre->max_num_pages,
            'current' => max(1, get_query_var('paged')),
            'format' => '?paged=%#%',
            'prev_text' => __('&laquo; Précédent'),
            'next_text' => __('Suivant &raquo;'),
        ));
        ?>
    </div>
</main>

<?php
get_sidebar();
get_footer();
?>