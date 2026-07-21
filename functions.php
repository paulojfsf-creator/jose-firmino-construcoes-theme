<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function jf_theme_setup() {

    add_theme_support( 'title-tag' );

    add_theme_support( 'post-thumbnails' );

    add_theme_support( 'custom-logo' );

    add_theme_support(
        'html5',
        array(
            'search-form',
            'gallery',
            'caption',
            'style',
            'script'
        )
    );

    register_nav_menus(

        array(

            'primary' => __('Menu Principal','jose-firmino'),

            'footer'  => __('Menu Rodapé','jose-firmino')

        )

    );

}

add_action('after_setup_theme','jf_theme_setup');


function jf_scripts(){

    wp_enqueue_style(

        'jf-style',

        get_stylesheet_uri(),

        array(),

        wp_get_theme()->get('Version')

    );

}

add_action('wp_enqueue_scripts','jf_scripts');