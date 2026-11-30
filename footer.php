<?php
/**
 * Site footer: closes .v-site.
 *
 * @package Voyage
 */

?>
<footer class="v-footer">
	<div class="v-footer__inner">
		<span>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . voyage_mod( 'brand' ) ); ?></span>
		<?php if ( voyage_mod( 'location' ) ) : ?>
			<address class="v-footer__location"><?php voyage_icon( 'pin', 13 ); ?><?php echo esc_html( voyage_mod( 'location' ) ); ?></address>
		<?php endif; ?>
		<div class="v-footer__contact"><?php echo voyage_contact_links( 'v-contact v-contact--footer', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></div>
		<a href="#top"><?php esc_html_e( 'back to top ↑', 'nexs-voyage' ); ?></a>
	</div>
</footer>

</div>
<?php wp_footer(); ?>
</body>
</html>
