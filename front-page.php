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


<main id="page-accueil">
  <section id="mission">
    <p>
      Le syndicat des professeures et professeurs du Collège de Maisonneuve (SPPCM) a pour objectifs l’étude,
      la défense et la promotion des intérêts et des objectifs professionnels, syndicaux, économiques et sociaux de ses membres.
      Il vise également la promotion de la recherche et de la qualité du travail en éducation.
    </p>
    <p>
      Le SPPCM regroupe plus de 630 membres.
      Fondé le 7 mars 1968, il est affilié à la fédération nationale des enseignantes et enseignants du Québec (FNEEQ),
      elle-même membre (ou filiale) de la Confédération des syndicats nationaux (CSN).
    </p>
  </section>

  <section id="acces-rapide-actu">
    <h2>Actualités</h2>

    <?php
    $queryActu = new WP_Query(array(
      'post_type' => 'post',
      'posts_per_page' => 7,
      'ignore_sticky_posts' => true,
    ));
    if ($queryActu->have_posts()) :
      while ($queryActu->have_posts()):
        $queryActu->the_post();

        $actuImgCouverture = get_the_post_thumbnail();
        $contenu = get_the_content();
        $lien = '';
        $debut = 1;
        $fin = 1;
        $debut = strpos($contenu, 'href=') + 6;
        if ($debut) {
          $fin = strpos(substr($contenu, $debut), '"');
          $lien = substr($contenu, $debut, $fin);
        }

        // var_dump($debut);
        // var_dump($fin);
        // var_dump($lien);
        // var_dump($actuImgCouverture);
    ?>

        <article class="btn-root actu-item">
          <a href="<?= (!empty($lien)) ? $lien : esc_url(the_permalink()); ?>" target="_blank">
            <figure>
              <?php if ($actuImgCouverture): ?>
                <?= $actuImgCouverture; ?>
              <?php endif; ?>
              <figcaption>
                <h2><?= wp_trim_words(esc_html(the_title(display: false)), 12); ?></h2>
                <h3><?= get_the_date(); ?></h3>
              </figcaption>
            </figure>
          </a>
        </article>

    <?php
      endwhile;
    endif;
    wp_reset_postdata();
    ?>

    <!-- <a role="button" href="http://localhost/Refonte_SPPCM/wordpress/homepage/" class="btn-root voir-plus"> -->
    <a role="button" href="<?= esc_url(home_url("/homepage/")); ?>" class="btn-root voir-plus">
      <h2 class="indice-lien-interne">Voir plus</h2>
    </a>

  </section>

  <section id="acces-rapide-info">
    <h2>Infolettres</h2>
    <?php
    $argsInfo = array(
      'post_type' => 'infolettre',
      'posts_per_page' => 5,
      'tax_query' => array(
        array(
          'taxonomy' => 'annee-scolaire',
          'field' => 'term_id',
          'terms' => 218,
          'include_children' => false,
          'operator' => 'NOT IN',
        ),
      ),
      'orderby' => 'meta_value_num',
      'meta_key' => 'info_date',
    );
    $queryInfo = new WP_Query($argsInfo);

    if ($queryInfo && $queryInfo->have_posts()):
      while ($queryInfo->have_posts()):
        $queryInfo->the_post();
        // var_dump($queryInfo->current_post);

        $infoDate = get_field('info_date');
        $infoDateTimestamp = datefmt_parse($formatteurLogique, str_replace('-', '', $infoDate));
        $infoDateFormattee = datefmt_format($formatteurLisible, $infoDateTimestamp);
        // var_dump($infoDate);
        // var_dump(str_replace('-', '', $infoDate));
        // var_dump($infoDateTimestamp);
        // var_dump($infoDateFormattee);
    ?>

        <a role="button" class="btn-root info-item <?php if ($queryInfo->current_post === 0) echo ('latest'); ?>"
          href="<?= esc_url(get_field('info_lien')); ?>" target="_blank">
          <h2 class="indice-lien-interne"><?= $infoDateFormattee; ?></h2>
        </a>

    <?php
      endwhile;
    endif;
    wp_reset_postdata();
    ?>

    <!-- <a role="button" href="http://localhost/Refonte_SPPCM/wordpress/infolettre-accueil/" class="btn-root info-item voir-plus"> -->
    <a role="button" href="<?= esc_url(home_url("/infolettre-accueil/")); ?>" class="btn-root info-item voir-plus">
      <h2 class="indice-lien-interne">Voir plus</h2>
    </a>
  </section>

  <section id="acces-rapide-faq">
    <h2>FAQ</h2>
    <!-- 

      note : < ? = $i; ?> fait des erreurs alors je vais le remplacer par =%$

      <div role="button" class="faq-item js-accordeon">
        <input type="checkbox" name="cc-faq-< ? = $i; ?>" id="cc-faq-=%$" class="none">
        <label class="faq-item-title" for="cc-faq-=%$">
          <h3>Question</h3>
          <span>+</span>
        </label>
        <div class="faq-item-content">
          <p>
            Lorem ipsum dolor sit amet consectetur adipisicing elit.
            Nulla necessitatibus labore nisi,
            esse facere ducimus id saepe impedit ipsam,
            inventore cum ex repellendus autem enim amet laborum?
            Enim, voluptatum fuga?
          </p>
        </div>
      </div> -->

    <?php
    $FAQAccueil = array();

    if (function_exists('get_field')) {

      $publicationsFAQ = get_posts(array(
        'post_type' => 'sppcm_faq',
        'post_status' => 'publish',
        'numberposts' => 5,
        'orderby' => array('menu_order' => 'ASC', 'title' => 'ASC', 'ID' => 'ASC'),
      ));

      foreach ($publicationsFAQ as $publicationFAQ) {
        $questionFAQ = get_field('questionFAQ', $publicationFAQ->ID);
        $reponseFAQ = get_field('reponseFAQ', $publicationFAQ->ID);

        // if ('' !== trim($questionFAQ) && '' !== trim($reponseFAQ)) {
        $FAQAccueil[] = array(
          'question' => $questionFAQ,
          'reponse' => $reponseFAQ,
        );
        // }
      }
    }
    ?>

    <?php if ($FAQAccueil) : ?>
      <?php
      $i = -1;
      ?>
      <?php foreach ($FAQAccueil as $faq) : ?>
        <?php $i++; ?>
        <div class="faq-item js-accordeon">
          <input type="checkbox" name="cc-faq-<?php echo $i; ?>" id="cc-faq-<?php echo $i; ?>" class="none">
          <label role="button" tabindex="0" class="faq-item-title" for="cc-faq-<?php echo $i; ?>">
            <h3><?php echo esc_html($faq['question']) ?></h3>
            <span>+</span>
          </label>
          <div class="faq-item-content">
            <p>
              <?php echo esc_html($faq['reponse']) ?>
            </p>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

  </section>
</main>

<?php
get_sidebar();
get_footer();
?>