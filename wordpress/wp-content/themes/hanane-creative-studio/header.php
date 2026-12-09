<?php
/**
 * Header.
 *
 * @package Hanane_Creative_Studio
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'پرش به محتوا', 'hanane-creative' ); ?></a>

<header class="site-header" id="site-header">
	<div class="site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( (string) hanane_setting( 'brand_name', get_bloginfo( 'name' ) ) ); ?>">
			<?php echo hanane_logo(); ?>
			<span class="brand__text">
				<span class="brand__title"><?php echo esc_html( (string) hanane_setting( 'brand_title', '' ) ); ?></span>
			</span>
		</a>

		<nav class="nav" id="site-nav" aria-label="<?php esc_attr_e( 'منوی اصلی', 'hanane-creative' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'nav__list',
						'depth'          => 1,
						'fallback_cb'    => 'hanane_nav_fallback',
					)
				);
			} else {
				hanane_nav_fallback();
			}
			?>
		</nav>

		<div class="header-actions">
			<a class="btn btn--gold btn--sm header-cta" href="<?php echo esc_url( (string) hanane_setting( 'hero_cta2_url', '#order' ) ); ?>">
				<?php echo esc_html( (string) hanane_setting( 'nav_order', 'سفارش پروژه' ) ); ?>
			</a>
			<button class="nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'منو', 'hanane-creative' ); ?>">
				<?php echo hanane_icon( 'menu', 24 ); ?>
			</button>
		</div>
	</div>
</header>
<div class="site-content" id="site-content">
