<?php

namespace KlicBook\Product;

class Fields {

    private const PREFIX = '_klicbook_';

    private const FIELDS = [
        'isbn' => [
            'type' => 'text',
        ],
        'language' => [
            'type'    => 'select',
            'options' => [
                ''   => 'Not specified',
                'ar' => 'Arabic',
                'fr' => 'French',
                'en' => 'English',
            ],
        ],
        'pages' => [
            'type' => 'number',
        ],
        'edition' => [
            'type' => 'text',
        ],
        'publication_date' => [
            'type' => 'date',
        ],
    ];

    public function __construct() {
        add_filter( 'woocommerce_product_data_tabs', [ $this, 'add_tab' ] );
        add_action( 'woocommerce_product_data_panels', [ $this, 'render_panel' ] );
        add_action( 'woocommerce_admin_process_product_object', [ $this, 'save_fields' ] );
    }

    public function add_tab( array $tabs ): array {
        $tabs['klicbook'] = [
            'label'    => __( 'KlicBook', 'klicbook' ),
            'target'   => 'klicbook_product_data',
            'class'    => [],
            'priority' => 80,
        ];
        return $tabs;
    }

    public function render_panel(): void {

        global $post;

        if ( ! $post || empty( $post->ID ) ) {
            return;
        }

        echo '<div id="klicbook_product_data" class="panel woocommerce_options_panel">';
        echo '<div class="options_group">';

        foreach ( self::FIELDS as $name => $field ) {

            $key   = self::PREFIX . $name;
            $value = get_post_meta( $post->ID, $key, true );
            $label = $this->get_label( $name );

            if ( 'select' === $field['type'] ) {

                $options = [];
                foreach ( $field['options'] as $opt_value => $opt_label ) {
                    $options[ $opt_value ] = $this->get_option_label( $opt_label );
                }

                woocommerce_wp_select( [
                    'id'       => $key,
                    'label'    => $label,
                    'value'    => $value,
                    'options'  => $options,
                    'desc_tip' => true,
                ] );

            } elseif ( 'number' === $field['type'] ) {

                woocommerce_wp_text_input( [
                    'id'                => $key,
                    'label'             => $label,
                    'type'              => 'number',
                    'value'             => $value,
                    'custom_attributes' => [
                        'min'  => '0',
                        'step' => '1',
                    ],
                ] );

            } else {

                woocommerce_wp_text_input( [
                    'id'    => $key,
                    'label' => $label,
                    'type'  => $field['type'],
                    'value' => $value,
                ] );
            }
        }

        echo '</div>';
        echo '</div>';
    }

    public function save_fields( $product ): void {

        if ( ! $product instanceof \WC_Product ) {
            return;
        }

        if ( ! current_user_can( 'edit_post', $product->get_id() ) ) {
            return;
        }

        foreach ( self::FIELDS as $name => $field ) {

            $key = self::PREFIX . $name;

            if ( ! isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
                $product->delete_meta_data( $key );
                continue;
            }

            $raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

            $value = 'number' === $field['type']
                ? absint( $raw )
                : sanitize_text_field( $raw );

            $product->update_meta_data( $key, $value );
        }
    }

    /**
     * Return the translated label for a field.
     */
    private function get_label( string $name ): string {
        switch ( $name ) {
            case 'isbn':
                return __( 'ISBN', 'klicbook' );
            case 'language':
                return __( 'Language', 'klicbook' );
            case 'pages':
                return __( 'Pages', 'klicbook' );
            case 'edition':
                return __( 'Edition', 'klicbook' );
            case 'publication_date':
                return __( 'Publication date', 'klicbook' );
            default:
                return $name;
        }
    }

    /**
     * Return the translated label for a select option.
     */
    private function get_option_label( string $label ): string {
        switch ( $label ) {
            case 'Not specified':
                return __( 'Not specified', 'klicbook' );
            case 'Arabic':
                return __( 'Arabic', 'klicbook' );
            case 'French':
                return __( 'French', 'klicbook' );
            case 'English':
                return __( 'English', 'klicbook' );
            default:
                return $label;
        }
    }
}