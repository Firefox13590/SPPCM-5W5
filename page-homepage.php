<?php

// var_dump($_GET);
// var_dump($_SERVER['QUERY_STRING']);
$queryStrings = $_SERVER['QUERY_STRING'];

$filtres = explode('&', $queryStrings) ?? array('');
$paramsRequete = array(
  'terms' => array(),
  'annee' => 'tous',
  'recherche' => '',

  'nbPosts' => 10,
  'paged' => (get_query_var('paged')) ? get_query_var('paged') : 1,

  'order' => 'DESC',
  'orderby' => 'date',

  'onchange' => 'off',
);

if (!empty($filtres[0])) {
  foreach ($filtres as $key => $value) {
    $filtre = explode('=', $value);
    $filtre[1] = sanitize_text_field($filtre[1]);
    // var_dump($filtre);
    if (isset($paramsRequete[$filtre[0]])) {
      if (is_array($paramsRequete[$filtre[0]]))
        $paramsRequete[$filtre[0]][] = $filtre[1];
      else {
        if ($filtre[0] == 'nbPosts') {
          $valeurInt = (int)$filtre[1];
          $paramsRequete[$filtre[0]] = ($valeurInt > 0) ? $valeurInt : -1;
        } else if ($filtre[0] == 'order') {
          $paramsRequete['order'] = 'ASC';
        } else {
          $paramsRequete[$filtre[0]] = $filtre[1];
        }
      }
    }
  }
}
// var_dump(!empty($filtres[0]));
// var_dump($filtres);
// var_dump($paramsRequete);

$terms = get_terms(array(
  'taxonomy' => 'category',
));
// var_dump($terms);
// foreach ($terms as $key => $value) {
//   var_dump($value->slug);
// }

get_header();
?>

<main id="page-actualites">
  <!-- <h1>Actualités</h1> -->

  <section id="form">
    <form id="form-filtre-tri">
      <div class="filtre">
        <span class="label categorie-filtre">Filtre :</span>

        <span class="label">Catégorie :</span>
        <?php for ($i = 0; $i < count($terms); $i++): ?>
          <label role="button" tabindex="0" for="term-<?= $terms[$i]->slug; ?>" class="bouton">
            <input
              type="checkbox"
              name="terms"
              id="term-<?= $terms[$i]->slug; ?>"
              value="<?= $terms[$i]->slug; ?>"
              <?php if (in_array($terms[$i]->slug, $paramsRequete['terms'])) echo ('checked'); ?>
              hidden>
            <p class="filtre-item"><?= $terms[$i]->name; ?></p>
          </label>
        <?php endfor; ?>

        <div class="filtres-speciaux">
          <div>
            <span class="label">Année :</span>
            <select
              aria-label="Filtre par année"
              name="annee"
              id="annee"
              <?php if ($paramsRequete['onchange'] == 'on') echo ('onchange="this.form.submit()"'); ?>>
              <option value="tous" aria-label="Toutes les années" <?php if ($paramsRequete['annee'] == 'tous') echo ('selected'); ?>>Toutes les années</option>
              <?php
              for ($i = 2017; $i <= (int)date('Y'); $i++):
              ?>
                <option value="<?= $i; ?>" aria-labelledby="<?= $i; ?>" <?php if ($paramsRequete['annee'] == $i) echo ('selected'); ?>><?= $i; ?></option>
              <?php
              endfor;
              ?>
            </select>
          </div>
          <div>
            <span class="label">Recherche :</span>
            <input
              type="search"
              name="recherche"
              id="recherche"
              placeholder="Rechercher..."
              value="<?= esc_attr($paramsRequete['recherche']); ?>">
          </div>
        </div>
      </div>

      <div class="tri">
        <span class="label categorie-filtre">Tri :</span>
        <label role="button" tabindex="0" for="cc-order">
          <input class="actu-input"
            hidden
            type="checkbox"
            name="order"
            id="cc-order"
            <?php if ($paramsRequete['order'] == 'ASC') echo ('checked'); ?>>
          <span>Décroissant</span>
          <span>Croissant</span>
        </label>

        <label role="button" tabindex="0" class="actu-input" for="orderby-date">
          <input
            hidden
            type="radio"
            name="orderby"
            id="orderby-date"
            value="date"
            <?php if ($paramsRequete['orderby'] == 'date') echo ('checked'); ?>>
          <span>Date</span>
        </label>

        <label role="button" tabindex="0" class="actu-input" for="orderby-title">
          <input
            hidden
            type="radio"
            name="orderby"
            id="orderby-title"
            value="title"
            <?php if ($paramsRequete['orderby'] == 'title') echo ('checked'); ?>>
          <span>Titre</span>
        </label>
      </div>

      <div class="autres-parametres">
        <span class="label categorie-filtre">Autres paramètres :</span>

        <label role="button" tabindex="0" for="nbPosts">
          <span class="label">Nombre de résultats :</span>
          <input type="number" name="nbPosts" id="nbPosts" min="-1" value="<?= $paramsRequete['nbPosts']; ?>">
        </label>

        <label
          class="actu-input"
          role="button"
          tabindex="0"
          for="cc-onchange"
          title="Activer pour rafraîchir la page à chaque changement"
          onchange="this.form.submit()">
          <input
            hidden
            type="checkbox"
            name="onchange"
            id="cc-onchange"
            <?php if ($paramsRequete['onchange'] == 'on') echo ('checked'); ?>>
          <span>Recherche automatique</span>
        </label>
      </div>

      <div class="submit">
        <input type="submit" value="Chercher une actualité" class="bouton">
      </div>
    </form>
  </section>

  <section id="actualites">
    <?php
    $argsInfo = array(
      'post_type' => 'post',
      'posts_per_page' => $paramsRequete['nbPosts'],
      'paged' => $paramsRequete['paged'],
      'terms' => $paramsRequete['terms'],
      'order' => $paramsRequete['order'],
      'orderby' => $paramsRequete['orderby'],
    );
    if (!empty($paramsRequete['terms'][0])) {
      $argsInfo['tax_query'] = array(
        array(
          'taxonomy' => 'category',
          'field' => 'slug',
          'terms' => $paramsRequete['terms'],
        ),
      );
    }
    if ($paramsRequete['annee'] != 'tous')
      $argsInfo['year'] = $paramsRequete['annee'];
    if (!empty($paramsRequete['recherche']))
      $argsInfo['s'] = $paramsRequete['recherche'];

    $queryInfo = new WP_Query($argsInfo);

    if ($queryInfo && $queryInfo->have_posts()):
      while ($queryInfo->have_posts()):
        $queryInfo->the_post();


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
        <article class="actu-item">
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
  </section>
  <div class="pagination">
    <?= paginate_links(array(
      'total' => $queryInfo->max_num_pages,
      'mid_size' => 2,
      'prev_text' => __('« Précédent', 'textdomain'),
      'next_text' => __('Suivant »', 'textdomain'),
    ));; ?>
  </div>
</main>

<?php
get_footer();
