<!doctype html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="Bonito Eco Tour — Sua agência especializada em ecoturismo em Bonito, Mato Grosso do Sul. Flutuação, cachoeiras, grutas e safari no Pantanal."
    />
    <meta
      name="keywords"
      content="ecoturismo, Bonito MS, flutuação, cachoeiras, grutas, Pantanal, turismo ecológico, passeios em Bonito"
    />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- ========== HEADER ========== -->
    <header class="header" id="header">
      <div class="header__inner">
        <?php bonito_get_logo(); ?>
        <nav class="header__nav" id="nav">
          <a href="#experiencias" class="header__link">Experiências</a>
          <a href="#passeios" class="header__link">Passeios</a>
          <a href="#sobre" class="header__link">Sobre Bonito</a>
          <a href="#faq" class="header__link">FAQ</a>
          <a href="#contato" class="header__link header__link--cta">Fale Conosco</a>
        </nav>
        <button class="header__burger" id="burger" aria-label="Abrir menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </header>
