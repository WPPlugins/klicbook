<?php

namespace KlicBook\Product;

class Archives {

    private const MAP = [
        'klicbook-authors'    => 'klicbook_author',
        'klicbook-publishers' => 'klicbook_publisher',
        'klicbook-genres'     => 'klicbook_genre',
    ];

    private const PER_PAGE = 24;

    public function __construct() {
        add_action( 'init', [ $this, 'add_rewrite_rules' ] );
        add_filter( 'query_vars', [ $this, 'add_query_vars' ] );
        add_filter( 'template_include', [ $this, 'template_include' ], 999 );
    }

    /**
     * Register rewrite rules for our three virtual archive pages.
     */
    public function add_rewrite_rules(): void {
        foreach ( array_keys( self::MAP ) as $slug ) {
            add_rewrite_rule(
                '^' . preg_quote( $slug, '/' ) . '/?$',
                'index.php?klicbook_archive=' . $slug,
                'top'
            );

            add_rewrite_rule(
                '^' . preg_quote( $slug, '/' ) . '/page/([0-9]+)/?$',
                'index.php?klicbook_archive=' . $slug . '&paged=$matches[1]',
                'top'
            );
        }
    }

    /**
     * Whitelist our query var.
     */
    public function add_query_vars( array $vars ): array {
        $vars[] = 'klicbook_archive';
        return $vars;
    }

    /**
     * Route our archive pages to the list template.
     */
    public function template_include( string $template ): string {

        $archive = get_query_var( 'klicbook_archive' );

        if ( empty( $archive ) || ! is_string( $archive ) || ! isset( self::MAP[ $archive ] ) ) {
            return $template;
        }

        $located = $this->locate_template();

        if ( '' === $located ) {
            return $template;
        }

        // Prevent 404 — we're rendering a real page with a valid template.
        global $wp_query;
        $wp_query->is_404 = false;
        status_header( 200 );

        return $located;
    }

    /**
     * Public helper — is the current request one of our virtual archive pages?
     * Used by Assets to conditionally enqueue the archive template CSS.
     */
    public static function is_archive_request(): bool {
        $archive = get_query_var( 'klicbook_archive' );
        return ! empty( $archive ) && is_string( $archive ) && isset( self::MAP[ $archive ] );
    }

    /**
     * Theme-override aware template lookup.
     */
    private function locate_template(): string {

        $archive = get_query_var( 'klicbook_archive' );

        // Defensive: even though template_include() validates, sanitize before use.
        $archive = is_string( $archive ) ? sanitize_key( $archive ) : '';

        if ( ! isset( self::MAP[ $archive ] ) ) {
            return '';
        }

        $candidates = [
            "taxonomy-{$archive}.php",
            'archives-list.php',
        ];

        $theme = locate_template( $candidates );
        if ( $theme ) {
            return $theme;
        }

        if ( defined( 'KLICBOOK_PATH' ) ) {
            $plugin = KLICBOOK_PATH . 'templates/archives-list.php';
            if ( file_exists( $plugin ) ) {
                return $plugin;
            }
        }

        return '';
    }

    /**
     * Helpers used by the template.
     */
    public static function current_taxonomy(): string {
        $archive = get_query_var( 'klicbook_archive' );
        if ( ! is_string( $archive ) ) {
            return '';
        }
        return self::MAP[ $archive ] ?? '';
    }

    public static function current_slug(): string {
        $archive = get_query_var( 'klicbook_archive' );
        return is_string( $archive ) ? $archive : '';
    }

    public static function per_page(): int {
        return self::PER_PAGE;
    }

    public static function taxonomy_label( string $taxonomy ): string {
        $obj = get_taxonomy( $taxonomy );
        return $obj ? $obj->labels->name : '';
    }

    public static function taxonomy_description( string $taxonomy ): string {
        $obj = get_taxonomy( $taxonomy );
        return $obj && ! empty( $obj->description ) ? $obj->description : '';
    }
}