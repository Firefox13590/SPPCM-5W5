<?php
/* HEADER DU SITE */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
    <a class="lien-evitement" href="#contenu-site">Aller au contenu</a>
    <header class="entete-site">
        <div class="barre-entete">
            <a class="logo-entete" href="<?php echo esc_url(home_url('/')); ?>" rel="home" aria-label="SPPCM — Accueil">
                <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/images/svg/sppcm_logo_nb.svg'); ?>" alt="SPPCM" width="342" height="90">
            </a>

            <?php
            $menu_principal = wp_nav_menu(array(
                'theme_location' => 'menu-1',
                'container'      => false,
                'menu_class'     => 'liste-menu',
                'depth'          => 2,
                'fallback_cb'    => false,
                'echo'           => false,
            ));
            if ($menu_principal) : ?>
                <button class="bouton-menu" type="button" aria-label="Ouvrir le menu" aria-controls="navigation-principale" aria-expanded="false">
                    <svg class="icone-menu" viewBox="0 0 32 33.2" aria-hidden="true" focusable="false">
                        <path d="M28,8H0v-4C0,1.79,1.79,0,4,0h28v4c0,2.21-1.79,4-4,4Z"/>
                        <path d="M28,20H0v-4c0-2.21,1.79-4,4-4h28v4c0,2.21-1.79,4-4,4Z"/>
                        <path d="M28,33.2H0v-4c0-2.21,1.79-4,4-4h28v4c0,2.21-1.79,4-4,4Z"/>
                    </svg>
                </button>
                <nav id="navigation-principale" class="navigation-principale" aria-label="Navigation principale">
                    <?php echo $menu_principal; ?>
                </nav>
            <?php endif; ?>

            <details class="recherche-bureau">
                <summary aria-label="Ouvrir la recherche">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg>
                </summary>
                <form class="recherche-entete" role="search" aria-label="Recherche sur le site" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                    <label class="texte-cache" for="recherche-bureau">Rechercher sur le site</label>
                    <input id="recherche-bureau" type="search" name="s" placeholder="Rechercher…" value="<?php echo esc_attr(get_search_query()); ?>">
                    <button type="submit" aria-label="Lancer la recherche">→</button>
                </form>
            </details>
        </div>

    </header>
    <?php if (is_front_page() || is_page() || is_home()) : ?>
        <div class="hero-site">
            <div class="presentation-entete">
                <?php if (is_front_page()) : ?>
                    <h1 class="sigle-entete">SPPCM</h1>
                    <p>Le Syndicat des<br class="saut-tablette"> professeures et professeurs du Collège Maisonneuve</p>
                <?php else : ?>
                    <h1 class="sigle-entete"><?php echo esc_html(get_the_title(get_queried_object_id())); ?></h1>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
    <div id="contenu-site" tabindex="-1"></div>
