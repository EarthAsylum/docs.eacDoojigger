<?php
namespace EarthAsylumConsulting\Helpers;

/**
 * Manage custom earthasylum icons and mapping dashicons to WordPress svg icons
 *
 * 	use EarthAsylumConsulting\Helpers\IconLibrary;
 *
 * @version 	26.1206.1
 */

enum icon: string
{
	/**
	 * enumerated icons
	 */
	case COGWHEEL				= 'cogwheel';
	case HEART					= 'heart';
	case PEACE 					= 'peace';
	case SMILEY 				= 'smiley';

	/**
	 * the collection name used for all icons
	 */
	public const COLLECTION 	= 'earthasylum';

	/**
	 * get the slug for this icon
	 */
	public function slug(): string
	{
		return self::COLLECTION . '/' . $this->value;
	}

	/**
	 * get the label for this icon.
	 */
	public function label(): string
	{
		return match ($this)
		{
			self::COGWHEEL		=> __('Cog Wheel', 'eacDoojigger'),
			self::HEART			=> __('Heart Outline', 'eacDoojigger'),
			self::PEACE			=> __('Peace Sign', 'eacDoojigger'),
			self::SMILEY		=> __('Smiley Face Symbol', 'eacDoojigger'),
			default 			=> $this->value
		};
	}

	/**
	 * get the file path for this icon (or null).
	 */
	public function file(): ?string
	{
		$icon_path = __DIR__ . '/icons/' . $this->value . '.svg';
		return ( is_readable( $icon_path ) ) ? $icon_path : null;
	}

	/**
	 * get the svg inline content for this icon (or null).
	 */
	public function content(): ?string
	{
		return match($this)
		{
			self::COGWHEEL		=>
				'<svg xmlns="http://w3.org" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true" focusable="false">'
				. '<path d="M5.2 4.5c-1.1 0-1.6.6-1.6 1.7v3.4c0 .8-.4 1.3-1.2 1.5v1.8c.8.2 1.2.7 1.2 1.5v3.4c0 1.1.5 1.7 1.6 1.7h.8V18h-.5c-.4 0-.5-.2-.5-.5v-3.2c0-.9-.4-1.5-1.1-1.9.7-.4 1.1-1 1.1-1.9V7.3c0-.3.1-.5.5-.5H6V4.5h-.8z"/>'
				. '<path fill-rule="evenodd" clip-rule="evenodd" d="'
				. 'M11.3 6.2h1.4l.25 1.45c.4.12.78.28 1.13.48l1.28-.75 1 1-.75 1.28c.2.35.36.73.48 1.13l1.45.25v1.4l-1.45.25c-.12.4-.28.78-.48 1.13l.75 1.28-1 1-1.28-.75c-.35.2-.73.36-1.13.48l-.25 1.45h-1.4l-.25-1.45c-.4-.12-.78-.28-1.13-.48l-1.28.75-1-1 .75-1.28c-.2-.35-.36-.73-.48-1.13L6.2 12.7v-1.4l1.45-.25c.12-.4.28-.78.48-1.13l-.75-1.28 1-1 1.28.75c.35-.2.73-.36 1.13-.48L11.3 6.2z'
				. 'M12 8.9a3.1 3.1 0 1 0 0 6.2 3.1 3.1 0 0 0 0-6.2z'
				. '"/>'
				. '<path fill="#6e9882" d="M12 8.9a3.1 3.1 0 1 0 0 6.2 3.1 3.1 0 0 0 0-6.2z"/>'
				. '<path d="M18.8 4.5H18v2.3h.5c.4 0 .5.2.5.5v3.2c0 .9.4 1.5 1.1 1.9-.7.4-1.1 1-1.1 1.9v3.2c0 .3-.1.5-.5.5H18v1.5h.8c1.1 0 1.6-.6 1.6-1.7v-3.4c0-.8.4-1.3 1.2-1.5v-1.8c-.8-.2-1.2-.7-1.2-1.5V6.2c0-1.1-.5-1.7-1.6-1.7z"/>'
				. '</svg>',
			self::HEART 		=>
				'<svg xmlns="http://w3.org" viewBox="-4 -3 24 24" width="24" height="24" fill="currentColor" aria-hidden="true" focusable="false" style="vertical-align: middle;">'
				. '<path d="m8 14.25.345.666a.75.75 0 0 1-.69 0l-.008-.004-.018-.01a7.152 7.152 0 0 1-.31-.17 22.055 22.055 0 0 1-3.434-2.414C2.045 10.731 0 8.35 0 5.5 0 2.836 2.086 1 4.25 1 5.797 1 7.153 1.802 8 3.02 8.847 1.802 10.203 1 11.75 1 13.914 1 16 2.836 16 5.5c0 2.85-2.045 5.231-3.885 6.818a22.066 22.066 0 0 1-3.744 2.584l-.018.01-.006.003h-.002ZM4.25 2.5c-1.336 0-2.75 1.164-2.75 3 0 2.15 1.58 4.144 3.365 5.682A20.58 20.58 0 0 0 8 13.393a20.58 20.58 0 0 0 3.135-2.211C12.92 9.644 14.5 7.65 14.5 5.5c0-1.836-1.414-3-2.75-3-1.373 0-2.609.986-3.029 2.456a.749.749 0 0 1-1.442 0C6.859 3.486 5.623 2.5 4.25 2.5Z"/>'
				. '</svg>',
			default 			=> null
		};
	}

	/**
	 * get the symbol (not-svg) inline content for this icon (or null).
	 * symbols are not registered and may not be compatible in all cases.
	 */
	public function symbol(): ?string
	{
		return match($this)
		{
			self::PEACE 		=>
				'<span class="%2$s" style="font-size: %1$spx; width: 1ch; height: 1ch;">&#9774;</span>',
			self::SMILEY 		=>
				'<span class="%2$s" style="font-size: %1$spx; width: 1ch; height: 1ch;">&#9786;</span>',
			default 			=> null
		};
	}

	/**
	 * get the dashicons if this icon replaces it.
	 * fictitious dashicons (-mock-) can be used before the existent dashicons:
	 * 	<span class='dashicons dashicons-mock-doojigger dashicons-admin-plugins'>
	 */
	public function dashicons(): ?array
	{
		return match ($this)
		{
			self::COGWHEEL		=> ['dashicons-mock-doojigger'],
			self::HEART			=> ['dashicons-heart'],
			self::PEACE			=> ['dashicons-mock-peace'],
			self::SMILEY		=> ['dashicons-smiley'],
			default 			=> null,
		};
	}
}

class IconLibrary
{
	private static $is_supported = null;

	/**
	 * check for icon library support
	 */
	public static function isSupported(): bool
	{
		if ( null ===  self::$is_supported ) {
			self::register();
		}
		return self::$is_supported;
	}


	/**
	 * register the collection and all icons
	 */
	public static function register(): void
	{
		self::$is_supported = function_exists( 'wp_is_valid_icon_name' );
		if ( ! self::$is_supported ) return; // only if supported (WP 7.2).

		// Register the collection.
		wp_register_icon_collection(Icon::COLLECTION, [
			'label'  			=> __( 'EarthAsylum Icons', 'eacDoojigger' ),
			'description'		=> __( 'EarthAsylum Administrator icons', 'eacDoojigger' ),
			'public' 			=> false, // Keeps it out of the block editor Icon picker & REST API (WP 7.2+).
		]);

		// Register icons for the collection.
		foreach (Icon::cases() as $icon) {
			if ($icon->symbol()) continue;
			wp_register_icon($icon->slug(), array_filter([
				'label'     	=> $icon->label(),
				'content' 		=> $icon->content(),
				'file_path' 	=> $icon->file()
			]));
		}
	}


	/**
	 * is a collection registered
	 */
	public static function is_collection($name): string|bool
	{
		if ( ! self::isSupported() ) return false;
		$registry = \WP_Icon_Collections_Registry::get_instance();
		return ( $registry->is_registered($name) ) ? $name : false;
	}


	/**
	 * is an icon registered
	 */
	public static function is_icon($name): string|bool
	{
		if ( ! self::isSupported() ) return false;
		$registry = \WP_Icons_Registry::get_instance();
		return ( $registry->is_registered($name) ) ? $name : false;
	}


	/**
	 * is a symbol available
	 */
	public static function is_symbol(string $name): bool
	{
		foreach (Icon::cases() as $icon) {
			if ($icon->slug() == $name) {
				return (bool)$icon->symbol();
			}
		}
		return false;
	}


	/**
	 * get an icon or symbol (like wp_get_icon)
	 */
	public static function get_icon(string $name, array $args = array() ): string
	{
		if ( self::is_icon($name) ) {
			return wp_get_icon($name, $args);
		}
		foreach (Icon::cases() as $icon) {
			if ($icon->slug() == $name) {
				if ($content = $icon->symbol()) {
					return sprintf($content, $args['size'] ?? 20, $args['class'] ?? 'dash-to-svg');
				}
				break;
			}
		}
		return '';
	}


	/**
	 * get a manifest of all icons/symbols (like WP icon-library-manifest.php)
	 */
	public static function manifest(): array
	{
		static $manifest = [];

		if ( ! self::isSupported() ) return $manifest;

		if (empty($manifest)) {
			foreach (Icon::cases() as $icon) {
				$manifest[$icon->value] = array_filter([
					'label'     	=> $icon->label(),
					'content' 		=> $icon->content(),
					'filePath' 		=> $icon->file(),
					'collections' 	=> [ Icon::COLLECTION ],
					'dashicons' 	=> $icon->dashicons(),
				]);
			}
		}
		return $manifest;
	}


	/**
	 * Maps dashicons slugs to WP SVG icons. (e.g. 'dashicons-admin-post' => 'core-admin/pin').
	 *
	 * @param string $dashName 'dashicons-*',
	 * @return the matched svg icon name or the original $dashName, or the icon map array
	 */
	public static function dash_to_svg_map(?string $dashName = null)
	{
		static $dashicon_map = null;

		if ( ! self::isSupported() ) return $dashName;

		$dashSearch = ($dashName && ! str_starts_with($dashName,'dashicons-'))
			? 'dashicons-'.$dashName : $dashName;

		// load the icon map.
		if ( ! is_array($dashicon_map) )
		{
			// missing or preferred icon map
			$dashicon_map  = apply_filters('iconlibrary_dashicons_map', array(
				'dashicons-plugins-checked'	=> 'core-admin/plugins',
				'dashicons-networking'		=> 'core-admin/sites',
				'dashicons-admin-network'	=> 'core-admin/key',
				'dashicons-share-alt'		=> 'core-admin/share',
				'dashicons-shortcode'		=> 'core-admin/code',
				'dashicons-rest-api'		=> 'core-admin/rss',
			));

			$wpmanifest = [];
			$manifest_path = ABSPATH . WPINC . '/assets/icon-library-manifest.php';
			if ( is_readable( $manifest_path ) ) {
				$wpmanifest = include $manifest_path;
			}

			foreach ([ self::manifest(), $wpmanifest ] as $manifest)
			{
				foreach ( $manifest as $slug => $data )
				{
					if ( empty( $data['dashicons'] ) || !is_array( $data['dashicons'] ) ) {
						continue;
					}

					foreach ( $data['dashicons'] as $mapped_dashicon )
					{
						if ( ! isset( $dashicon_map[ $mapped_dashicon ] ) ) {
							$icon_name = end($data['collections']) . '/' . $slug;
							$dashicon_map[ $mapped_dashicon ] = $icon_name;
						}
					}
				}
			}
		}

		return ($dashName) ? $dashicon_map[$dashSearch] ?? $dashName : $dashicon_map;
	}


	/**
	 * Does a svg icon exists for a dashicon
	 *
	 * @param string $dashName 'dashicons-*'
	 */
	public static function dash_to_svg_exists(string $dashName): bool
	{
		if ( ! self::isSupported() ) return false;
		return ( self::dash_to_svg_map($dashName) != $dashName );
	}


	/**
	 * Replaces dashicon classes on opening <span> tags with an inline SVG icon
	 * while keeping all other attributes (style, title, etc.) and inner content.
	 *
	 * @example dash_to_svg("<span class='dashicons dashicons-icon'>");
	 * 							=	<span class='svg-icons svg-icons-icon'><svg...>
	 *
	 * @see https://wordpress.github.io/gutenberg/?path=/story/icons-icon--library
	 *
	 * @param string $span_tag opening <span> tag containing dashicon.
	 * @param int $size icon size (20)
	 * @return string Updated span tag with svg icon
	 */
	public static function dash_to_svg( string $span_tag, int $size = 20 ): string
	{
		// only if supported (WP 7.2) and passing a dashicon span.
		if ( ! self::isSupported() || false === strpos( $span_tag, 'dashicons-' ) ) {
			return $span_tag;
		}

		// Match only the opening <span ...> tag so inner HTML and closing tags are untouched.
		return preg_replace_callback( '/<span\b[^>]*>/i', function ( array $matches ) use ( $size ): string
		{
			$opening_tag 	= $matches[0];
			$processor   	= new \WP_HTML_Tag_Processor( $opening_tag );

			if ( ! $processor->next_tag( 'span' ) ) return $opening_tag;

			$class_attr 	= $processor->get_attribute( 'class' );
			if ( ! is_string( $class_attr ) ) return $opening_tag;

			$icon_map = self::dash_to_svg_map();

			$classes      	= preg_split( '/\s+/', trim( $class_attr ) );
			$matched_icon 	= null;

			foreach ( $classes as $class ) {
				if ( isset( $icon_map[ $class ] ) ) {
					$matched_icon = $icon_map[ $class ];
					break;
				}
			}

			if ( null === $matched_icon ) return $opening_tag;

			$svg = self::get_icon( $matched_icon, [
				'size'  => $size,
				'class' => 'dash-to-svg',
			]);

			if ( empty($svg) ) return $opening_tag;

			// Strip dashicons classes, add svg-icons class while keeping style, title, id, data-*, and custom classes.
			$processor->remove_class( 'dashicons' );
			$processor->add_class( 'svg-icons' );
			foreach ( $classes as $class ) {
				if ( str_starts_with( $class, 'dashicons-' ) ) {
					$processor->remove_class( $class );
					$class = str_replace('dashicons-','svg-icons-',$class);
					$processor->add_class( $class );
				}
			}

			// Return the cleaned opening <span> tag followed immediately by the <svg>.
			return $processor->get_updated_html() . $svg;
		},$span_tag);
	}
}
