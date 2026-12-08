<?php
/**
 * Shared single-taxonomy template for KlicBook taxonomies
 * (authors, publishers, genres).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$term = get_queried_object();

$term_image_id = ( $term instanceof WP_Term )
    ? absint( get_term_meta( $term->term_id, 'klicbook_image_id', true ) )
    : 0;

$term_image = $term_image_id
    ? wp_get_attachment_image( $term_image_id, 'medium', false, [
        'class' => 'klicbook-term-image',
        'alt'   => $term->name,
    ] )
    : '';

$term_name        = ( $term instanceof WP_Term ) ? $term->name : '';
$term_description = ( $term instanceof WP_Term ) ? $term->description : '';
$term_count       = ( $term instanceof WP_Term ) ? (int) $term->count : 0;
?>

<div class="klicbook-taxonomy-archive">

    <?php if ( $term_image || $term_name || $term_description ) : ?>
        <header class="klicbook-taxonomy-header">
            <?php if ( $term_image ) : ?>
                <div class="klicbook-taxonomy-header__image">
                    <?php echo wp_kses_post( $term_image ); ?>
                </div>
            <?php endif; ?>

            <div class="klicbook-taxonomy-header__content">
                <?php if ( $term_name ) : ?>
                    <h1 class="klicbook-taxonomy-header__title">
                        <?php echo esc_html( $term_name ); ?>
                    </h1>
                <?php endif; ?>

                <?php if ( $term_count > 0 ) : ?>
                    <p class="klicbook-taxonomy-header__meta">
                        <?php
                        printf(
                            /* translators: %d: number of books */
                            esc_html( _n( '%d book', '%d books', $term_count, 'klicbook' ) ),
                            (int) $term_count
                        );
                        ?>
                    </p>
                <?php endif; ?>

                <?php if ( $term_description ) : ?>
                    <div class="klicbook-taxonomy-header__description">
                        <?php echo wp_kses_post( wpautop( $term_description ) ); ?>
                    </div>
                <?php endif; ?>
            </div>
        </header>
    <?php endif; ?>

    <?php if ( have_posts() ) : ?>

        <div class="klicbook-product-grid">
            <?php while ( have_posts() ) : the_post(); ?>

                <?php
                $product = function_exists( 'wc_get_product' ) ? wc_get_product( get_the_ID() ) : null;

                if ( ! $product ) {
                    continue;
                }

                $permalink  = get_permalink( $product->get_id() );
                $image_html = $product->get_image( 'woocommerce_thumbnail', [
                    'class' => 'klicbook-card__image',
                    'alt'   => esc_attr( $product->get_name() ),
                ] );

                $price_html = $product->get_price_html();

                $badge_html = '';
                if ( $product->is_on_sale() ) {
                    $regular = (float) $product->get_regular_price();
                    $sale    = (float) $product->get_sale_price();

                    if ( $regular > 0 && $sale > 0 && $sale < $regular ) {
                        $percent = (int) round( ( ( $regular - $sale ) / $regular ) * 100 );

                        if ( $percent > 0 ) {
                            $badge_html = sprintf(
                                '<span class="klicbook-card__badge">-%d%%</span>',
                                $percent
                            );
                        }
                    } else {
                        $badge_html = '<span class="klicbook-card__badge">' .
                            esc_html__( 'Sale', 'klicbook' ) .
                            '</span>';
                    }
                }
                ?>

                <a class="klicbook-card" href="<?php echo esc_url( $permalink ); ?>">

                    <div class="klicbook-card__media">
                        <?php
                        echo wp_kses_post( $image_html );
                        echo wp_kses_post( $badge_html );
                        ?>
                    </div>

                    <div class="klicbook-card__body">
                        <h2 class="klicbook-card__title">
                            <?php echo esc_html( $product->get_name() ); ?>
                        </h2>

                        <div class="klicbook-card__price">
                            <?php echo wp_kses_post( $price_html ); ?>
                        </div>
                    </div>

                </a>

            <?php endwhile; ?>
        </div>

        <div class="klicbook-taxonomy-pagination">
            <?php
            the_posts_pagination( [
                'mid_size'  => 2,
                'prev_text' => esc_html__( '«', 'klicbook' ),
                'next_text' => esc_html__( '»', 'klicbook' ),
            ] );
            ?>
        </div>

    <?php else : ?>

        <p class="klicbook-taxonomy-empty">
            <?php esc_html_e( 'No products found.', 'klicbook' ); ?>
        </p>

    <?php endif; ?>

</div>

<?php
get_footer();