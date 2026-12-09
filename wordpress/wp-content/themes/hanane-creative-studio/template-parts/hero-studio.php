<?php
/**
 * Cinematic studio entrance.
 *
 * @package Hanane_Creative_Studio
 */

$hanane_studio  = hanane_show_studio();
$hanane_fallback = (int) hanane_setting( 'hero_fallback_id', 0 );
$hanane_fallback_url = $hanane_fallback ? (string) hanane_image_url( $hanane_fallback, 'full' ) : '';
?>
<section class="hero<?php echo $hanane_studio ? ' hero--studio' : ' hero--static'; ?>" id="studio"<?php echo $hanane_studio ? ' data-studio' : ''; ?>>
	<div class="hero__stage">
		<?php if ( $hanane_studio ) : ?>
			<canvas class="hero__canvas" id="studio-canvas" aria-hidden="true"></canvas>
		<?php endif; ?>

		<div class="hero__fallback<?php echo $hanane_fallback_url ? ' has-image' : ''; ?>" aria-hidden="true">
			<?php if ( $hanane_fallback_url ) : ?>
				<img src="<?php echo esc_url( $hanane_fallback_url ); ?>" alt="" fetchpriority="high" decoding="async">
			<?php endif; ?>
		</div>

		<div class="hero__veil" aria-hidden="true"></div>

		<div class="hero__content">
			<p class="hero__eyebrow"><?php echo esc_html( (string) hanane_setting( 'hero_eyebrow', '' ) ); ?></p>
			<h1 class="hero__title"><?php echo esc_html( (string) hanane_setting( 'hero_title', '' ) ); ?></h1>
			<p class="hero__subtitle"><?php echo esc_html( (string) hanane_setting( 'hero_subtitle', '' ) ); ?></p>
			<div class="hero__actions">
				<a class="btn btn--primary" href="<?php echo esc_url( (string) hanane_setting( 'hero_cta_url', '#portfolio' ) ); ?>">
					<?php echo esc_html( (string) hanane_setting( 'hero_cta_label', '' ) ); ?>
				</a>
				<a class="btn btn--ghost" href="<?php echo esc_url( (string) hanane_setting( 'hero_cta2_url', '#order' ) ); ?>">
					<?php echo esc_html( (string) hanane_setting( 'hero_cta2_label', '' ) ); ?>
				</a>
			</div>

			<?php if ( $hanane_studio ) : ?>
				<p class="hero__hint">
					<span class="hero__hint-dot" aria-hidden="true"></span>
					<?php echo esc_html( (string) hanane_setting( 'entrance_hint', '' ) ); ?>
				</p>
			<?php endif; ?>
		</div>

		<?php if ( $hanane_studio ) : ?>
			<div class="hero__toolbar" hidden>
				<button type="button" class="btn btn--ghost" data-studio-explore><?php echo esc_html( (string) hanane_setting( 'explore_label', 'کاوش آزاد استودیو' ) ); ?></button>
				<button type="button" class="btn btn--ghost" data-studio-reset><?php echo esc_html( (string) hanane_setting( 'reset_label', 'بازنشانی دید' ) ); ?></button>
				<button type="button" class="btn btn--ghost" data-studio-back><?php echo esc_html( (string) hanane_setting( 'back_entrance_label', 'بازگشت به ورود' ) ); ?></button>
				<a class="btn btn--gold" href="#portfolio"><?php echo esc_html( (string) hanane_setting( 'hero_cta_label', 'مشاهده نمونه‌کارها' ) ); ?></a>
			</div>
			<p class="hero__tip" hidden data-studio-tip><?php echo esc_html( (string) hanane_setting( 'studio_intro', '' ) ); ?></p>
			<ul class="studio-anchors" data-studio-anchors></ul>
		<?php endif; ?>
	</div>
</section>
