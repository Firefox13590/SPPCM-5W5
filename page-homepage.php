<?php

// var_dump($_GET);
// var_dump($_SERVER['QUERY_STRING']);
$queryStrings = $_SERVER['QUERY_STRING'];

$filtres = explode('&', $queryStrings) ?? array('');
$filtresFormates = array(
  'terms' => array(),
  'annee' => 'tous',
);

if (!empty($filtres[0])) {
  foreach ($filtres as $key => $value) {
    $filtre = explode('=', $value);
    if (isset($filtresFormates[$filtre[0]])) {
      if (is_array($filtresFormates[$filtre[0]]))
        $filtresFormates[$filtre[0]][] = $filtre[1];
      else
        $filtresFormates[$filtre[0]] = $filtre[1];
    }
  }
}
// var_dump(!empty($filtres[0]));
// var_dump($filtres);
// var_dump($filtresFormates);

$tris = array('');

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
  <h1>Actualités</h1>

  <section id="form">
    <form id="form-filtre-tri">
      <div class="filtre">
        <fieldset id="fieldset-category">
          <legend>Catégorie</legend>
          <?php for ($i = 0; $i < count($terms); $i++): ?>
            <label for="term-<?= $terms[$i]->slug; ?>" class="bouton">
              <input
                type="checkbox"
                name="terms"
                id="term-<?= $terms[$i]->slug; ?>"
                value="<?= $terms[$i]->slug; ?>"
                <?php if (in_array($terms[$i]->slug, $filtresFormates['terms'])) echo ('checked'); ?>
                hidden>
              <h3 class="filtre-item"><?= $terms[$i]->name; ?></h3>
            </label>
          <?php endfor; ?>
        </fieldset>
        <fieldset id="fieldset-annee">
          <legend>Année</legend>
          <select name="annee" id="annee">
            <option value="tous" <?php if ($filtresFormates['annee'] == 'tous') echo ('selected'); ?>>Toutes les années</option>
            <?php
            for ($i = 2017; $i <= (int)date('Y'); $i++):
            ?>
              <option value="<?= $i; ?>" <?php if ($filtresFormates['annee'] == $i) echo ('selected'); ?>><?= $i; ?></option>
            <?php
            endfor;
            ?>
          </select>
        </fieldset>
      </div>
      <div class="tri"></div>
      <div class="parametres"></div>
      <input type="submit" value="Filtrer et trier" class="bouton">
    </form>
  </section>

  <section id="actualites">
    <?php
    $argsInfo = array(
      'post_type' => 'post',
      'posts_per_page' => 25,
    );
    if (!empty($filtresFormates['terms'][0])) {
      $argsInfo['tax_query'] = array(
        array(
          'taxonomy' => 'category',
          'field' => 'slug',
          'terms' => $filtresFormates['terms'],
        ),
      );
    }
    if ($filtresFormates['annee'] != 'tous')
      $argsInfo['year'] = $filtresFormates['annee'];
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
          <a href="<?= (!empty($lien)) ? $lien : the_permalink(); ?>" target="_blank">
            <figure>
              <?php if ($actuImgCouverture): ?>
                <?= $actuImgCouverture; ?>
              <?php endif; ?>
              <figcaption>
                <h2><?= wp_trim_words(the_title(display: false), 10); ?></h2>
                <h4><?= get_the_date(); ?></h4>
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
</main>

<?php
get_footer();
