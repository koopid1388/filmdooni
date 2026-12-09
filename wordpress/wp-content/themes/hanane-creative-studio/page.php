<?php
/**
 * Static page.
 *
 * @package Hanane_Creative_Studio
 */

get_header();
?>
<main id="main" class="main">
	<div class="wrap page">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<header class="page__head">
				<h1 class="page__title"><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="page__media"><?php the_post_thumbnail( 'hanane-wide' ); ?></figure>
			<?php endif; ?>
			<div class="page__content"><?php the_content(); ?></div>
			<?php
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
