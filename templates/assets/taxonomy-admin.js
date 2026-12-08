/* global jQuery, wp, KlicBookAdmin */
( function ( $ ) {
    'use strict';

    $( function () {

        var mediaFrame;

        $( document ).on( 'click', '.klicbook-upload-image', function ( e ) {

            e.preventDefault();

            var button    = $( this );
            var container = button.closest( 'td, .form-field' );
            var input     = container.find( 'input[name="klicbook_image_id"]' );
            var preview   = container.find( '.klicbook-image-preview' );

            mediaFrame = wp.media( {
                title: KlicBookAdmin.selectTitle,
                button: {
                    text: KlicBookAdmin.useImageText
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            } );

            mediaFrame.on( 'select', function () {

                var attachment = mediaFrame.state().get( 'selection' ).first().toJSON();

                input.val( attachment.id );

                var imageUrl = attachment.sizes && attachment.sizes.thumbnail
                    ? attachment.sizes.thumbnail.url
                    : attachment.url;

                preview.html(
                    $( '<img>' ).attr( 'src', imageUrl ).css( {
                        maxWidth: '150px',
                        height: 'auto',
                        display: 'block',
                        marginBottom: '10px'
                    } )
                );
            } );

            mediaFrame.open();
        } );

        $( document ).on( 'click', '.klicbook-remove-image', function ( e ) {

            e.preventDefault();

            var container = $( this ).closest( 'td, .form-field' );

            container.find( 'input[name="klicbook_image_id"]' ).val( '' );
            container.find( '.klicbook-image-preview' ).empty();
        } );
    } );
} )( jQuery );