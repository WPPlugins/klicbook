<?php

namespace KlicBook\Product;

class Metadata {

    private const LANGUAGES = [
        ''   => 'Not specified',
        'ar' => 'Arabic',
        'fr' => 'French',
        'en' => 'English',
    ];

    public function __construct() {
        add_action( 'init', [ $this, 'register' ] );
    }

    public function register(): void {
        $this->register_field( 'isbn', 'string' );
        $this->register_field( 'language', 'string', [
            'enum' => array_keys( self::LANGUAGES ),
        ] );
        $this->register_field( 'pages', 'integer' );
        $this->register_field( 'edition', 'string' );
        $this->register_field( 'publication_date', 'string' );
    }

    private function register_field( string $name, string $type, array $extra_schema = [] ): void {

        $key = '_klicbook_' . $name;

        register_post_meta( 'product', $key, [
            'type'              => $type,
            'single'            => true,
            'show_in_rest'      => [
                'schema' => array_merge( [ 'type' => $type ], $extra_schema ),
            ],
            'sanitize_callback' => 'integer' === $type ? 'absint' : 'sanitize_text_field',
            'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
                return current_user_can( 'edit_post', $post_id );
            },
        ] );
    }

    public static function languages(): array {
        return self::LANGUAGES;
    }
}