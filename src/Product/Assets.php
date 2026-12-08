<?php

namespace KlicBook\Product;

class Assets {

    public function __construct() {
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
    }

    /**
     * Enqueue template styles only on KlicBook pages.
     */
    public function enqueue_assets(): void {

        $version = defined( 'KLICBOOK_VERSION' ) ? KLICBOOK_VERSION : '1.0.0';
        $base    = defined( 'KLICBOOK_URL' ) ? KLICBOOK_URL : '';

        if ( '' === $base ) {
            return;
        }

        // Archive list (virtual term directory pages)
        if ( Archives::is_archive_request() ) {
            wp_enqueue_style(
                'klicbook-archives-list',
                $base . 'templates/assets/archives-list.css',
                [],
                $version
            );
        }

        // Single taxonomy (term page showing its books)
        if ( Templates::is_our_taxonomy() ) {
            wp_enqueue_style(
                'klicbook-taxonomy-single',
                $base . 'templates/assets/taxonomy-single.css',
                [],
                $version
            );
        }
    }
}