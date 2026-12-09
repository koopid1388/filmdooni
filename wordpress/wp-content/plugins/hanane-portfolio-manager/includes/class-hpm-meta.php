<?php
/**
 * Admin meta boxes for projects and videos.
 *
 * @package Hanane_Portfolio_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Project and video fields.
 */
class HPM_Meta {

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_boxes' ) );
		add_action( 'save_post_hpm_project', array( $this, 'save_project' ) );
		add_action( 'save_post_hpm_video', array( $this, 'save_video' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
	}

	/**
	 * Register the boxes.
	 */
	public function add_boxes() {
		add_meta_box( 'hpm_project_details', __( 'جزئیات نمونه‌کار', 'hanane-portfolio' ), array( $this, 'project_box' ), 'hpm_project', 'normal', 'high' );
		add_meta_box( 'hpm_project_gallery', __( 'تصاویر گالری', 'hanane-portfolio' ), array( $this, 'gallery_box' ), 'hpm_project', 'normal', 'default' );
		add_meta_box( 'hpm_project_exhibition', __( 'نمایش در استودیوی سه‌بعدی', 'hanane-portfolio' ), array( $this, 'exhibition_box' ), 'hpm_project', 'side', 'default' );
		add_meta_box( 'hpm_video_source', __( 'منبع ویدیو', 'hanane-portfolio' ), array( $this, 'video_box' ), 'hpm_video', 'normal', 'high' );
		add_meta_box( 'hpm_video_settings', __( 'نمایش ویدیو', 'hanane-portfolio' ), array( $this, 'video_settings_box' ), 'hpm_video', 'side', 'default' );
	}

	/**
	 * Media picker on the project and video screens.
	 *
	 * @param string $hook Current admin page.
	 */
	public function assets( $hook ) {
		if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->post_type, array( 'hpm_project', 'hpm_video' ), true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'hpm-admin', HPM_URL . 'assets/admin.js', array( 'jquery' ), HPM_VERSION, true );
		wp_enqueue_style( 'hpm-admin', HPM_URL . 'assets/admin.css', array(), HPM_VERSION );
	}

	/**
	 * Project details.
	 *
	 * @param WP_Post $post Post.
	 */
	public function project_box( $post ) {
		wp_nonce_field( 'hpm_project_save', 'hpm_project_nonce' );
		$summary = get_post_meta( $post->ID, '_hpm_summary', true );
		$client  = get_post_meta( $post->ID, '_hpm_client', true );
		$year    = get_post_meta( $post->ID, '_hpm_year', true );
		$details = get_post_meta( $post->ID, '_hpm_details', true );
		?>
		<p>
			<label for="hpm_summary"><strong><?php esc_html_e( 'خلاصهٔ کوتاه', 'hanane-portfolio' ); ?></strong></label><br>
			<input type="text" id="hpm_summary" name="hpm_summary" class="widefat" value="<?php echo esc_attr( $summary ); ?>" placeholder="<?php esc_attr_e( 'یک جمله دربارهٔ پروژه', 'hanane-portfolio' ); ?>">
		</p>
		<div style="display:flex;gap:16px;flex-wrap:wrap">
			<p style="flex:1 1 200px">
				<label for="hpm_client"><strong><?php esc_html_e( 'کارفرما', 'hanane-portfolio' ); ?></strong></label><br>
				<input type="text" id="hpm_client" name="hpm_client" class="widefat" value="<?php echo esc_attr( $client ); ?>">
			</p>
			<p style="flex:0 1 140px">
				<label for="hpm_year"><strong><?php esc_html_e( 'سال', 'hanane-portfolio' ); ?></strong></label><br>
				<input type="text" id="hpm_year" name="hpm_year" class="widefat" value="<?php echo esc_attr( $year ); ?>">
			</p>
		</div>
		<p>
			<label for="hpm_details"><strong><?php esc_html_e( 'جزئیات پروژه (اختیاری)', 'hanane-portfolio' ); ?></strong></label><br>
			<textarea id="hpm_details" name="hpm_details" class="widefat" rows="4"><?php echo esc_textarea( $details ); ?></textarea>
		</p>
		<?php
	}

	/**
	 * Gallery images.
	 *
	 * @param WP_Post $post Post.
	 */
	public function gallery_box( $post ) {
		$gallery = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post->ID, '_hpm_gallery', true ) ) ) );
		?>
		<input type="hidden" id="hpm_gallery" name="hpm_gallery" value="<?php echo esc_attr( implode( ',', $gallery ) ); ?>">
		<div id="hpm-gallery-preview" class="hpm-gallery-preview">
			<?php foreach ( $gallery as $id ) : ?>
				<span class="hpm-gallery-item" data-id="<?php echo (int) $id; ?>">
					<img src="<?php echo esc_url( (string) hpm_image_url( $id, 'thumbnail' ) ); ?>" alt="">
					<button type="button" class="hpm-gallery-remove" aria-label="<?php esc_attr_e( 'حذف', 'hanane-portfolio' ); ?>">&times;</button>
				</span>
			<?php endforeach; ?>
		</div>
		<p><button type="button" class="button" id="hpm-gallery-add"><?php esc_html_e( 'افزودن تصویر از کتابخانه', 'hanane-portfolio' ); ?></button></p>
		<p class="description"><?php esc_html_e( 'این تصاویر در صفحهٔ پروژه و پنجرهٔ نمونه‌کار نمایش داده می‌شوند.', 'hanane-portfolio' ); ?></p>
		<?php
	}

	/**
	 * Exhibition settings.
	 *
	 * @param WP_Post $post Post.
	 */
	public function exhibition_box( $post ) {
		$wall    = get_post_meta( $post->ID, '_hpm_wall', true );
		$style   = get_post_meta( $post->ID, '_hpm_board_style', true );
		$show    = '1' === (string) get_post_meta( $post->ID, '_hpm_show_3d', true );
		$feature = '1' === (string) get_post_meta( $post->ID, '_hpm_featured', true );
		$order   = get_post_meta( $post->ID, '_hpm_order', true );
		?>
		<p>
			<label for="hpm_wall"><strong><?php esc_html_e( 'دیوار نمایش', 'hanane-portfolio' ); ?></strong></label><br>
			<select id="hpm_wall" name="hpm_wall" class="widefat">
				<option value="left" <?php selected( $wall, 'left' ); ?>><?php esc_html_e( 'دیوار چپ', 'hanane-portfolio' ); ?></option>
				<option value="right" <?php selected( $wall, 'right' ); ?>><?php esc_html_e( 'دیوار راست', 'hanane-portfolio' ); ?></option>
			</select>
		</p>
		<p>
			<label for="hpm_board_style"><strong><?php esc_html_e( 'سبک قاب', 'hanane-portfolio' ); ?></strong></label><br>
			<select id="hpm_board_style" name="hpm_board_style" class="widefat">
				<option value="backlit" <?php selected( $style, 'backlit' ); ?>><?php esc_html_e( 'نور پشتی', 'hanane-portfolio' ); ?></option>
				<option value="framed" <?php selected( $style, 'framed' ); ?>><?php esc_html_e( 'قاب فلزی', 'hanane-portfolio' ); ?></option>
				<option value="floating" <?php selected( $style, 'floating' ); ?>><?php esc_html_e( 'شناور', 'hanane-portfolio' ); ?></option>
			</select>
		</p>
		<p>
			<label for="hpm_order"><strong><?php esc_html_e( 'ترتیب نمایش', 'hanane-portfolio' ); ?></strong></label><br>
			<input type="number" id="hpm_order" name="hpm_order" class="small-text" value="<?php echo esc_attr( $order ? $order : 0 ); ?>" min="0" step="1">
		</p>
		<p>
			<label><input type="checkbox" name="hpm_show_3d" value="1" <?php checked( $show ); ?>> <?php esc_html_e( 'نمایش در استودیوی سه‌بعدی', 'hanane-portfolio' ); ?></label><br>
			<label><input type="checkbox" name="hpm_featured" value="1" <?php checked( $feature ); ?>> <?php esc_html_e( 'پروژهٔ ویژه', 'hanane-portfolio' ); ?></label>
		</p>
		<p class="description"><?php esc_html_e( 'ترتیب کمتر، جلوتر نمایش داده می‌شود. تصویر شاخص، تصویر روی تابلو و کارت نمونه‌کار است.', 'hanane-portfolio' ); ?></p>
		<?php
	}

	/**
	 * Video source.
	 *
	 * @param WP_Post $post Post.
	 */
	public function video_box( $post ) {
		wp_nonce_field( 'hpm_video_save', 'hpm_video_nonce' );
		$source  = get_post_meta( $post->ID, '_hpm_video_source', true );
		$url     = get_post_meta( $post->ID, '_hpm_video_url', true );
		$file    = absint( get_post_meta( $post->ID, '_hpm_video_file', true ) );
		$summary = get_post_meta( $post->ID, '_hpm_summary', true );
		?>
		<p>
			<label for="hpm_video_source"><strong><?php esc_html_e( 'نوع منبع', 'hanane-portfolio' ); ?></strong></label><br>
			<select id="hpm_video_source" name="hpm_video_source" class="widefat">
				<option value="youtube" <?php selected( $source, 'youtube' ); ?>>YouTube</option>
				<option value="vimeo" <?php selected( $source, 'vimeo' ); ?>>Vimeo</option>
				<option value="file" <?php selected( $source, 'file' ); ?>><?php esc_html_e( 'فایل آپلودشده', 'hanane-portfolio' ); ?></option>
			</select>
		</p>
		<p>
			<label for="hpm_video_url"><strong><?php esc_html_e( 'لینک ویدیو (YouTube یا Vimeo)', 'hanane-portfolio' ); ?></strong></label><br>
			<input type="url" id="hpm_video_url" name="hpm_video_url" class="widefat" value="<?php echo esc_attr( $url ); ?>" placeholder="https://www.youtube.com/watch?v=...">
		</p>
		<p><strong><?php esc_html_e( 'یا فایل ویدیو', 'hanane-portfolio' ); ?></strong></p>
		<input type="hidden" id="hpm_video_file" name="hpm_video_file" value="<?php echo esc_attr( $file ? $file : '' ); ?>">
		<p id="hpm-video-file-label"><?php echo $file ? esc_html( basename( (string) wp_get_attachment_url( $file ) ) ) : esc_html__( 'فایلی انتخاب نشده است.', 'hanane-portfolio' ); ?></p>
		<p><button type="button" class="button" id="hpm-video-file-pick"><?php esc_html_e( 'انتخاب فایل ویدیو', 'hanane-portfolio' ); ?></button></p>
		<p>
			<label for="hpm_video_summary"><strong><?php esc_html_e( 'خلاصهٔ کوتاه', 'hanane-portfolio' ); ?></strong></label><br>
			<input type="text" id="hpm_video_summary" name="hpm_summary" class="widefat" value="<?php echo esc_attr( $summary ); ?>">
		</p>
		<p class="description"><?php esc_html_e( 'برای ویدیوهای اینترنتی از لینک استفاده کنید. حجم و پسوند فایل آپلودی تابع تنظیمات رسانهٔ وردپرس است.', 'hanane-portfolio' ); ?></p>
		<?php
	}

	/**
	 * Video side settings.
	 *
	 * @param WP_Post $post Post.
	 */
	public function video_settings_box( $post ) {
		$poster  = absint( get_post_meta( $post->ID, '_hpm_poster', true ) );
		$feature = '1' === (string) get_post_meta( $post->ID, '_hpm_featured', true );
		$order   = get_post_meta( $post->ID, '_hpm_order', true );
		?>
		<p><strong><?php esc_html_e( 'کاور ویدیو', 'hanane-portfolio' ); ?></strong></p>
		<input type="hidden" id="hpm_poster" name="hpm_poster" value="<?php echo esc_attr( $poster ? $poster : '' ); ?>">
		<div id="hpm-poster-preview">
			<?php if ( $poster ) : ?>
				<img src="<?php echo esc_url( (string) hpm_image_url( $poster, 'medium' ) ); ?>" alt="" style="max-width:100%;height:auto;border-radius:6px">
			<?php endif; ?>
		</div>
		<p>
			<button type="button" class="button" id="hpm-poster-pick"><?php esc_html_e( 'انتخاب کاور', 'hanane-portfolio' ); ?></button>
			<button type="button" class="button-link" id="hpm-poster-clear"><?php esc_html_e( 'حذف', 'hanane-portfolio' ); ?></button>
		</p>
		<p>
			<label for="hpm_order"><strong><?php esc_html_e( 'ترتیب نمایش', 'hanane-portfolio' ); ?></strong></label><br>
			<input type="number" id="hpm_order" name="hpm_order" class="small-text" value="<?php echo esc_attr( $order ? $order : 0 ); ?>" min="0" step="1">
		</p>
		<p><label><input type="checkbox" name="hpm_featured" value="1" <?php checked( $feature ); ?>> <?php esc_html_e( 'ویدیوی ویژه', 'hanane-portfolio' ); ?></label></p>
		<?php
	}

	/**
	 * Save project fields.
	 *
	 * @param int $post_id Post id.
	 */
	public function save_project( $post_id ) {
		if ( ! isset( $_POST['hpm_project_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['hpm_project_nonce'] ) ), 'hpm_project_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$text_fields = array(
			'_hpm_summary' => 'hpm_summary',
			'_hpm_client'  => 'hpm_client',
			'_hpm_year'    => 'hpm_year',
			'_hpm_details' => 'hpm_details',
		);
		foreach ( $text_fields as $meta => $field ) {
			$value = isset( $_POST[ $field ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $field ] ) ) : '';
			update_post_meta( $post_id, $meta, $value );
		}

		$wall = ( isset( $_POST['hpm_wall'] ) && 'left' === $_POST['hpm_wall'] ) ? 'left' : 'right';
		update_post_meta( $post_id, '_hpm_wall', $wall );

		$style = isset( $_POST['hpm_board_style'] ) ? sanitize_key( wp_unslash( $_POST['hpm_board_style'] ) ) : 'backlit';
		if ( ! in_array( $style, array( 'backlit', 'framed', 'floating' ), true ) ) {
			$style = 'backlit';
		}
		update_post_meta( $post_id, '_hpm_board_style', $style );

		update_post_meta( $post_id, '_hpm_order', isset( $_POST['hpm_order'] ) ? absint( $_POST['hpm_order'] ) : 0 );
		update_post_meta( $post_id, '_hpm_show_3d', isset( $_POST['hpm_show_3d'] ) ? '1' : '0' );
		update_post_meta( $post_id, '_hpm_featured', isset( $_POST['hpm_featured'] ) ? '1' : '0' );

		$gallery = isset( $_POST['hpm_gallery'] ) ? sanitize_text_field( wp_unslash( $_POST['hpm_gallery'] ) ) : '';
		$ids     = array_filter( array_map( 'absint', explode( ',', $gallery ) ) );
		update_post_meta( $post_id, '_hpm_gallery', implode( ',', $ids ) );
	}

	/**
	 * Save video fields.
	 *
	 * @param int $post_id Post id.
	 */
	public function save_video( $post_id ) {
		if ( ! isset( $_POST['hpm_video_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['hpm_video_nonce'] ) ), 'hpm_video_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$source = isset( $_POST['hpm_video_source'] ) ? sanitize_key( wp_unslash( $_POST['hpm_video_source'] ) ) : 'youtube';
		if ( ! in_array( $source, array( 'youtube', 'vimeo', 'file' ), true ) ) {
			$source = 'youtube';
		}
		update_post_meta( $post_id, '_hpm_video_source', $source );
		update_post_meta( $post_id, '_hpm_video_url', isset( $_POST['hpm_video_url'] ) ? esc_url_raw( wp_unslash( $_POST['hpm_video_url'] ) ) : '' );
		update_post_meta( $post_id, '_hpm_video_file', isset( $_POST['hpm_video_file'] ) ? absint( $_POST['hpm_video_file'] ) : 0 );
		update_post_meta( $post_id, '_hpm_poster', isset( $_POST['hpm_poster'] ) ? absint( $_POST['hpm_poster'] ) : 0 );
		update_post_meta( $post_id, '_hpm_summary', isset( $_POST['hpm_summary'] ) ? sanitize_text_field( wp_unslash( $_POST['hpm_summary'] ) ) : '' );
		update_post_meta( $post_id, '_hpm_order', isset( $_POST['hpm_order'] ) ? absint( $_POST['hpm_order'] ) : 0 );
		update_post_meta( $post_id, '_hpm_featured', isset( $_POST['hpm_featured'] ) ? '1' : '0' );
	}
}
