<?php
/**
 * Front page.
 *
 * @package Hanane_Creative_Studio
 */

get_header();
?>
<main id="main" class="main">
	<?php
	get_template_part( 'template-parts/hero-studio' );
	get_template_part( 'template-parts/portfolio' );
	get_template_part( 'template-parts/services' );
	get_template_part( 'template-parts/about' );
	get_template_part( 'template-parts/videos' );
	get_template_part( 'template-parts/order-form' );
	?>
</main>
<?php
get_footer();
