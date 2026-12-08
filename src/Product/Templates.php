<?php

namespace KlicBook\Product;

class Templates {

    private const TAXONOMIES = [
        'klicbook_author',
        'klicbook_publisher',
        'klicbook_genre',
    ];

    private const SLUGS = [
        'klicbook-author',
        'klicbook-publisher',
        'klicbook-genre',
    ];

    public function __construct() {
        add_filter( 'template_include', [ $this, 'template_include' ], 999 );
    }

    /**
     * Route our taxonomies to the shared single-taxonomy template.
     */
    public function template_include( string $template ): string {

        if ( '' === self::detect_our_taxonomy() ) {
            return $template;
        }

        $located = $this->locate_template();

        return $located ?: $template;
    }

    /**
     * Public helper — is the current request one of our taxonomy archives?
     * Used by Assets to conditionally enqueue the template CSS.
     */
    public static function is_our_taxonomy(): bool {
        return '' !== self::detect_our_taxonomy();
    }

    /**
     * Robustly detect whether the current request is one of our taxonomy archives.
     */
    private static function detect_our_taxonomy(): string {

        if ( is_tax( self::TAXONOMIES ) ) {
            return 'is_tax';
        }

        $qo = get_queried_object();
        if ( $qo instanceof \WP_Term && in_array( $qo->taxonomy, self::TAXONOMIES, true ) ) {
            return 'queried_object';
        }

        foreach ( self::TAXONOMIES as $tax ) {
            if ( get_query_var( $tax ) ) {
                return 'query_var:' . $tax;
            }
        }

        $path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' );

        foreach ( self::SLUGS as $slug ) {
            if ( strpos( $path, $slug . '/' ) === 0 || $path === $slug ) {
                return 'url_path:' . $slug;
            }
        }

        return '';
    }

    /**
     * Resolve the template using the standard WP override chain.
     */
    private function locate_template(): string {

        $term     = get_queried_object();
        $taxonomy = $term instanceof \WP_Term ? $term->taxonomy : '';
        $slug     = $term instanceof \WP_Term ? $term->slug : '';

        $candidates = [];

        if ( $taxonomy && $slug ) {
            $candidates[] = "taxonomy-{$taxonomy}-{$slug}.php";
        }

        if ( $taxonomy ) {
            $candidates[] = "taxonomy-{$taxonomy}.php";
        }

        $candidates[] = 'taxonomy-single.php';

        $theme = locate_template( $candidates );
        if ( $theme ) {
            return $theme;
        }

        if ( defined( 'KLICBOOK_PATH' ) ) {
            $plugin = KLICBOOK_PATH . 'templates/taxonomy-single.php';
            if ( file_exists( $plugin ) ) {
                return $plugin;
            }
        }

        return '';
    }
}