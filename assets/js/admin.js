/**
 * Voyage settings pages (inc/admin.php): the share-image picker and the meta description counter.
 */
( function ( $ ) {
	var text = window.voyageAdmin || {};

	$( '[data-voyage-image]' ).each( function () {
		var box = $( this );
		var input = box.find( 'input[type="hidden"]' );
		var preview = box.find( '.voyage-admin__preview' );
		var pick = box.find( '[data-voyage-image-pick]' );
		var clear = box.find( '[data-voyage-image-clear]' );
		var frame;

		pick.on( 'click', function () {
			if ( ! frame ) {
				frame = wp.media( {
					title: text.pick,
					button: { text: text.use },
					library: { type: 'image' },
					multiple: false
				} );
				frame.on( 'select', function () {
					var image = frame.state().get( 'selection' ).first().toJSON();
					var size = ( image.sizes && ( image.sizes.medium || image.sizes.full ) ) || image;
					input.val( image.id );
					preview.prop( 'hidden', false ).find( 'img' ).attr( 'src', size.url );
					clear.prop( 'hidden', false );
				} );
			}
			frame.open();
		} );

		clear.on( 'click', function () {
			input.val( '' );
			preview.prop( 'hidden', true ).find( 'img' ).attr( 'src', '' );
			clear.prop( 'hidden', true );
			pick.trigger( 'focus' );
		} );
	} );

	// Characters in the meta description; outside 120–160 is flagged.
	$( '[data-voyage-counter]' ).each( function () {
		var field = $( this );
		var out = field.next( '.voyage-admin__count' );
		function update() {
			var n = field.val().length;
			out.text( 1 === n ? text.oneChar : ( text.chars || '%d' ).replace( '%d', n ) );
			out.toggleClass( 'is-off', n > 0 && ( n < 120 || n > 160 ) );
		}
		field.on( 'input', update );
		update();
	} );
}( jQuery ) );
