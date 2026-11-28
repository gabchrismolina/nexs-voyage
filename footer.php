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
		<a href="#top"><?php esc_html_e( 'back to top ↑', 'nexs-voyage' ); ?></a>
	</div>
</footer>

</div>
<?php wp_footer(); ?>
</body>
</html>
