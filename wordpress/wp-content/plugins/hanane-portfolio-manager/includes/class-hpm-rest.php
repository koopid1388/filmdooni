<?php
/**
 * Public read-only endpoints for the 3D studio and the project window.
 *
 * @package Hanane_Portfolio_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST API.
 */
class HPM_REST {

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'rest_api_init', array( $this, 'routes' ) );
	}

	/**
	 * Routes.
	 */
	public function routes() {
		register_rest_route(
			'hanane/v1',
			'/studio',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'studio' ),
				'permission_callback' => '__return_true',
			)
		);
		register_rest_route(
			'hanane/v1',
			'/project/(?P<id>\d+)',
			array(
				'args'                => array(
					'id' => array(
						'validate_callback' => function ( $value ) {
							return is_numeric( $value );
						},
					),
				),
				'methods'             => 'GET',
				'callback'            => array( $this, 'project' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * Boards split by wall.
	 *
	 * @return WP_REST_Response
	 */
	public function studio() {
		return rest_ensure_response( hpm_studio_payload() );
	}

	/**
	 * One published project.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function project( $request ) {
		$post = get_post( (int) $request['id'] );
		if ( ! $post || 'hpm_project' !== $post->post_type || 'publish' !== $post->post_status ) {
			return new WP_Error( 'not_found', __( 'پروژه پیدا نشد.', 'hanane-portfolio' ), array( 'status' => 404 ) );
		}

		$board = hpm_project_board( $post );
		$board['content'] = apply_filters( 'the_content', $post->post_content );
		$board['details'] = (string) get_post_meta( $post->ID, '_hpm_details', true );

		return rest_ensure_response( $board );
	}
}
