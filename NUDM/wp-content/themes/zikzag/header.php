<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="main">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package    WordPress
 * @subpackage Zikzag
 * @since      1.0
 * @version    1.0
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta http-equiv="Content-Type" content="<?php bloginfo('html_type'); ?>; charset=<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <?php wp_head(); ?>
	<!--<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Raleway:ital@0;1&display=swap" rel="stylesheet">
	<style>
		body, h1,h2,h3,h4,h5,h6,p,span {
		font-family: 'Lato', sans-serif !important;
		}
	</style>-->
	
	<style>
        /* Style for the sticky button */
        .sticky-button {
            position: fixed;
            top: 34%;
            right: 0;
            transform: translateY(-40%);
            background-color: #1E90D7;
            color: white;
            width: 45px;
            height: 150px;
            border: none;
            border-radius: 10px 0 0 10px;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 9999!important;
        }

        .sticky-button:hover {
            background-color: #1E90D7;
            color: white;
        }

        .sticky-button i {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .sticky-button span {
            writing-mode: vertical-rl;
            text-orientation: mixed;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
    </style>
     <a href="https://nudm.mohua.gov.in/archive" class="sticky-button" target="_blank">
        <i class="fas fa-globe"></i>
        <span>Old Website</span>
    </a>
</head>

<body <?php body_class(); ?>>
    <?php
    wp_body_open();

    /**
    * Get Preloader
    *
    * @since 1.0.0
    */
    do_action('zikzag_preloader');

    /**
    * Elementor Pro Header Render
    *
    * @since 1.0.0
    */
    do_action('zikzag_elementor_pro_header');

    /**
    * Check WGL header active option
    *
    * @since 1.0.0
    */
    if (apply_filters('zikzag_header_enable', true)) {
        get_template_part('templates/header/section', 'header');
    }

    /**
    * Check WGL page title active option
    *
    * @since 1.0.0
    */
    $page_title = apply_filters('zikzag_page_title_enable', true);
    if (isset($page_title['page_title_switch']) && $page_title['page_title_switch'] !== 'off') {
        get_template_part('templates/header/section', 'page_title');
    }
    ?>
    <main id="main" class="site-main">