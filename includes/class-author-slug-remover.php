<?php
/**
 * Main plugin class.
 *
 * @package AuthorSlugRemover
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle clean author URLs without the /author/ base.
 */
class Author_Slug_Remover {

	/**
	 * Register plugin hooks.
	 *
	 * @return void
	 */
	public function run() {
		add_filter( 'rewrite_rules_array', array( $this, 'filter_rewrite_rules' ), 99 );
		add_filter( 'author_link', array( $this, 'filter_author_link' ), 10, 3 );
		add_action( 'template_redirect', array( $this, 'maybe_redirect_legacy_author_base' ) );
	}

	/**
	 * Flush rewrite rules on activation.
	 *
	 * @return void
	 */
	public static function activate() {
		$plugin = new self();
		$plugin->filter_rewrite_rules( array() );
		flush_rewrite_rules();
	}

	/**
	 * Flush rewrite rules on deactivation.
	 *
	 * @return void
	 */
	public static function deactivate() {
		flush_rewrite_rules();
	}

	/**
	 * Add clean rewrite rules for author archives.
	 *
	 * @param array<string, string> $rules Existing rewrite rules.
	 * @return array<string, string>
	 */
	public function filter_rewrite_rules( $rules ) {
		$author_rules  = array();
		$content_slugs = $this->get_reserved_content_slugs();
		$users         = get_users(
			array(
				'fields' => array( 'user_nicename' ),
			)
		);

		foreach ( $users as $user ) {
			if ( empty( $user->user_nicename ) ) {
				continue;
			}

			$slug = $user->user_nicename;

			if ( in_array( $slug, $content_slugs, true ) ) {
				continue;
			}

			$author_rules[ '^' . preg_quote( $slug, '/' ) . '/?$' ] = 'index.php?author_name=' . $slug;
		}

		return $author_rules + $rules;
	}

	/**
	 * Return a clean author URL without the default /author/ base.
	 *
	 * @param string $link      Existing author link.
	 * @param int    $author_id Author ID.
	 * @param string $nicename  Author nicename.
	 * @return string
	 */
	public function filter_author_link( $link, $author_id, $nicename ) {
		unset( $author_id, $link );

		return home_url( user_trailingslashit( $nicename ) );
	}

	/**
	 * Redirect legacy /author/ URLs to the clean version.
	 *
	 * @return void
	 */
	public function maybe_redirect_legacy_author_base() {
		if ( ! is_author() ) {
			return;
		}

		$request_path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( sanitize_url( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
		$request_path = is_string( $request_path ) ? trim( $request_path, '/' ) : '';

		if ( '' === $request_path || 0 !== strpos( $request_path, 'author/' ) ) {
			return;
		}

		$author = get_queried_object();

		if ( ! isset( $author->user_nicename ) || '' === $author->user_nicename ) {
			return;
		}

		$new_url = home_url( user_trailingslashit( $author->user_nicename ) );
		wp_safe_redirect( $new_url, 301 );
		exit;
	}

	/**
	 * Collect published public content slugs to avoid author collisions.
	 *
	 * @return array<int, string>
	 */
	private function get_reserved_content_slugs() {
		$content_slugs = array();
		$post_types    = array_diff(
			get_post_types(
				array(
					'public' => true,
				),
				'names'
			),
			array( 'attachment' )
		);

		foreach ( $post_types as $post_type ) {
			$posts = get_posts(
				array(
					'post_type'              => $post_type,
					'post_status'            => 'publish',
					'numberposts'            => -1,
					'fields'                 => 'ids',
					'no_found_rows'          => true,
					'update_post_meta_cache' => false,
					'update_post_term_cache' => false,
				)
			);

			foreach ( $posts as $post_id ) {
				$slug = get_post_field( 'post_name', $post_id );

				if ( is_string( $slug ) && '' !== $slug ) {
					$content_slugs[] = $slug;
				}
			}
		}

		return array_values( array_unique( $content_slugs ) );
	}
}
