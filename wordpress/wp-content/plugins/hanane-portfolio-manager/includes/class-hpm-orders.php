<?php
/**
 * Project inquiry form: storage, notification, admin screens, export.
 *
 * @package Hanane_Portfolio_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Order requests.
 */
class HPM_Orders {

	const POST_TYPE = 'hpm_order';

	/**
	 * Statuses.
	 *
	 * @return array
	 */
	public static function statuses() {
		return array(
			'new'         => __( 'جدید', 'hanane-portfolio' ),
			'contacted'   => __( 'تماس گرفته شد', 'hanane-portfolio' ),
			'in_progress' => __( 'در حال انجام', 'hanane-portfolio' ),
			'done'        => __( 'انجام شد', 'hanane-portfolio' ),
			'archived'    => __( 'بایگانی', 'hanane-portfolio' ),
		);
	}

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'admin_post_nopriv_hpm_submit_order', array( $this, 'handle' ) );
		add_action( 'admin_post_hpm_submit_order', array( $this, 'handle' ) );
		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( $this, 'columns' ) );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( $this, 'column' ), 10, 2 );
		add_action( 'add_meta_boxes', array( $this, 'meta_box' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( $this, 'save_admin' ) );
		add_action( 'admin_post_hpm_export_orders', array( $this, 'export' ) );
		add_action( 'admin_notices', array( $this, 'notice' ) );
	}

	/**
	 * Handle a public submission.
	 */
	public function handle() {
		$referer = wp_get_referer();
		$back    = remove_query_arg( array( 'hpm_order', 'hpm_reason' ), $referer ? $referer : home_url( '/' ) );

		$fail = function ( $reason ) use ( $back ) {
			wp_safe_redirect( add_query_arg( array( 'hpm_order' => 'error', 'hpm_reason' => $reason ), $back ) . '#order' );
			exit;
		};

		if ( ! isset( $_POST['hpm_order_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['hpm_order_nonce'] ) ), 'hpm_submit_order' ) ) {
			$fail( 'nonce' );
		}

		$honeypot = isset( $_POST['hpm_website'] ) ? trim( (string) wp_unslash( $_POST['hpm_website'] ) ) : '';
		if ( '' !== $honeypot ) {
			$fail( 'spam' );
		}

		$name    = isset( $_POST['hpm_name'] ) ? sanitize_text_field( wp_unslash( $_POST['hpm_name'] ) ) : '';
		$phone   = isset( $_POST['hpm_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['hpm_phone'] ) ) : '';
		$email   = isset( $_POST['hpm_email'] ) ? sanitize_email( wp_unslash( $_POST['hpm_email'] ) ) : '';
		$type    = isset( $_POST['hpm_type'] ) ? sanitize_text_field( wp_unslash( $_POST['hpm_type'] ) ) : '';
		$message = isset( $_POST['hpm_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['hpm_message'] ) ) : '';
		$date    = isset( $_POST['hpm_deadline'] ) ? sanitize_text_field( wp_unslash( $_POST['hpm_deadline'] ) ) : '';

		if ( mb_strlen( $name ) < 3 ) {
			$fail( 'name' );
		}
		if ( strlen( preg_replace( '/\D/', '', $phone ) ) < 8 ) {
			$fail( 'phone' );
		}
		if ( '' !== $email && ! is_email( $email ) ) {
			$fail( 'email' );
		}
		if ( ! in_array( $type, hpm_order_types(), true ) ) {
			$fail( 'type' );
		}
		if ( mb_strlen( $message ) < 10 ) {
			$fail( 'message' );
		}

		$file_url  = '';
		$file_name = '';
		if ( isset( $_FILES['hpm_file'] ) && ! empty( $_FILES['hpm_file']['name'] ) ) {
			if ( ! hpm_get_setting( 'order_upload', 1 ) ) {
				$fail( 'upload_disabled' );
			}
			$upload = $this->upload( $_FILES['hpm_file'] );
			if ( is_wp_error( $upload ) ) {
				$fail( $upload->get_error_code() );
			}
			$file_url  = $upload['url'];
			$file_name = $upload['name'];
		}

		$order_id = wp_insert_post(
			array(
				'post_type'    => self::POST_TYPE,
				'post_status'  => 'publish',
				'post_title'   => $name . ' — ' . wp_date( 'Y/m/d H:i' ),
				'post_content' => $message,
			),
			true
		);

		if ( is_wp_error( $order_id ) ) {
			$fail( 'save' );
		}

		update_post_meta( $order_id, '_hpm_order_name', $name );
		update_post_meta( $order_id, '_hpm_order_phone', $phone );
		update_post_meta( $order_id, '_hpm_order_email', $email );
		update_post_meta( $order_id, '_hpm_order_type', $type );
		update_post_meta( $order_id, '_hpm_order_deadline', $date );
		update_post_meta( $order_id, '_hpm_order_file', $file_url );
		update_post_meta( $order_id, '_hpm_order_file_name', $file_name );
		update_post_meta( $order_id, '_hpm_order_status', 'new' );
		update_post_meta( $order_id, '_hpm_order_notes', '' );

		$this->notify( $order_id );

		wp_safe_redirect( add_query_arg( 'hpm_order', 'success', $back ) . '#order' );
		exit;
	}

	/**
	 * Validate and store the optional reference file.
	 *
	 * @param array $file Uploaded file.
	 * @return array|WP_Error
	 */
	private function upload( $file ) {
		if ( ! function_exists( 'wp_handle_upload' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		$max_mb = max( 1, (int) hpm_get_setting( 'order_upload_max', 8 ) );
		if ( ! empty( $file['size'] ) && (int) $file['size'] > $max_mb * MB_IN_BYTES ) {
			return new WP_Error( 'too_big', __( 'حجم فایل بیش از حد مجاز است.', 'hanane-portfolio' ) );
		}

		$allowed = array(
			'jpg|jpeg|jpe' => 'image/jpeg',
			'png'          => 'image/png',
			'webp'         => 'image/webp',
			'gif'          => 'image/gif',
			'pdf'          => 'application/pdf',
		);

		$overrides = array(
			'test_form' => false,
			'mimes'     => $allowed,
		);

		$checked = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'] );
		if ( empty( $checked['type'] ) || ! in_array( $checked['type'], $allowed, true ) ) {
			return new WP_Error( 'bad_type', __( 'فرمت فایل مجاز نیست.', 'hanane-portfolio' ) );
		}

		$moved = wp_handle_upload( $file, $overrides );
		if ( isset( $moved['error'] ) ) {
			return new WP_Error( 'upload', $moved['error'] );
		}

		return array(
			'url'  => $moved['url'],
			'name' => basename( $moved['file'] ),
		);
	}

	/**
	 * Email the administrator.
	 *
	 * @param int $order_id Order.
	 */
	private function notify( $order_id ) {
		if ( ! hpm_get_setting( 'order_notify', 1 ) ) {
			return;
		}

		$to_email = hpm_get_setting( 'order_notify_email', '' );
		$to_email = $to_email ? $to_email : get_option( 'admin_email' );
		$visitor  = (string) get_post_meta( $order_id, '_hpm_order_email', true );

		$lines = array(
			sprintf( __( 'درخواست جدید پروژه (#%d)', 'hanane-portfolio' ), $order_id ),
			'',
			sprintf( __( 'نام: %s', 'hanane-portfolio' ), get_post_meta( $order_id, '_hpm_order_name', true ) ),
			sprintf( __( 'تلفن: %s', 'hanane-portfolio' ), get_post_meta( $order_id, '_hpm_order_phone', true ) ),
			sprintf( __( 'ایمیل: %s', 'hanane-portfolio' ), $visitor ? $visitor : '—' ),
			sprintf( __( 'نوع پروژه: %s', 'hanane-portfolio' ), get_post_meta( $order_id, '_hpm_order_type', true ) ),
			sprintf( __( 'زمان تحویل: %s', 'hanane-portfolio' ), get_post_meta( $order_id, '_hpm_order_deadline', true ) ),
			'',
			(string) get_post_field( 'post_content', $order_id ),
			'',
			admin_url( 'post.php?post=' . $order_id . '&action=edit' ),
		);

		$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
		if ( $visitor && is_email( $visitor ) ) {
			$headers[] = 'Reply-To: ' . $visitor;
		}

		wp_mail(
			$to_email,
			sprintf( __( '[%s] درخواست پروژهٔ جدید', 'hanane-portfolio' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ),
			implode( "\n", $lines ),
			$headers
		);
	}


	/**
	 * Admin list columns.
	 *
	 * @param array $columns Columns.
	 * @return array
	 */
	public function columns( $columns ) {
		$cb = isset( $columns['cb'] ) ? $columns['cb'] : '';
		return array(
			'cb'         => $cb,
			'title'      => __( 'درخواست', 'hanane-portfolio' ),
			'hpm_name'   => __( 'نام', 'hanane-portfolio' ),
			'hpm_phone'  => __( 'تلفن', 'hanane-portfolio' ),
			'hpm_type'   => __( 'نوع پروژه', 'hanane-portfolio' ),
			'hpm_status' => __( 'وضعیت', 'hanane-portfolio' ),
		);
	}

	/**
	 * Column output.
	 *
	 * @param string $column  Column.
	 * @param int    $post_id Order id.
	 */
	public function column( $column, $post_id ) {
		$map = array(
			'hpm_name'  => '_hpm_order_name',
			'hpm_phone' => '_hpm_order_phone',
			'hpm_type'  => '_hpm_order_type',
		);
		if ( isset( $map[ $column ] ) ) {
			echo esc_html( (string) get_post_meta( $post_id, $map[ $column ], true ) );
			return;
		}
		if ( 'hpm_status' === $column ) {
			$status = (string) get_post_meta( $post_id, '_hpm_order_status', true );
			$labels = self::statuses();
			$key    = isset( $labels[ $status ] ) ? $status : 'new';
			echo '<span class="hpm-badge">' . esc_html( $labels[ $key ] ) . '</span>';
		}
	}

	/**
	 * Register the detail box.
	 */
	public function meta_box() {
		add_meta_box( 'hpm_order_details', __( 'جزئیات درخواست', 'hanane-portfolio' ), array( $this, 'render_box' ), self::POST_TYPE, 'normal', 'high' );
	}

	/**
	 * Order details.
	 *
	 * @param WP_Post $post Order.
	 */
	public function render_box( $post ) {
		wp_nonce_field( 'hpm_order_admin', 'hpm_order_admin_nonce' );

		$fields = array(
			__( 'نام', 'hanane-portfolio' )        => '_hpm_order_name',
			__( 'تلفن', 'hanane-portfolio' )       => '_hpm_order_phone',
			__( 'ایمیل', 'hanane-portfolio' )      => '_hpm_order_email',
			__( 'نوع پروژه', 'hanane-portfolio' )  => '_hpm_order_type',
			__( 'زمان تحویل', 'hanane-portfolio' ) => '_hpm_order_deadline',
		);

		echo '<table class="widefat striped" style="margin-bottom:12px"><tbody>';
		foreach ( $fields as $label => $meta ) {
			$value = (string) get_post_meta( $post->ID, $meta, true );
			echo '<tr><th style="width:150px">' . esc_html( $label ) . '</th><td>' . esc_html( $value ? $value : '—' ) . '</td></tr>';
		}
		$file = (string) get_post_meta( $post->ID, '_hpm_order_file', true );
		if ( $file ) {
			echo '<tr><th>' . esc_html__( 'فایل مرجع', 'hanane-portfolio' ) . '</th><td><a href="' . esc_url( $file ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'دریافت فایل', 'hanane-portfolio' ) . '</a></td></tr>';
		}
		echo '</tbody></table>';

		$status = (string) get_post_meta( $post->ID, '_hpm_order_status', true );
		$status  = array_key_exists( $status, self::statuses() ) ? $status : 'new';

		echo '<p><label for="hpm_order_status"><strong>' . esc_html__( 'وضعیت', 'hanane-portfolio' ) . '</strong></label><br>';
		echo '<select id="hpm_order_status" name="hpm_order_status">';
		foreach ( self::statuses() as $key => $label ) {
			echo '<option value="' . esc_attr( $key ) . '" ' . selected( $status, $key, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select></p>';

		echo '<p><label for="hpm_order_notes"><strong>' . esc_html__( 'یادداشت داخلی', 'hanane-portfolio' ) . '</strong></label><br>';
		echo '<textarea id="hpm_order_notes" name="hpm_order_notes" rows="4" class="large-text">' . esc_textarea( (string) get_post_meta( $post->ID, '_hpm_order_notes', true ) ) . '</textarea></p>';
		echo '<p class="description">' . esc_html__( 'این یادداشت برای مراجع دیده نمی‌شود.', 'hanane-portfolio' ) . '</p>';
	}

	/**
	 * Save status and notes.
	 *
	 * @param int $post_id Order.
	 */
	public function save_admin( $post_id ) {
		if ( ! isset( $_POST['hpm_order_admin_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['hpm_order_admin_nonce'] ) ), 'hpm_order_admin' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		if ( isset( $_POST['hpm_order_status'] ) ) {
			$status = sanitize_key( wp_unslash( $_POST['hpm_order_status'] ) );
			if ( array_key_exists( $status, self::statuses() ) ) {
				update_post_meta( $post_id, '_hpm_order_status', $status );
			}
		}
		if ( isset( $_POST['hpm_order_notes'] ) ) {
			update_post_meta( $post_id, '_hpm_order_notes', sanitize_textarea_field( wp_unslash( $_POST['hpm_order_notes'] ) ) );
		}
	}

	/**
	 * CSV export of all requests.
	 */
	public function export() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'دسترسی مجاز نیست.', 'hanane-portfolio' ) );
		}
		check_admin_referer( 'hpm_export_orders' );

		$orders = get_posts(
			array(
				'post_type'      => self::POST_TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
			)
		);

		nocache_headers();
		header( 'Content-Type: text/csv; charset=UTF-8' );
		header( 'Content-Disposition: attachment; filename=hanane-orders-' . wp_date( 'Y-m-d' ) . '.csv' );

		echo "\xEF\xBB\xBF";
		$row = array(
			__( 'شناسه', 'hanane-portfolio' ),
			__( 'تاریخ', 'hanane-portfolio' ),
			__( 'نام', 'hanane-portfolio' ),
			__( 'تلفن', 'hanane-portfolio' ),
			__( 'ایمیل', 'hanane-portfolio' ),
			__( 'نوع پروژه', 'hanane-portfolio' ),
			__( 'زمان تحویل', 'hanane-portfolio' ),
			__( 'وضعیت', 'hanane-portfolio' ),
			__( 'یادداشت', 'hanane-portfolio' ),
			__( 'پیام', 'hanane-portfolio' ),
			__( 'فایل', 'hanane-portfolio' ),
		);
		echo $this->csv_line( $row );

		$labels = self::statuses();
		foreach ( $orders as $order ) {
			$status = (string) get_post_meta( $order->ID, '_hpm_order_status', true );
			echo $this->csv_line(
				array(
					$order->ID,
					$order->post_date,
					get_post_meta( $order->ID, '_hpm_order_name', true ),
					get_post_meta( $order->ID, '_hpm_order_phone', true ),
					get_post_meta( $order->ID, '_hpm_order_email', true ),
					get_post_meta( $order->ID, '_hpm_order_type', true ),
					get_post_meta( $order->ID, '_hpm_order_deadline', true ),
					isset( $labels[ $status ] ) ? $labels[ $status ] : $status,
					get_post_meta( $order->ID, '_hpm_order_notes', true ),
					$order->post_content,
					get_post_meta( $order->ID, '_hpm_order_file', true ),
				)
			);
		}
		exit;
	}

	/**
	 * One CSV line.
	 *
	 * @param array $values Values.
	 * @return string
	 */
	private function csv_line( $values ) {
		$clean = array();
		foreach ( $values as $value ) {
			$value   = str_replace( array( '"', "\r\n", "\n" ), array( '""', ' ' ), (string) $value );
			$clean[] = '"' . $value . '"';
		}
		return implode( ',', $clean ) . "\n";
	}

	/**
	 * Export button on the orders screen.
	 */
	public function notice() {
		$screen = get_current_screen();
		if ( ! $screen || 'edit-' . self::POST_TYPE !== $screen->id ) {
			return;
		}
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=hpm_export_orders' ), 'hpm_export_orders' );
		echo '<div class="notice notice-info inline"><p>' . esc_html__( 'درخواست‌ها را می‌توانید به‌صورت فایل CSV (سازگار با اکسل) دریافت کنید.', 'hanane-portfolio' ) . ' <a class="button" href="' . esc_url( $url ) . '">' . esc_html__( 'دریافت CSV', 'hanane-portfolio' ) . '</a></p></div>';
	}
}
