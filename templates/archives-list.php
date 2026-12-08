<?php
/**
 * Virtual archive list template — shows all terms of one taxonomy
 * (authors / publishers / genres) as a grid of cards.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use KlicBook\Product\Archives;

$taxonomy = Archives::current_taxonomy();

if ( ! $taxonomy ) {
    get_header();
    echo '<p>' . esc_html__( 'Nothing to display.', 'klicbook' ) . '</p>';
    get_footer();
    return;
}

$per_page = Archives::per_page();
$paged    = max( 1, (int) get_query_var( 'paged' ) );

$terms = get_terms( [
    'taxonomy'   => $taxonomy,
    'hide_empty' => true,
    'orderby'    => 'name',
    'order'      => 'ASC',
    'number'     => $per_page,
    'offset'     => ( $paged - 1 ) * $per_page,
] );

if ( is_wp_error( $terms ) ) {
    $terms = [];
}

$total_terms = wp_count_terms( [
    'taxonomy'   => $taxonomy,
    'hide_empty' => true,
] );

if ( is_wp_error( $total_terms ) ) {
    $total_terms = 0;
}

$total_terms = (int) $total_terms;
$total_pages = $per_page > 0 ? (int) ceil( $total_terms / $per_page ) : 0;

$page_title = Archives::taxonomy_label( $taxonomy );

/**
 * Return the first letter of a term name, multibyte-safe.
 */
$klicbook_first_letter = static function ( string $name ): string {
    if ( function_exists( 'mb_substr' ) ) {
        return mb_substr( $name, 0, 1 );
    }
    return substr( $name, 0, 1 );
};

get_header();
?>

<div class="klicbook-archives">

    <h1 class="klicbook-archives__title">
        <?php echo esc_html( $page_title ); ?>
    </h1>

    <?php if ( ! empty( $terms ) ) : ?>

        <div class="klicbook-archives__grid">
            <?php foreach ( $terms as $term ) : ?>

                <?php
                $image_id = absint( get_term_meta( $term->term_id, 'klicbook_image_id', true ) );
                $link     = get_term_link( $term );

                if ( is_wp_error( $link ) ) {
                    continue;
                }
                ?>

                <a class="klicbook-archives__card" href="<?php echo esc_url( $link ); ?>">

                    <?php if ( $image_id ) : ?>
                        <div class="klicbook-archives__image">
                            <?php
                            echo wp_kses_post(
                                wp_get_attachment_image( $image_id, 'medium', false, [
                                    'alt' => $term->name,
                                ] )
                            );
                            ?>
                        </div>
                    <?php else : ?>
                        <div class="klicbook-archives__image klicbook-archives__image--placeholder">
                            <?php echo esc_html( $klicbook_first_letter( $term->name ) ); ?>
                        </div>
                    <?php endif; ?>

                    <h2 class="klicbook-archives__name">
                        <?php echo esc_html( $term->name ); ?>
                    </h2>

                    <p class="klicbook-archives__count">
                        <?php
                        printf(
                            /* translators: %d: product count */
                            esc_html( _n( '%d book', '%d books', $term->count, 'klicbook' ) ),
                            (int) $term->count
                        );
                        ?>
                    </p>

                </a>

            <?php endforeach; ?>
        </div>

        <?php if ( $total_pages > 1 ) : ?>

            <div class="klicbook-archives__pagination">
                <?php
                $base = trailingslashit( home_url( '/' . Archives::current_slug() . '/' ) );

                echo wp_kses_post(
                    paginate_links( [
                        'base'      => $base . '%_%',
                        'format'    => 'page/%#%/',
                        'current'   => $paged,
                        'total'     => $total_pages,
                        'mid_size'  => 2,
                        'prev_text' => '«',
                        'next_text' => '»',
                        'type'      => 'list',
                    ] )
                );
                ?>
            </div>

        <?php endif; ?>

    <?php else : ?>

        <p class="klicbook-archives__empty">
            <?php esc_html_e( 'No items found.', 'klicbook' ); ?>
        </p>

    <?php endif; ?>

</div>

<?php
get_footer();