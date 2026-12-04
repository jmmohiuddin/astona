<?php
defined( 'ABSPATH' ) || exit;

/**
 * JSON-LD (FR-016, PRD-FUNC-013): WebSite + EducationalOrganization, ItemList (only with 3 or more courses, the minimum for
 * Google's carousel), Course with CourseInstance + Offer per open batch, BreadcrumbList on course pages.
 *
 * Also the head meta for courses, pages and archives (description, Open Graph, Twitter card) and an SEO metabox for courses
 * and pages. Blog articles keep their own head output (CC_Blog::output_head).
 *
 * Site facts (address, phone, sameAs profiles, logo) are not hard-coded here: the theme adds them to the organization node
 * through the `cc_seo_organization` filter.
 */
final class CC_Seo {

	const ITEM_LIST_MINIMUM = 3;

	/** schema.org courseMode for each delivery mode. */
	const COURSE_MODES = array( 'physical' => 'onsite', 'online' => 'online', 'hybrid' => 'blended' );

	/** Same keys as CC_Blog::META_TITLE / META_DESC, so one convention for every post type. */
	const META_TITLE    = 'cc_meta_title';
	const META_DESC     = 'cc_meta_description';
	const META_HOURS    = 'cc_hours';
	const META_LANGUAGE = 'cc_language';

	const MAX_TITLE       = 70;
	const MAX_DESCRIPTION = 160;

	const NONCE_ACTION = 'cc_seo_save';
	const NONCE_FIELD  = 'cc_seo_nonce';

	/** Post types that get the SEO metabox and head meta here (cc_article is handled by CC_Blog). */
	const META_POST_TYPES = array( 'cc_course', 'page' );

	public static function init(): void {
		add_action( 'wp_head', array( __CLASS__, 'output' ), 20 );
		add_action( 'wp_head', array( __CLASS__, 'output_meta' ), 5 );
		add_filter( 'document_title_parts', array( __CLASS__, 'filter_title_parts' ) );
		add_filter( 'wp_robots', array( __CLASS__, 'robots' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_metabox' ) );
		foreach ( self::META_POST_TYPES as $type ) {
			add_action( 'save_post_' . $type, array( __CLASS__, 'save_metabox' ) );
		}
	}

	/* ------------------------------------------------------------ pure helpers */

	/** Plain text for JSON-LD and meta tags: tags stripped, HTML entities (&#038;, &#8211;, &amp;) decoded, whitespace collapsed. */
	public static function text( string $value ): string {
		$value = (string) preg_replace( '#<(script|style)\b[^>]*>.*?</\1\s*>#is', ' ', $value );
		$text  = html_entity_decode( strip_tags( $value ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
	}

	/** Shortens to at most $max characters on a word boundary, ending in an ellipsis. */
	public static function trim_text( string $text, int $max ): string {
		if ( mb_strlen( $text ) <= $max ) {
			return $text;
		}
		$cut   = mb_substr( $text, 0, $max - 1 );
		$space = mb_strrpos( $cut, ' ' );
		if ( false !== $space && $space > (int) ( $max / 2 ) ) {
			$cut = mb_substr( $cut, 0, $space );
		}
		return rtrim( $cut, " \t\n\r,.;:-" ) . '…';
	}

	/** The first non-empty candidate as plain text, at most $max characters. */
	public static function description( array $candidates, int $max = self::MAX_DESCRIPTION ): string {
		foreach ( $candidates as $candidate ) {
			$text = self::text( (string) $candidate );
			if ( '' !== $text ) {
				return self::trim_text( $text, $max );
			}
		}
		return '';
	}

	/** Offer.category is the pricing category (schema.org/Google: "Free", "Paid", ...), not the delivery mode. */
	public static function offer_category( $price ): string {
		return (float) $price > 0 ? 'Paid' : 'Free';
	}

	/** ISO 8601 duration for courseWorkload from a whole number of hours; null when unknown. */
	public static function workload( $hours ): ?string {
		$hours = (int) $hours;
		return $hours > 0 ? 'PT' . $hours . 'H' : null;
	}

	/**
	 * @param array<int,array{name:string,url:string}> $crumbs In order, first is the home page.
	 */
	public static function breadcrumbs( array $crumbs ): ?array {
		if ( count( $crumbs ) < 2 ) {
			return null;
		}
		$items = array();
		foreach ( array_values( $crumbs ) as $i => $crumb ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => self::text( $crumb['name'] ),
				'item'     => $crumb['url'],
			);
		}
		return array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $items,
		);
	}

	/* ------------------------------------------------------------ JSON-LD */

	public static function output(): void {
		$graph = array();

		$graph[] = self::organization();
		if ( is_front_page() ) {
			$graph[] = self::website();
		} elseif ( is_post_type_archive( 'cc_course' ) ) {
			$list = self::item_list( CC_Batch_Repository::course_summaries() );
			if ( null !== $list ) {
				$graph[] = $list;
			}
		} elseif ( is_singular( 'cc_course' ) ) {
			$post    = get_post();
			$graph[] = self::course( $post );
			$crumbs  = self::breadcrumbs(
				array(
					array( 'name' => 'হোম', 'url' => home_url( '/' ) ),
					array( 'name' => 'কোর্সসমূহ', 'url' => (string) get_post_type_archive_link( 'cc_course' ) ),
					array( 'name' => get_the_title( $post ), 'url' => (string) get_permalink( $post ) ),
				)
			);
			if ( null !== $crumbs ) {
				$graph[] = $crumbs;
			}
		}

		$graph = apply_filters( 'cc_seo_graph', $graph );

		if ( ! $graph ) {
			return;
		}

		$json = wp_json_encode(
			array(
				'@context' => 'https://schema.org',
				'@graph'   => $graph,
			),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
		);
		echo '<script type="application/ld+json">' . $json . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON with HEX_TAG/AMP flags.
	}

	private static function organization(): array {
		$org = array(
			'@type' => 'EducationalOrganization',
			'@id'   => home_url( '/#organization' ),
			'name'  => self::text( get_bloginfo( 'name' ) ),
			'url'   => home_url( '/' ),
		);
		/**
		 * Adds verified site facts: address (PostalAddress), telephone, email, logo, sameAs, alternateName.
		 * Only add facts the owner has confirmed.
		 */
		$filtered = apply_filters( 'cc_seo_organization', $org );
		return is_array( $filtered ) ? $filtered : $org;
	}

	private static function website(): array {
		return array(
			'@type'      => 'WebSite',
			'@id'        => home_url( '/#website' ),
			'name'       => self::text( get_bloginfo( 'name' ) ),
			'url'        => home_url( '/' ),
			'inLanguage' => self::html_lang(),
			'publisher'  => array( '@id' => home_url( '/#organization' ) ),
		);
	}

	/**
	 * @param array<int,array{url:string,title:string}> $courses
	 * @return array|null Null below the carousel minimum: a one- or two-item list is not eligible and only adds noise.
	 */
	public static function item_list( array $courses ): ?array {
		if ( count( $courses ) < self::ITEM_LIST_MINIMUM ) {
			return null;
		}
		$items = array();
		foreach ( array_values( $courses ) as $i => $course ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'url'      => $course['url'],
				'name'     => self::text( (string) $course['title'] ),
			);
		}
		return array(
			'@type'           => 'ItemList',
			'itemListElement' => $items,
		);
	}

	private static function course( WP_Post $post ): array {
		$hours    = get_post_meta( $post->ID, self::META_HOURS, true );
		$language = trim( (string) get_post_meta( $post->ID, self::META_LANGUAGE, true ) );
		$course   = array(
			'@type'       => 'Course',
			'@id'         => get_permalink( $post ) . '#course',
			'name'        => self::text( get_the_title( $post ) ),
			'description' => self::description( array( get_post_meta( $post->ID, self::META_DESC, true ), $post->post_excerpt, $post->post_content ), 500 ),
			'url'         => get_permalink( $post ),
			'provider'    => array( '@id' => home_url( '/#organization' ) ),
		);
		if ( '' !== $language ) {
			$course['inLanguage'] = $language;
		}

		$offers    = array();
		$instances = array();
		foreach ( CC_Batch_Repository::for_course( $post->ID, true ) as $batch ) {
			if ( 'completed' === $batch['status'] ) {
				continue;
			}
			$available = in_array( CC_Status_Chip::for_row( $batch ), array( CC_Status_Chip::OPEN, CC_Status_Chip::FILLING ), true );
			$offer     = array(
				'@type'         => 'Offer',
				'category'      => self::offer_category( $batch['price'] ),
				'price'         => (string) $batch['price'],
				'priceCurrency' => $batch['currency'],
				'availability'  => $available ? 'https://schema.org/InStock' : 'https://schema.org/SoldOut',
				'url'           => get_permalink( $post ),
			);
			$offers[]    = $offer;
			$instances[] = self::course_instance( $batch, $offer, $hours, $language );
		}
		if ( $offers ) {
			$course['offers']            = $offers;
			$course['hasCourseInstance'] = $instances;
		}
		return $course;
	}

	/**
	 * One CourseInstance per batch: mode, workload, language, dates and the batch's own Offer (PRD-FUNC-013).
	 *
	 * @param array<string,mixed> $batch Row shape of CC_Batch_Repository::for_course().
	 * @param mixed               $hours Total course hours from the course's SEO box; empty when not entered.
	 */
	public static function course_instance( array $batch, array $offer, $hours = null, string $language = '' ): array {
		$instance = array(
			'@type'      => 'CourseInstance',
			'name'       => self::text( (string) ( $batch['name'] ?? '' ) ),
			'courseMode' => self::COURSE_MODES[ $batch['delivery_mode'] ?? '' ] ?? 'onsite',
			'offers'     => $offer,
		);
		$workload = self::workload( $hours );
		if ( null !== $workload ) {
			$instance['courseWorkload'] = $workload;
		}
		if ( '' !== $language ) {
			$instance['inLanguage'] = $language;
		}
		if ( ! empty( $batch['start_date'] ) ) {
			$instance['startDate'] = (string) $batch['start_date'];
		}
		if ( ! empty( $batch['end_date'] ) ) {
			$instance['endDate'] = (string) $batch['end_date'];
		}
		return $instance;
	}

	/* ------------------------------------------------------------ head meta */

	/** The page language for <html lang> and og:locale; the theme sets it with the `cc_html_lang` filter. */
	public static function html_lang(): string {
		return (string) apply_filters( 'cc_html_lang', 'bn-BD' );
	}

	/** Description and title for the current public view, or null when another module owns the head (blog articles). */
	private static function current_meta(): ?array {
		if ( is_singular( 'cc_article' ) ) {
			return null;
		}
		if ( is_singular( self::META_POST_TYPES ) ) {
			$post = get_post();
			if ( ! $post ) {
				return null;
			}
			return array(
				'type'        => 'website',
				'url'         => (string) get_permalink( $post ),
				'description' => self::description( array( get_post_meta( $post->ID, self::META_DESC, true ), $post->post_excerpt, $post->post_content ) ),
				'image'       => (string) get_the_post_thumbnail_url( $post, 'large' ),
			);
		}
		if ( is_front_page() ) {
			return array(
				'type'        => 'website',
				'url'         => home_url( '/' ),
				'description' => self::description( array( apply_filters( 'cc_seo_home_description', get_bloginfo( 'description' ) ) ) ),
				'image'       => '',
			);
		}
		if ( is_post_type_archive() ) {
			$object = get_queried_object();
			$type   = $object instanceof WP_Post_Type ? $object->name : '';
			return array(
				'type'        => 'website',
				'url'         => (string) get_post_type_archive_link( $type ),
				'description' => self::description( array( apply_filters( 'cc_seo_archive_description', '', $type ) ) ),
				'image'       => '',
			);
		}
		return null;
	}

	public static function output_meta(): void {
		$meta = self::current_meta();
		if ( null === $meta ) {
			return;
		}
		$tags = array(
			'og:type'      => $meta['type'],
			'og:title'     => self::text( wp_get_document_title() ),
			'og:url'       => $meta['url'],
			'og:site_name' => self::text( get_bloginfo( 'name' ) ),
			'og:locale'    => str_replace( '-', '_', self::html_lang() ),
		);
		if ( '' !== $meta['description'] ) {
			echo '<meta name="description" content="' . esc_attr( $meta['description'] ) . '">' . "\n";
			$tags['og:description'] = $meta['description'];
		}
		$image = '' !== $meta['image'] ? $meta['image'] : (string) apply_filters( 'cc_seo_default_image', '' );
		if ( '' !== $image ) {
			$tags['og:image'] = $image;
		}
		foreach ( $tags as $property => $value ) {
			echo '<meta property="' . esc_attr( $property ) . '" content="' . esc_attr( $value ) . '">' . "\n";
		}
		echo '<meta name="twitter:card" content="' . ( '' !== $image ? 'summary_large_image' : 'summary' ) . '">' . "\n";
	}

	/** A staff-written SEO title replaces the post title in <title> for courses and pages. */
	public static function filter_title_parts( $parts ) {
		if ( ! is_array( $parts ) || ! is_singular( self::META_POST_TYPES ) ) {
			return $parts;
		}
		$title = self::trim_text( self::text( (string) get_post_meta( (int) get_queried_object_id(), self::META_TITLE, true ) ), self::MAX_TITLE );
		if ( '' !== $title ) {
			$parts['title'] = $title;
		}
		return $parts;
	}

	/** An empty public archive (no faculty, notices or articles yet) is a thin page: noindex,follow until it has entries. */
	public static function robots( $robots ) {
		if ( ! is_array( $robots ) || is_admin() ) {
			return $robots;
		}
		if ( is_post_type_archive( array( 'cc_faculty', 'cc_notice', 'cc_article' ) ) && ! have_posts() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}

	/* ------------------------------------------------------------ metabox */

	public static function add_metabox(): void {
		foreach ( self::META_POST_TYPES as $type ) {
			add_meta_box( 'cc_seo', 'SEO (search and sharing)', array( __CLASS__, 'render_metabox' ), $type, 'normal', 'default' );
		}
	}

	public static function render_metabox( WP_Post $post ): void {
		wp_nonce_field( self::NONCE_ACTION, self::NONCE_FIELD );
		$title = (string) get_post_meta( $post->ID, self::META_TITLE, true );
		$desc  = (string) get_post_meta( $post->ID, self::META_DESC, true );
		?>
		<p><label><strong>SEO title</strong> (up to <?php echo (int) self::MAX_TITLE; ?> characters; empty uses the page title)<br>
			<input type="text" class="widefat" name="cc_meta_title" maxlength="<?php echo (int) self::MAX_TITLE; ?>" value="<?php echo esc_attr( $title ); ?>"></label></p>
		<p><label><strong>Meta description</strong> (up to <?php echo (int) self::MAX_DESCRIPTION; ?> characters; empty uses the excerpt)<br>
			<textarea class="widefat" rows="3" name="cc_meta_description" maxlength="<?php echo (int) self::MAX_DESCRIPTION; ?>"><?php echo esc_textarea( $desc ); ?></textarea></label></p>
		<?php if ( 'cc_course' === $post->post_type ) : ?>
			<p><label><strong>Total course hours</strong> (whole number, e.g. 360; used as courseWorkload in search results)<br>
				<input type="number" min="0" step="1" name="cc_hours" value="<?php echo esc_attr( (string) get_post_meta( $post->ID, self::META_HOURS, true ) ); ?>"></label></p>
			<p><label><strong>Language of instruction</strong> (language code, e.g. bn or en; leave empty if not confirmed)<br>
				<input type="text" name="cc_language" maxlength="10" value="<?php echo esc_attr( (string) get_post_meta( $post->ID, self::META_LANGUAGE, true ) ); ?>"></label></p>
		<?php endif; ?>
		<?php
	}

	public static function save_metabox( int $post_id ): void {
		if ( ! isset( $_POST[ self::NONCE_FIELD ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE_FIELD ] ) ), self::NONCE_ACTION ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$fields = array(
			self::META_TITLE => self::trim_text( self::text( sanitize_text_field( wp_unslash( $_POST['cc_meta_title'] ?? '' ) ) ), self::MAX_TITLE ),
			self::META_DESC  => self::trim_text( self::text( sanitize_textarea_field( wp_unslash( $_POST['cc_meta_description'] ?? '' ) ) ), self::MAX_DESCRIPTION ),
		);
		if ( 'cc_course' === get_post_type( $post_id ) ) {
			$hours                         = absint( wp_unslash( $_POST['cc_hours'] ?? 0 ) );
			$fields[ self::META_HOURS ]    = $hours > 0 ? (string) $hours : '';
			$fields[ self::META_LANGUAGE ] = (string) preg_replace( '/[^A-Za-z-]/', '', sanitize_text_field( wp_unslash( $_POST['cc_language'] ?? '' ) ) );
		}
		foreach ( $fields as $key => $value ) {
			if ( '' === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $value );
			}
		}
	}
}
