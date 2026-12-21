<?php
$intervalleAnnee = '';
[$moisCourant, $anneeCourante] = [(int)date('m'), (int)date('Y')];
// var_dump($moisCourant);
// echo ('<br>');
// var_dump($anneeCourante);
// echo ('<br>');

if ($moisCourant > 7) {
  $intervalleAnnee = $anneeCourante . '-' . $anneeCourante + 1;
} else {
  $intervalleAnnee = $anneeCourante - 1 . '-' . $anneeCourante;
}
// var_dump($intervalleAnnee);
// echo ('<br>');

get_header();
?>

<main id="page-comite-executif">
  <p>
    Jetez un coup d'oeil aux représentants du comité exécutif permettant au SPPCM d'accomplir leur mission.
    Cliquez sur les cartes pour dévoiler la descripton complète.
  </p>

  <h2>
    Comité exécutif
    <span><?= $intervalleAnnee; ?></span>
  </h2>

  <section id="membres-comite-executif">
    <?php
    $argsComite = array(
      'post_type' => 'membre-executif',
      'posts_per_page' => -1,
    );
    $queryComite = new WP_Query($argsComite);

    if ($queryComite && $queryComite->have_posts()):
      while ($queryComite->have_posts()):
        $queryComite->the_post();

        $champs = get_fields();
        // var_dump($champs);
        // echo ('<br>');
        [$img, $nom, $role, $poste, $desc] =
          [
            $champs['comite_image'],
            $champs['comite_nom_complet'],
            $champs['comite_role'],
            $champs['comite_poste'],
            $champs['comite_description'],
          ];
        // var_dump($img);
        // echo ('<br>');
        // var_dump($nom);
        // echo ('<br>');
        // var_dump($role);
        // echo ('<br>');
        // var_dump($poste);
        // echo ('<br>');
        // var_dump($desc);
        // echo ('<br>');

        $targetCC = "cc-membre-" . $queryComite->current_post;
    ?>
        <article class="membre" title="Cliquez sur la carte pour dévoiler la descripton complète.">
          <input type="checkbox" name="<?= $targetCC; ?>" id="<?= $targetCC; ?>" class="none">
          <label for="<?= $targetCC; ?>" role="button" tabindex="0" class="button" aria-label="Cliquer pour une descripton complète">
            <div class="membre-front">
              <img src="<?= $img; ?>" alt="Photo de <?= $nom; ?>">
              <div class="membre-front-info">
                <h3><?= $nom; ?></h3>
                <h4><?= $role; ?></h4>
              </div>
            </div>
          </label>
          <div class="membre-desc">
            <label for="<?= $targetCC; ?>" class="button" role="button" tabindex="0" aria-label="Fermer">
              <span class="p">X</span>
            </label>
            <h4><span>Nom:</span><br><?= $nom; ?></h4>
            <h4><span>Role éxécutif:</span><br><?= $role; ?></h4>
            <?php if ($poste): ?>
              <h4><span>Poste au collège:</span><br><?= $poste; ?></h4>
            <?php endif; ?>
            <p><?= $desc; ?></p>
          </div>
          <label for="<?= $targetCC; ?>" class="bg-noir" title aria-hidden="true"></label>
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
