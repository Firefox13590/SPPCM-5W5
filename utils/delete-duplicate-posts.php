<?php
function DeleteDuplicates(): void
{
  $nomsUniques = array('');
  $tailleMaxUnique = 10;
  $indexRemplacement = 0;
  var_dump($nomsUniques);
  var_dump($tailleMaxUnique);
  var_dump($indexRemplacement);

  $argsPost = array(
    'post_type' => 'post',
    'posts_per_page' => -1,
  );
  $queryPost = new WP_Query($argsPost);

  if ($queryPost->have_posts()) {
    var_dump($queryPost->post_count);

    while ($queryPost->have_posts()) {
      $queryPost->the_post();
      // var_dump(get_the_title());

      if (!in_array(get_the_title(), $nomsUniques)) {
        if (count($nomsUniques) < $tailleMaxUnique)
          $nomsUniques[] = get_the_title();
        else
          $nomsUniques[$indexRemplacement] = get_the_title();
        $indexRemplacement = ($indexRemplacement < $tailleMaxUnique) ? $indexRemplacement + 1 : 0;
      } else
        wp_trash_post(get_the_ID());
      // wp_delete_post(get_the_ID());
    }
  }
  wp_reset_postdata();
}
