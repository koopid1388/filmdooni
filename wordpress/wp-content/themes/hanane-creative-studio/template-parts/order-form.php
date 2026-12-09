<?php
/**
 * Project inquiry form and contact panel.
 *
 * @package Hanane_Creative_Studio
 */

$hanane_email  = (string) hanane_setting( 'contact_email', '' );
$hanane_phone  = (string) hanane_setting( 'contact_phone', '' );
$hanane_tg     = (string) hanane_setting( 'contact_telegram', '' );
$hanane_upload = (bool) hanane_setting( 'order_upload', 1 );
$hanane_plugin = function_exists( 'hpm_order_types' );
?>
<section class="section section--order" id="order" aria-labelledby="order-title">
	<div class="wrap order">
		<div class="order__intro">
			<p class="section__kicker"><?php esc_html_e( 'درخواست پروژه', 'hanane-creative' ); ?></p>
			<h2 class="section__title" id="order-title"><?php echo esc_html( (string) hanane_setting( 'order_title', 'پروژه‌ات را برایم بفرست' ) ); ?></h2>
			<p class="section__intro"><?php echo esc_html( (string) hanane_setting( 'order_intro', '' ) ); ?></p>

			<div class="contact-block" id="contact">
				<?php if ( $hanane_email ) : ?>
					<a class="contact-block__row" href="mailto:<?php echo esc_attr( $hanane_email ); ?>">
						<?php echo hanane_icon( 'mail', 18 ); ?><span><?php echo esc_html( $hanane_email ); ?></span>
					</a>
				<?php endif; ?>
				<?php if ( $hanane_phone ) : ?>
					<a class="contact-block__row" href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $hanane_phone ) ); ?>">
						<?php echo hanane_icon( 'phone', 18 ); ?><span><?php echo esc_html( $hanane_phone ); ?></span>
					</a>
				<?php endif; ?>
				<?php if ( $hanane_tg ) : ?>
					<a class="contact-block__row" href="<?php echo esc_url( $hanane_tg ); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo hanane_icon( 'telegram', 18 ); ?><span><?php esc_html_e( 'تلگرام', 'hanane-creative' ); ?></span>
					</a>
				<?php endif; ?>
			</div>
			<?php hanane_social_list( 'order' ); ?>
		</div>

		<div class="order__form">
			<?php echo hanane_order_notice(); ?>
			<?php if ( $hanane_plugin ) : ?>
				<form class="form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
					<input type="hidden" name="action" value="hpm_submit_order">
					<?php wp_nonce_field( 'hpm_submit_order', 'hpm_order_nonce' ); ?>

					<div class="form__row">
						<div class="field">
							<label for="hpm_name"><?php esc_html_e( 'نام و نام خانوادگی', 'hanane-creative' ); ?> <span aria-hidden="true">*</span></label>
							<input type="text" id="hpm_name" name="hpm_name" required minlength="3" autocomplete="name">
						</div>
						<div class="field">
							<label for="hpm_phone"><?php esc_html_e( 'شماره تماس', 'hanane-creative' ); ?> <span aria-hidden="true">*</span></label>
							<input type="tel" id="hpm_phone" name="hpm_phone" required autocomplete="tel">
						</div>
					</div>

					<div class="form__row">
						<div class="field">
							<label for="hpm_email"><?php esc_html_e( 'ایمیل (اختیاری)', 'hanane-creative' ); ?></label>
							<input type="email" id="hpm_email" name="hpm_email" autocomplete="email">
						</div>
						<div class="field">
							<label for="hpm_type"><?php esc_html_e( 'نوع پروژه', 'hanane-creative' ); ?> <span aria-hidden="true">*</span></label>
							<select id="hpm_type" name="hpm_type" required>
								<option value=""><?php esc_html_e( 'انتخاب کنید', 'hanane-creative' ); ?></option>
								<?php foreach ( hanane_order_types() as $hanane_type ) : ?>
									<option value="<?php echo esc_attr( $hanane_type ); ?>"><?php echo esc_html( $hanane_type ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>

					<div class="field">
						<label for="hpm_deadline"><?php esc_html_e( 'زمان تحویل مورد انتظار (اختیاری)', 'hanane-creative' ); ?></label>
						<input type="text" id="hpm_deadline" name="hpm_deadline" placeholder="<?php esc_attr_e( 'مثلاً دو هفته', 'hanane-creative' ); ?>">
					</div>

					<div class="field">
						<label for="hpm_message"><?php esc_html_e( 'توضیح پروژه', 'hanane-creative' ); ?> <span aria-hidden="true">*</span></label>
						<textarea id="hpm_message" name="hpm_message" rows="5" required minlength="10"></textarea>
					</div>

					<?php if ( $hanane_upload ) : ?>
						<div class="field">
							<label for="hpm_file"><?php esc_html_e( 'فایل مرجع (اختیاری)', 'hanane-creative' ); ?></label>
							<input type="file" id="hpm_file" name="hpm_file" accept=".jpg,.jpeg,.png,.webp,.gif,.pdf">
						</div>
					<?php endif; ?>

					<p class="field field--hp" aria-hidden="true">
						<label for="hpm_website">Website</label>
						<input type="text" id="hpm_website" name="hpm_website" tabindex="-1" autocomplete="off">
					</p>

					<p class="form__note"><?php echo esc_html( (string) hanane_setting( 'order_consent_text', '' ) ); ?></p>

					<button type="submit" class="btn btn--gold btn--block"><?php esc_html_e( 'ارسال درخواست', 'hanane-creative' ); ?></button>
				</form>
			<?php else : ?>
				<p class="muted"><?php esc_html_e( 'افزونهٔ «مدیریت نمونه‌کار حنانه» را فعال کنید تا فرم سفارش کار کند.', 'hanane-creative' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
