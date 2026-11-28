<?php
/**
 * Tech-stack ticker under the hero. The list is printed twice so the loop is seamless.
 *
 * @package Voyage
 */

$voyage_stack = voyage_content( 'stack' );
if ( ! $voyage_stack ) {
	return;
}
?>
<div class="v-marquee" aria-hidden="true">
	<ul class="v-marquee__track">
		<?php foreach ( array_merge( $voyage_stack, $voyage_stack ) as $voyage_item ) : ?>
			<li><?php echo esc_html( $voyage_item ); ?></li>
		<?php endforeach; ?>
	</ul>
</div>
