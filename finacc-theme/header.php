<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Firma de consultoría experta en CargoWise Accounting, auditorías internas, finanzas corporativas y gestión F&A para empresas de logística.">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <!-- Top Reading Progress Bar -->
    <div id="progress-bar"></div>

    <!-- Header Navigation -->
    <header class="main-header" id="header">
        <div class="header-container">
            <a href="<?php echo esc_url(home_url('/')); ?>#hero" class="logo">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo-black.png" 
                     alt="<?php bloginfo('name'); ?> Logo" 
                     class="logo-img" 
                     id="logo-img" 
                     data-logo-white="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo-black.png" 
                     data-logo-color="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo-black.png">
            </a>
            <nav class="nav-menu" id="nav-menu">
                <ul>
                    <li><a href="#hero" class="nav-link active">Inicio</a></li>
                    <li><a href="#aliado" class="nav-link">Nosotros</a></li>
                    <li><a href="#reporting-highlight" class="nav-link">CargoWise Services</a></li>
                    <li><a href="#cargowise" class="nav-link">Servicios de Apoyo</a></li>
                    <li><a href="#contact" class="btn btn-pill btn-primary-blue btn-nav-small">Contactar</a></li>
                </ul>
            </nav>
            <button class="mobile-menu-toggle" id="menu-toggle" aria-label="Toggle menu" aria-expanded="false">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
        </div>
    </header>
