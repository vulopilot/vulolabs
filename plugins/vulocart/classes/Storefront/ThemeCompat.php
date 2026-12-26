<?php
/**
 * Per-theme storefront fixes.
 *
 * @package VuloCart
 */

namespace VuloCart\Storefront;

defined( 'ABSPATH' ) || exit;

/**
 * Loads the small fixes a particular theme needs, and nothing when any other theme is active. A fix is a
 * `templates/compat/{theme}.php` file (hooks and filters) and/or a `templates/compat/{theme}.css` file, both optional,
 * matched against the parent theme's folder name so child themes get their parent's fixes.
 *
 * These only ever nudge layout - the design still comes from the theme itself.
 *
 * @class ThemeCompat
 */
class ThemeCompat {

	/**
	 * Handle of the stylesheet a theme's CSS is enqueued under.
	 */
	const STYLE_HANDLE = 'vulocart-theme-compat';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'after_setup_theme', array( $this, 'load' ), 20 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ), 20 );
	}

	/**
	 * The theme names a fix may exist for, parent first.
	 *
	 * @return string[]
	 */
	public static function slugs() {
		$slugs = array_unique( array_filter( array( get_template(), get_stylesheet() ) ) );

		/**
		 * Filters the theme names a compatibility file is looked up under.
		 *
		 * @param string[] $slugs Theme folder names, parent first.
		 */
		return array_map( 'sanitize_key', (array) apply_filters( 'vulocart_theme_compat_slugs', $slugs ) );
	}

	/**
	 * The compat file of a given extension for the active theme, if there is one.
	 *
	 * @param string $extension `php` or `css`.
	 * @return string Absolute path, or '' when the active theme has no such file.
	 */
	public static function file( $extension ) {
		foreach ( self::slugs() as $slug ) {
			$file = Template::plugin_dir() . 'compat/' . $slug . '.' . $extension;

			if ( file_exists( $file ) ) {
				return $file;
			}
		}

		return '';
	}

	/**
	 * Loads the active theme's PHP fixes.
	 *
	 * @return void
	 */
	public function load() {
		$file = self::file( 'php' );

		if ( $file ) {
			require_once $file;
		}
	}

	/**
	 * Enqueues the active theme's CSS fixes, after the storefront stylesheet so they can correct it.
	 *
	 * @return void
	 */
	public function enqueue() {
		$file = self::file( 'css' );

		if ( ! $file || ! wp_style_is( 'vulocart-storefront', 'enqueued' ) ) {
			return;
		}

		wp_enqueue_style(
			self::STYLE_HANDLE,
			\VuloCart()->plugin_url . 'templates/compat/' . basename( $file ),
			array( 'vulocart-storefront' ),
			(string) filemtime( $file )
		);
	}
}
