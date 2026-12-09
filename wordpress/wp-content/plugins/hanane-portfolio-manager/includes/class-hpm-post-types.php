<?php
/**
 * Custom post types and taxonomy.
 *
 * @package Hanane_Portfolio_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers projects, videos, orders and the shared category taxonomy.
 */
class HPM_Post_Types {

	const PROJECT = 'hpm_project';
	const VIDEO   = 'hpm_video';
	const ORDER   = 'hpm_order';
	const TAX     = 'hpm_category';

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register' ) );
		add_action( 'admin_init', array( $this, 'maybe_flush' ) );

		add_filter( 'manage_' . self::PROJECT . '_posts_columns', array( $this, 'project_columns' ) );
		add_action( 'manage_' . self::PROJECT . '_posts_custom_column', array( $this, 'project_column' ), 10, 2 );
		add_filter( 'manage_edit-' . self::PROJECT . '_sortable_columns', array( $this, 'sortable_columns' ) );

		add_filter( 'manage_' . self::VIDEO . '_posts_columns', array( $this, 'video_columns' ) );
		add_action( 'manage_' . self::VIDEO . '_posts_custom_column', array( $this, 'video_column' ), 10, 2 );

		add_action( 'pre_get_posts', array( $this, 'admin_order' ) );
	}

	/**
	 * Register post types and taxonomy.
	 */
	public function register() {
		register_post_type(
			self::PROJECT,
			array(
				'labels'        => array(
					'name'               => __( 'نمونه‌کارها', 'hanane-portfolio' ),
					'singular_name'      => __( 'نمونه‌کار', 'hanane-portfolio' ),
					'add_new_item'       => __( 'افزودن نمونه‌کار جدید', 'hanane-portfolio' ),
					'edit_item'          => __( 'ویرایش نمونه‌کار', 'hanane-portfolio' ),
					'view_item'          => __( 'مشاهدهٔ نمونه‌کار', 'hanane-portfolio' ),
					'search_items'       => __( 'جست‌وجوی نمونه‌کار', 'hanane-portfolio' ),
					'not_found'          => __( 'نمونه‌کاری پیدا نشد.', 'hanane-portfolio' ),
					'featured_image'     => __( 'تصویر اصلی پروژه', 'hanane-portfolio' ),
					'set_featured_image' => __( 'انتخاب تصویر اصلی', 'hanane-portfolio' ),
				),
				'public'        => true,
				'has_archive'   => 'portfolio',
				'rewrite'       => array(
					'slug'       => 'portfolio',
					'with_front' => false,
				),
				'menu_icon'     => 'dashicons-format-gallery',
				'menu_position' => 21,
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
				'show_in_rest'  => true,
			)
		);

		register_post_type(
			self::VIDEO,
			array(
				'labels'        => array(
					'name'               => __( 'ویدیوها', 'hanane-portfolio' ),
					'singular_name'      => __( 'ویدیو', 'hanane-portfolio' ),
					'add_new_item'       => __( 'افزودن ویدیو', 'hanane-portfolio' ),
					'edit_item'          => __( 'ویرایش ویدیو', 'hanane-portfolio' ),
					'search_items'       => __( 'جست‌وجوی ویدیو', 'hanane-portfolio' ),
					'featured_image'     => __( 'کاور ویدیو', 'hanane-portfolio' ),
					'set_featured_image' => __( 'انتخاب کاور ویدیو', 'hanane-portfolio' ),
				),
				'public'        => true,
				'has_archive'   => 'videos',
				'rewrite'       => array(
					'slug'       => 'videos',
					'with_front' => false,
				),
				'menu_icon'     => 'dashicons-video-alt3',
				'menu_position' => 22,
				'supports'      => array( 'title', 'editor', 'thumbnail', 'revisions', 'page-attributes' ),
				'show_in_rest'  => true,
			)
		);

		register_post_type(
			self::ORDER,
			array(
				'labels'              => array(
					'name'          => __( 'درخواست‌های سفارش', 'hanane-portfolio' ),
					'singular_name' => __( 'درخواست سفارش', 'hanane-portfolio' ),
					'edit_item'     => __( 'جزئیات درخواست', 'hanane-portfolio' ),
					'search_items'  => __( 'جست‌وجوی درخواست', 'hanane-portfolio' ),
					'not_found'     => __( 'درخواستی ثبت نشده است.', 'hanane-portfolio' ),
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'menu_icon'           => 'dashicons-email-alt',
				'menu_position'       => 23,
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
				'show_in_rest'        => false,
				'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'        => true,
				'supports'            => array( 'title' ),
			)
		);

		register_taxonomy(
			self::TAX,
			array( self::PROJECT, self::VIDEO ),
			array(
				'labels'            => array(
					'name'          => __( 'دسته‌بندی‌ها', 'hanane-portfolio' ),
					'singular_name' => __( 'دسته', 'hanane-portfolio' ),
					'add_new_item'  => __( 'افزودن دستهٔ جدید', 'hanane-portfolio' ),
					'edit_item'     => __( 'ویرایش دسته', 'hanane-portfolio' ),
					'search_items'  => __( 'جست‌وجوی دسته', 'hanane-portfolio' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'       => 'portfolio-category',
					'with_front' => false,
				),
			)
		);
	}

	/**
	 * Project list columns.
	 *
	 * @param array $columns Columns.
	 * @return array
	 */
	public function project_columns( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['hpm_thumb']    = __( 'تصویر', 'hanane-portfolio' );
				$new['hpm_wall']     = __( 'دیوار ۳بعدی', 'hanane-portfolio' );
				$new['hpm_order']    = __( 'ترتیب', 'hanane-portfolio' );
				$new['hpm_featured'] = __( 'ویژه', 'hanane-portfolio' );
			}
		}
		return $new;
	}

	/**
	 * Project column output.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Post id.
	 */
	public function project_column( $column, $post_id ) {
		if ( 'hpm_thumb' === $column ) {
			$thumb = get_post_thumbnail_id( $post_id );
			echo $thumb ? wp_get_attachment_image( $thumb, array( 56, 56 ), false, array( 'style' => 'width:56px;height:56px;object-fit:cover;border-radius:4px' ) ) : '—';
		} elseif ( 'hpm_wall' === $column ) {
			$wall = get_post_meta( $post_id, '_hpm_wall', true );
			echo 'left' === $wall ? esc_html__( 'دیوار چپ', 'hanane-portfolio' ) : esc_html__( 'دیوار راست', 'hanane-portfolio' );
			if ( '1' !== (string) get_post_meta( $post_id, '_hpm_show_3d', true ) ) {
				echo '<br><span style="color:#b32d2e">' . esc_html__( 'خارج از استودیو', 'hanane-portfolio' ) . '</span>';
			}
		} elseif ( 'hpm_order' === $column ) {
			echo (int) get_post_meta( $post_id, '_hpm_order', true );
		} elseif ( 'hpm_featured' === $column ) {
			echo '1' === (string) get_post_meta( $post_id, '_hpm_featured', true ) ? esc_html__( 'ویژه', 'hanane-portfolio' ) : '—';
		}
	}

	/**
	 * Video list columns.
	 *
	 * @param array $columns Columns.
	 * @return array
	 */
	public function video_columns( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['hpm_video_source'] = __( 'منبع', 'hanane-portfolio' );
			}
		}
		return $new;
	}

	/**
	 * Video column value.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Post id.
	 */
	public function video_column( $column, $post_id ) {
		if ( 'hpm_video_source' === $column ) {
			$source = get_post_meta( $post_id, '_hpm_video_source', true );
			$labels = array(
				'youtube' => 'YouTube',
				'vimeo'   => 'Vimeo',
				'file'    => __( 'فایل محلی', 'hanane-portfolio' ),
			);
			echo esc_html( isset( $labels[ $source ] ) ? $labels[ $source ] : '—' );
		}
	}

	/**
	 * Sortable order column.
	 *
	 * @param array $columns Columns.
	 * @return array
	 */
	public function sortable_columns( $columns ) {
		$columns['hpm_order'] = 'hpm_order';
		return $columns;
	}

	/**
	 * Default admin ordering by display order.
	 *
	 * @param WP_Query $query Query.
	 */
	public function admin_order( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() ) {
			return;
		}
		if ( self::PROJECT === $query->get( 'post_type' ) && ! $query->get( 'orderby' ) ) {
			$query->set( 'meta_key', '_hpm_order' );
			$query->set( 'orderby', 'meta_value_num' );
			$query->set( 'order', 'ASC' );
		}
	}

	/**
	 * Flush rewrite rules once after activation.
	 */
	public function maybe_flush() {
		if ( get_option( 'hpm_flush_rewrite' ) ) {
			delete_option( 'hpm_flush_rewrite' );
			flush_rewrite_rules( false );
		}
	}
}
