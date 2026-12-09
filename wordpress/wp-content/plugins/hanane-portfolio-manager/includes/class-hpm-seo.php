<?php
/**
 * Metadata and JSON-LD, skipped whenever an SEO plugin already handles it.
 *
 * @package Hanane_Portfolio_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Titles, descriptions, Open Graph, canonical and structured data.
 */
class HPM_SEO {

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'wp_head', array( $this, 'head' ), 2 );
		add_filter( 'document_title_separator', array( $this, 'title_separator' ) );
	}

	/**
	 * Title separator used when WordPress renders the document title.
	 *
	 * @param string $sep Default separator.
	 * @return string
	 */
	public function title_separator( $sep ) {
		return '—';
	}

	/**
	 * Should this plugin print SEO tags?
	 *
	 * @return bool
	 */
	private function active() {
		return ! hpm_seo_plugin_active() && (int) hpm_get_setting( 'seo_enabled', 1 );
	}

	/**
	 * Output tags.
	 */
	public function head() {
		if ( ! $this->active() ) {
			return;
		}

		$title       = wp_get_document_title();
		$description = $this->description();
		$canonical   = $this->canonical();

		if ( '' !== $description ) {
			echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
		}
		if ( $canonical ) {
			echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
		}
		echo '<meta property="og:locale" content="fa_IR">' . "\n";
		echo '<meta property="og:type" content="' . ( is_singular( 'hpm_project' ) ? 'article' : 'website' ) . '">' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		if ( $description ) {
			echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
		}
		echo '<meta property="og:url" content="' . esc_url( $this->current_url() ) . '">' . "\n";
		if ( $this->image() ) {
			echo '<meta property="og:image" content="' . esc_url( $this->image() ) . '">' . "\n";
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
		if ( $description ) {
			echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
		}
		if ( $this->image() ) {
			echo '<meta name="twitter:image" content="' . esc_url( $this->image() ) . '">' . "\n";
		}

		$this->json_ld();
	}

	/**
	 * Description for the current view.
	 *
	 * @return string
	 */
	private function description() {
		if ( is_singular( 'hpm_project' ) ) {
			$summary = (string) get_post_meta( get_the_ID(), '_hpm_summary', true );
			if ( $summary ) {
				return wp_strip_all_tags( $summary );
			}
			return wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 30 );
		}
		if ( is_singular( 'hpm_video' ) ) {
			return wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 30 );
		}
		$description = (string) hpm_get_setting( 'seo_description', '' );
		if ( '' === $description ) {
			$description = (string) hpm_get_setting( 'brand_tagline', '' );
		}
		return wp_strip_all_tags( $description );
	}

	/**
	 * Canonical URL for views worth indexing.
	 *
	 * @return string
	 */
	private function canonical() {
		if ( is_front_page() || is_singular() || is_post_type_archive( 'hpm_project' ) || is_post_type_archive( 'hpm_video' ) || is_tax( 'hpm_category' ) ) {
			return $this->current_url();
		}
		return '';
	}

	/**
	 * Current canonical URL.
	 *
	 * @return string
	 */
	private function current_url() {
		if ( is_singular() ) {
			return (string) get_permalink();
		}
		if ( is_post_type_archive( 'hpm_project' ) ) {
			return (string) get_post_type_archive_link( 'hpm_project' );
		}
		if ( is_post_type_archive( 'hpm_video' ) ) {
			return (string) get_post_type_archive_link( 'hpm_video' );
		}
		return home_url( add_query_arg( array() ) );
	}

	/**
	 * Social image.
	 *
	 * @return string
	 */
	private function image() {
		if ( is_singular() && has_post_thumbnail() ) {
			$src = wp_get_attachment_image_url( get_post_thumbnail_id(), 'large' );
			if ( $src ) {
				return $src;
			}
		}
		return hpm_image_url( (int) hpm_get_setting( 'og_image_id', 0 ), 'large' );
	}

	/**
	 * JSON-LD graph: person, service, website, page, work and breadcrumbs.
	 */
	private function json_ld() {
		$name  = (string) hpm_get_setting( 'brand_name', get_bloginfo( 'name' ) );
		$job   = (string) hpm_get_setting( 'seo_job_title', '' );
		$email = (string) hpm_get_setting( 'contact_email', '' );
		$home  = home_url( '/' );

		$same = array();
		foreach ( hpm_social_links() as $link ) {
			$same[] = $link['url'];
		}

		$person = array(
			'@type'       => 'Person',
			'@id'         => $home . '#person',
			'name'        => $name,
			'jobTitle'    => $job,
			'url'         => $home,
			'description' => (string) hpm_get_setting( 'seo_description', '' ),
		);
		if ( $email ) {
			$person['email'] = $email;
		}
		if ( $same ) {
			$person['sameAs'] = $same;
		}

		$service = array(
			'@type'       => 'ProfessionalService',
			'@id'         => $home . '#service',
			'name'        => $name,
			'serviceType' => $job,
			'url'         => $home,
			'provider'    => array( '@id' => $home . '#person' ),
			'areaServed'  => (string) hpm_get_setting( 'seo_region', 'ایران' ),
		);

		$locality = (string) hpm_get_setting( 'seo_locality', '' );
		if ( '' !== $locality ) {
			$service['address'] = array(
				'@type'           => 'PostalAddress',
				'addressLocality' => $locality,
				'addressRegion'   => (string) hpm_get_setting( 'seo_region', '' ),
			);
		}

		$website = array(
			'@type'      => 'WebSite',
			'@id'        => $home . '#website',
			'url'        => $home,
			'name'       => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
			'inLanguage' => 'fa-IR',
			'publisher'  => array( '@id' => $home . '#person' ),
		);

		$url     = $this->current_url();
		$graph   = array( $person, $service, $website );
		$graph[] = array(
			'@type'      => 'WebPage',
			'@id'        => $url . '#webpage',
			'url'        => $url,
			'name'       => wp_get_document_title(),
			'inLanguage' => 'fa-IR',
			'isPartOf'   => array( '@id' => $home . '#website' ),
			'about'      => array( '@id' => $home . '#person' ),
		);

		if ( is_singular( 'hpm_project' ) ) {
			$work = array(
				'@type'       => 'CreativeWork',
				'@id'         => get_permalink() . '#work',
				'name'        => get_the_title(),
				'description' => $this->description(),
				'url'         => get_permalink(),
				'creator'     => array( '@id' => $home . '#person' ),
				'inLanguage'  => 'fa-IR',
			);
			$image = has_post_thumbnail() ? wp_get_attachment_image_url( get_post_thumbnail_id(), 'full' ) : '';
			if ( $image ) {
				$work['image'] = $image;
			}
			$terms = wp_get_post_terms( get_the_ID(), 'hpm_category', array( 'fields' => 'names' ) );
			if ( ! is_wp_error( $terms ) && $terms ) {
				$work['genre'] = $terms;
			}
			$graph[] = $work;

			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'@id'             => get_permalink() . '#breadcrumb',
				'itemListElement' => array(
					array(
						'@type'    => 'ListItem',
						'position' => 1,
						'name'     => __( 'خانه', 'hanane-portfolio' ),
						'item'     => $home,
					),
					array(
						'@type'    => 'ListItem',
						'position' => 2,
						'name'     => (string) hpm_get_setting( 'portfolio_title', 'نمونه‌کارها' ),
						'item'     => get_post_type_archive_link( 'hpm_project' ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 3,
						'name'     => get_the_title(),
						'item'     => get_permalink(),
					),
				),
			);
		}

		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "
";
	}
}
