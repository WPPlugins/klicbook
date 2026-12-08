<?php

namespace KlicBook\Product;

class Taxonomies {

    private const IMAGE_META_KEY = 'klicbook_image_id';

    private const IMAGE_TAXONOMIES = [
        'klicbook_author',
        'klicbook_publisher',
    ];

    public function __construct() {

        add_action( 'init', [ $this, 'register' ] );

        foreach ( self::IMAGE_TAXONOMIES as $taxonomy ) {
            add_action( "{$taxonomy}_add_form_fields", [ $this, 'add_image_field' ] );
            add_action( "{$taxonomy}_edit_form_fields", [ $this, 'edit_image_field' ] );
            add_action( "created_{$taxonomy}", [ $this, 'save_image' ] );
            add_action( "edited_{$taxonomy}", [ $this, 'save_image' ] );
        }

        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_media' ] );
    }

    public function register(): void {

        register_taxonomy( 'klicbook_author', [ 'product' ], [
            'labels' => [
                'name'          => __( 'Authors', 'klicbook' ),
                'singular_name' => __( 'Author', 'klicbook' ),
                'menu_name'     => __( 'Authors', 'klicbook' ),
                'all_items'     => __( 'All Authors', 'klicbook' ),
                'edit_item'     => __( 'Edit Author', 'klicbook' ),
                'view_item'     => __( 'View Author', 'klicbook' ),
                'update_item'   => __( 'Update Author', 'klicbook' ),
                'add_new_item'  => __( 'Add New Author', 'klicbook' ),
                'new_item_name' => __( 'New Author Name', 'klicbook' ),
                'search_items'  => __( 'Search Authors', 'klicbook' ),
            ],
            'public'       => true,
            'show_ui'      => true,
            'show_in_rest' => true,
            'hierarchical' => false,
            'rewrite'      => [
                'slug'       => 'klicbook-author',
                'with_front' => false,
            ],
        ] );

        register_taxonomy( 'klicbook_publisher', [ 'product' ], [
            'labels' => [
                'name'          => __( 'Publishers', 'klicbook' ),
                'singular_name' => __( 'Publisher', 'klicbook' ),
                'menu_name'     => __( 'Publishers', 'klicbook' ),
                'all_items'     => __( 'All Publishers', 'klicbook' ),
                'edit_item'     => __( 'Edit Publisher', 'klicbook' ),
                'view_item'     => __( 'View Publisher', 'klicbook' ),
                'update_item'   => __( 'Update Publisher', 'klicbook' ),
                'add_new_item'  => __( 'Add New Publisher', 'klicbook' ),
                'new_item_name' => __( 'New Publisher Name', 'klicbook' ),
                'search_items'  => __( 'Search Publishers', 'klicbook' ),
            ],
            'public'       => true,
            'show_ui'      => true,
            'show_in_rest' => true,
            'hierarchical' => false,
            'rewrite'      => [
                'slug'       => 'klicbook-publisher',
                'with_front' => false,
            ],
        ] );

        register_taxonomy( 'klicbook_genre', [ 'product' ], [
            'labels' => [
                'name'          => __( 'Genres', 'klicbook' ),
                'singular_name' => __( 'Genre', 'klicbook' ),
                'menu_name'     => __( 'Genres', 'klicbook' ),
                'all_items'     => __( 'All Genres', 'klicbook' ),
                'edit_item'     => __( 'Edit Genre', 'klicbook' ),
                'view_item'     => __( 'View Genre', 'klicbook' ),
                'update_item'   => __( 'Update Genre', 'klicbook' ),
                'add_new_item'  => __( 'Add New Genre', 'klicbook' ),
                'new_item_name' => __( 'New Genre Name', 'klicbook' ),
                'search_items'  => __( 'Search Genres', 'klicbook' ),
            ],
            'public'       => true,
            'show_ui'      => true,
            'show_in_rest' => true,
            'hierarchical' => true,
            'rewrite'      => [
                'slug'       => 'klicbook-genre',
                'with_front' => false,
            ],
        ] );
    }

    public function add_image_field(): void {
        ?>
        <div class="form-field">
            <label for="klicbook_image_id"><?php esc_html_e( 'Image', 'klicbook' ); ?></label>
            <div class="klicbook-image-preview"></div>
            <input
                type="hidden"
                id="klicbook_image_id"
                name="klicbook_image_id"
                value=""
            >
            <button type="button" class="button klicbook-upload-image">
                <?php esc_html_e( 'Select Image', 'klicbook' ); ?>
            </button>
        </div>
        <?php
    }

    public function edit_image_field( $term ): void {

        $image_id = absint( get_term_meta( $term->term_id, self::IMAGE_META_KEY, true ) );

        $image = $image_id ? wp_get_attachment_image( $image_id, 'thumbnail' ) : '';
        ?>
        <tr class="form-field">
            <th scope="row">
                <label for="klicbook_image_id"><?php esc_html_e( 'Image', 'klicbook' ); ?></label>
            </th>
            <td>
                <div class="klicbook-image-preview">
                    <?php echo wp_kses_post( $image ); ?>
                </div>
                <input
                    type="hidden"
                    id="klicbook_image_id"
                    name="klicbook_image_id"
                    value="<?php echo esc_attr( $image_id ); ?>"
                >
                <button type="button" class="button klicbook-upload-image">
                    <?php esc_html_e( 'Select Image', 'klicbook' ); ?>
                </button>
                <button type="button" class="button klicbook-remove-image">
                    <?php esc_html_e( 'Remove Image', 'klicbook' ); ?>
                </button>
            </td>
        </tr>
        <?php
    }

    public function save_image( $term_id ): void {

        // The taxonomy edit form is protected by WP's own nonce; we rely on capability.
        if ( ! isset( $_POST['klicbook_image_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
            return;
        }

        if ( ! current_user_can( 'manage_categories' ) ) {
            return;
        }

        $image_id = absint( wp_unslash( $_POST['klicbook_image_id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing

        if ( $image_id && wp_attachment_is_image( $image_id ) ) {
            update_term_meta( $term_id, self::IMAGE_META_KEY, $image_id );
        } else {
            delete_term_meta( $term_id, self::IMAGE_META_KEY );
        }
    }

    public function enqueue_media(): void {

        $screen = get_current_screen();

        if ( ! $screen || empty( $screen->taxonomy ) || ! in_array( $screen->taxonomy, self::IMAGE_TAXONOMIES, true ) ) {
            return;
        }

        wp_enqueue_media();

        wp_enqueue_script(
            'klicbook-taxonomy-admin',
            defined( 'KLICBOOK_URL' ) ? KLICBOOK_URL . 'templates/assets/taxonomy-admin.js' : '',
            [ 'jquery' ],
            defined( 'KLICBOOK_VERSION' ) ? KLICBOOK_VERSION : '1.0.0',
            true
        );

        wp_localize_script( 'klicbook-taxonomy-admin', 'KlicBookAdmin', [
            'selectTitle'  => __( 'Select Image', 'klicbook' ),
            'useImageText' => __( 'Use this image', 'klicbook' ),
        ] );
    }
}