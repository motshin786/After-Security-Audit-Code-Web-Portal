<?php
update_option( 'wgl_licence_validated', [ 'purchase' => 'purchase', 'email' => 'email' ] );
// Class Theme Helper
require_once ( get_theme_file_path( '/core/class/theme-helper.php' ) );

// Class Walker comments
require_once ( get_theme_file_path( '/core/class/walker-comment.php' ) );

// Class Walker Mega Menu
require_once ( get_theme_file_path( '/core/class/walker-mega-menu.php' ) );

// Class Theme Cats Meta
require_once ( get_theme_file_path( '/core/class/theme-cat-meta.php' ) );

// Class Single Post
require_once ( get_theme_file_path( '/core/class/single-post.php' ) );

// Class Tinymce
require_once ( get_theme_file_path( '/core/class/tinymce-icon.php' ) );

// Class Theme Autoload
require_once ( get_theme_file_path( '/core/class/theme-autoload.php' ) );

// Class Theme Elementor Pro Support
if (class_exists('\ElementorPro\Modules\ThemeBuilder\Module')) {
    require_once(get_theme_file_path('/core/class/theme-elementor-pro-support.php'));
}

// Class Theme Dashboard
require_once ( get_theme_file_path( '/core/class/theme-panel.php' ) );

// Class Theme Verify
require_once ( get_theme_file_path( '/core/class/theme-verify.php' ) );

function zikzag_content_width() {
	if (! isset( $content_width )) {
		$content_width = 940;
	}
}
add_action( 'after_setup_theme', 'zikzag_content_width', 0 );

function zikzag_theme_slug_setup() {
	add_theme_support('title-tag');
}
add_action('after_setup_theme', 'zikzag_theme_slug_setup');

add_action('init', 'zikzag_page_init');
if (! function_exists('zikzag_page_init')) {
	function zikzag_page_init() {
		add_post_type_support('page', 'excerpt');
	}
}


add_action('admin_init', 'zikzag_elementor_dom');
if (!function_exists('zikzag_elementor_dom')) {
    function zikzag_elementor_dom()
    {
        if(!get_option('wgl_elementor_e_dom') && class_exists('\Elementor\Core\Experiments\Manager')){
            $new_option = \Elementor\Core\Experiments\Manager::STATE_INACTIVE;
			update_option('elementor_experiment-e_dom_optimization', $new_option);
            update_option('wgl_elementor_e_dom', 1);
        }
    }
}

if (! function_exists('zikzag_main_menu')) {
	function zikzag_main_menu ($location = '') {
		wp_nav_menu( [
			'theme_location'  => 'main_menu',
			'menu'  => $location,
			'container' => '',
			'container_class' => '',
			'after' => '',
			'link_before' => '<span>',
			'link_after' => '</span>',
			'walker' => new Zikzag_Mega_Menu_Waker()
		] );
	}
}

// return all sidebars
if (! function_exists('zikzag_get_all_sidebar')) {
	function zikzag_get_all_sidebar() {
		global $wp_registered_sidebars;
		$out = [];
		if (empty( $wp_registered_sidebars ) )
			return;
		 foreach ($wp_registered_sidebars as $sidebar_id => $sidebar) :
			$out[$sidebar_id] = $sidebar['name'];
		 endforeach;
		 return $out;
	}
}

if (! function_exists('zikzag_get_custom_menu')) {
	function zikzag_get_custom_menu() {
		$taxonomies = [];

		$menus = get_terms('nav_menu');
		foreach ($menus as $key => $value) {
			$taxonomies[$value->name] = $value->name;
		}
		return $taxonomies;
	}
}

function zikzag_get_attachment($attachment_id) {
	$attachment = get_post( $attachment_id );
	return [
		'alt' => get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true ),
		'caption' => $attachment->post_excerpt,
		'description' => $attachment->post_content,
		'href' => get_permalink( $attachment->ID ),
		'src' => $attachment->guid,
		'title' => $attachment->post_title
	];
}

if (! function_exists('zikzag_reorder_comment_fields')) {
	function zikzag_reorder_comment_fields($fields) {
		$new_fields = [];

		$myorder = [ 'author', 'email', 'url', 'comment' ];

		foreach ($myorder as $key) {
			$new_fields[ $key ] = isset($fields[ $key ]) ? $fields[ $key ] : '';
			unset( $fields[ $key ] );
		}

		if ($fields) {
			foreach ($fields as $key => $val) {
				$new_fields[ $key ] = $val;
			}
		}

		return $new_fields;
	}
}
add_filter('comment_form_fields', 'zikzag_reorder_comment_fields');

function zikzag_mce_buttons_2($buttons) {
	array_unshift( $buttons, 'styleselect' );
	return $buttons;
}
add_filter( 'mce_buttons_2', 'zikzag_mce_buttons_2' );

if (!function_exists('zikzag_header_enable')) {
    function zikzag_header_enable() {

        $header_switch = Zikzag_Theme_Helper::get_option('header_switch');
        $header_switch = is_null($header_switch) ? true : $header_switch;

        if(empty($header_switch)) return false;

        $id = !is_archive() ? get_queried_object_id() : 0;
        // Don't render header if in metabox set to hide it.
        if (
            class_exists('RWMB_Loader')
            && $id !== 0
            && rwmb_meta('mb_customize_header_layout') == 'hide'
        ) {
            return false;
        }

        //hide if 404 page
        $page_not_found = Zikzag_Theme_Helper::get_option('404_show_header');
        if (is_404() && !(bool) $page_not_found) return;

        return true;
    }
}

add_filter('zikzag_header_enable', 'zikzag_header_enable');

if (!function_exists('zikzag_page_title_enable')) {
    function zikzag_page_title_enable()
    {
        $id = !is_archive() ? get_queried_object_id() : 0;

        $output['mb_page_title_switch'] = '';
        if (is_404()) {
            $output['page_title_switch'] = Zikzag_Theme_Helper::get_option('404_page_title_switcher') ? 'on' : 'off';
        } else {
            $output['page_title_switch'] = Zikzag_Theme_Helper::get_option('page_title_switch') ? 'on' : 'off';
            if (class_exists('RWMB_Loader') && $id !== 0) {
                $output['mb_page_title_switch'] = rwmb_meta('mb_page_title_switch');
            }
        }

        $output['single'] = ['type' => '', 'layout' => ''];

        /**
         * Check the Post Type
         *
         * Aimed to prevent Page Title rendering for the following pages:
         *	- blog single type 3;
         *
         * @since 1.0.0
         */
        if (
            get_post_type($id) == 'post'
            && is_single()
        ) {
            $output['single']['type'] = 'post';
            $output['single']['layout'] = Zikzag_Theme_Helper::options_compare('single_type_layout', 'mb_post_layout_conditional', 'custom');
            if ($output['single']['layout'] === '3') {
                $output['page_title_switch'] = 'off';
            }
        }

        if (isset($output['mb_page_title_switch']) && $output['mb_page_title_switch'] == 'on') {
            $output['page_title_switch'] = 'on';
        }

        if (
            is_home()
            || is_front_page()
            || isset($output['mb_page_title_switch']) && $output['mb_page_title_switch'] == 'off'
        ) {
            $output['page_title_switch'] = 'off';
        }

        return $output;
    }
}

add_filter('zikzag_page_title_enable', 'zikzag_page_title_enable');

if (!function_exists('zikzag_footer_enable')) {
    function zikzag_footer_enable()
    {
        $output = [];
        $output['footer_switch'] = Zikzag_Theme_Helper::get_option('footer_switch');
        $output['copyright_switch'] = Zikzag_Theme_Helper::get_option('copyright_switch');

        if (class_exists('RWMB_Loader') && get_queried_object_id() !== 0) {
            $output['mb_footer_switch'] = rwmb_meta('mb_footer_switch');
            $output['mb_copyright_switch'] = rwmb_meta('mb_copyright_switch');

            if ($output['mb_footer_switch'] == 'on') {
                $output['footer_switch'] = true;
            } elseif ($output['mb_footer_switch'] == 'off') {
                $output['footer_switch'] = false;
            }

            if ($output['mb_copyright_switch'] == 'on') {
                $output['copyright_switch'] = true;
            } elseif ($output['mb_copyright_switch'] == 'off') {
                $output['copyright_switch'] = false;
            }
        }

        // Hide on 404 page
        $page_not_found = Zikzag_Theme_Helper::get_option('404_show_footer');
        if (is_404() && !$page_not_found) $output['footer_switch'] = $output['copyright_switch'] = false;

        return $output;
    }
}

add_filter('zikzag_footer_enable', 'zikzag_footer_enable');

add_action('zikzag_preloader', 'Zikzag_Theme_Helper::preloader');

if (!function_exists('zikzag_after_main_content')) {
    function zikzag_after_main_content()
    {
        global $zikzag_dynamic_css;

		$scroll_up = Zikzag_Theme_Helper::get_option('scroll_up');
		$scroll_up_text = Zikzag_Theme_Helper::get_option('scroll_up_text');

		if (is_page()) {
			$social_shares = Zikzag_Theme_Helper::get_option('show_soc_icon_page');

			if (class_exists( 'RWMB_Loader' ) && get_queried_object_id() !== 0) {
				$mb_social_shares = rwmb_meta('mb_customize_soc_shares');

				if ($mb_social_shares == 'on') {
					$social_shares = '1';
				} elseif ($mb_social_shares == 'off') {
					$social_shares = '';
				}
			}

			if (!empty($social_shares) && function_exists('wgl_theme_helper')) {
				echo wgl_theme_helper()->render_social_shares();
			}
		}

		if ($scroll_up) {
			echo '<div id="scroll_up"><span class="scroll_up-arrow"></span>',
				'<span class="scroll_up-text">',$scroll_up_text ? $scroll_up_text : esc_html__('BACK TO TOP','zikzag'),'</span>',
			'</div>';
		}

		if (isset($zikzag_dynamic_css['style']) && ! empty($zikzag_dynamic_css['style'])) {
			echo '<span id="zikzag-footer-inline-css" class="dynamic_styles-footer">',
				Zikzag_Theme_Helper::render_html($zikzag_dynamic_css['style']),
			'</span>';
		}
    }
}

add_action('zikzag_after_main_content', 'zikzag_after_main_content');

function zikzag_tiny_mce_before_init( $settings) {

	$settings['theme_advanced_blockformats'] = 'p,h1,h2,h3,h4';
	$header_font_color = Zikzag_Theme_Helper::get_option('header-font')['color'];
	$theme_color = Zikzag_Theme_Helper::get_option('theme-primary-color');

	$style_formats = [
		[
			'title' => esc_html__('Dropcap', 'zikzag'),
			'items' => [
				[
					'title' => esc_html__('Primary style', 'zikzag'),
					'inline' => 'span',
					'classes' => 'dropcap-bg',
				], [
					'title' => esc_html__('Secondary style', 'zikzag'),
					'inline' => 'span',
					'classes' => 'dropcap-bg secondary',
				],
			],
		],
		[
			'title' => esc_html__('Highlighter', 'zikzag'),
			'items' => [
				[
					'title' => esc_html__('Primary color', 'zikzag'),
					'inline' => 'span',
					'classes' => 'highlighter',
				], [
					'title' => esc_html__('Secondary color', 'zikzag'),
					'inline' => 'span',
					'classes' => 'highlighter secondary',
				],
			],
		],
		[
			'title' => esc_html__('Font Weight', 'zikzag'),
			'items' => [
				[
					'title' => esc_html__('Default', 'zikzag'),
					'inline' => 'span',
					'styles' => [ 'font-weight' => 'inherit' ],
				], [
					'title' => esc_html__('Lightest (100)', 'zikzag'),
					'inline' => 'span',
					'styles' => [ 'font-weight' => '100' ],
				], [
					'title' => esc_html__('Lighter (200)', 'zikzag'),
					'inline' => 'span',
					'styles' => [ 'font-weight' => '200' ],
				], [
					'title' => esc_html__('Light (300)', 'zikzag'),
					'inline' => 'span',
					'styles' => [ 'font-weight' => '300' ],
				], [
					'title' => esc_html__('Normal (400)', 'zikzag'),
					'inline' => 'span',
					'styles' => [ 'font-weight' => '400' ],
				], [
					'title' => esc_html__('Medium (500)', 'zikzag'),
					'inline' => 'span',
					'styles' => [ 'font-weight' => '500' ],
				], [
					'title' => esc_html__('Semi-Bold (600)', 'zikzag'),
					'inline' => 'span',
					'styles' => [ 'font-weight' => '600' ],
				], [
					'title' => esc_html__('Bold (700)', 'zikzag'),
					'inline' => 'span',
					'styles' => [ 'font-weight' => '700' ],
				], [
					'title' => esc_html__('Bolder (800)', 'zikzag'),
					'inline' => 'span',
					'styles' => [ 'font-weight' => '800' ],
				], [
					'title' => esc_html__('Extra Bold (900)', 'zikzag'),
					'inline' => 'span',
					'styles' => [ 'font-weight' => '900' ],
				],
			]
		],
		[
			'title' => esc_html__('List Style', 'zikzag'),
			'items' => [
				[
					'title' => esc_html__('Dot, primary color', 'zikzag'),
					'selector' => 'ul',
					'classes' => 'zikzag_dot',
				], [
					'title' => esc_html__('Dot, secondary color', 'zikzag'),
					'selector' => 'ul',
					'classes' => 'zikzag_dot secondary',
				], [
					'title' => esc_html__('Check, primary color', 'zikzag'),
					'selector' => 'ul',
					'classes' => 'zikzag_check',
				], [
					'title' => esc_html__('Check, secondary color', 'zikzag'),
					'selector' => 'ul',
					'classes' => 'zikzag_check secondary',
				], [
					'title' => esc_html__('Plus, primary color', 'zikzag'),
					'selector' => 'ul',
					'classes' => 'zikzag_plus',
				], [
					'title' => esc_html__('Plus, secondary color', 'zikzag'),
					'selector' => 'ul',
					'classes' => 'zikzag_plus secondary',
				], [
					'title' => esc_html__('Hyphen, primary color', 'zikzag'),
					'selector' => 'ul',
					'classes' => 'zikzag_hyphen',
				], [
					'title' => esc_html__('Hyphen, secondary color', 'zikzag'),
					'selector' => 'ul',
					'classes' => 'zikzag_hyphen secondary',
				], [
					'title' => esc_html__('Arrow Top, primary color', 'zikzag'),
					'selector' => 'ul',
					'classes' => 'zikzag_arrow-top',
				], [
					'title' => esc_html__('Arrow Top, secondary color', 'zikzag'),
					'selector' => 'ul',
					'classes' => 'zikzag_arrow-top secondary',
				], [
					'title' => esc_html__('Arrow Bottom, primary color', 'zikzag'),
					'selector' => 'ul',
					'classes' => 'zikzag_arrow-bottom',
				], [
					'title' => esc_html__('Arrow Bottom, secondary color', 'zikzag'),
					'selector' => 'ul',
					'classes' => 'zikzag_arrow-bottom secondary',
				], [
					'title' => esc_html__('No List Style', 'zikzag'),
					'selector' => 'ul',
					'classes' => 'no-list-style',
				],
			]
		],
	];

	$settings['style_formats'] = str_replace( '"', "'", json_encode( $style_formats ) );
	$settings['extended_valid_elements'] = 'span[*],a[*],i[*]';
	return $settings;
}
add_filter( 'tiny_mce_before_init', 'zikzag_tiny_mce_before_init' );

function zikzag_theme_add_editor_styles() {
	add_editor_style( 'css/font-awesome.min.css' );
}
add_action( 'current_screen', 'zikzag_theme_add_editor_styles' );

function zikzag_categories_postcount_filter($variable)
{
	if (strpos($variable,'</a> (')) {
		$variable = str_replace('</a> (', '<span class="post_count">(', $variable);
		$variable = str_replace('</a>&nbsp;(', '<span class="post_count">', $variable);
		$variable = str_replace(')', ')</span></a>', $variable);
	} else {
		$variable = str_replace('</a> <span class="count">(', '<span class="post_count">', $variable);
		$variable = str_replace(')', '</span></a>', $variable);
	}

	$pattern1 = '/cat-item-\d+/';
	preg_match_all( $pattern1, $variable,$matches );
	if (isset($matches[0])) {
		foreach ($matches[0] as $value) {
			$int = (int) str_replace('cat-item-', '', $value);
			$icon_image_id = get_term_meta ( $int, 'category-icon-image-id', true );
			if (! empty($icon_image_id)) {
				$icon_image = wp_get_attachment_image_src ( $icon_image_id, 'full' );
				$icon_image_alt = get_post_meta($icon_image_id, '_wp_attachment_image_alt', true);
				$replacement = '$1<img class="cats_item-image" src="'. esc_url($icon_image[0]) .'" alt="'.(! empty($icon_image_alt) ? esc_attr($icon_image_alt) : '').'"/>';
				$pattern = '/(cat-item-'.$int.'+.*?><a.*?>)/';
				$variable = preg_replace( $pattern, $replacement, $variable );
			}
		}
	}

	return $variable;
}
add_filter('wp_list_categories', 'zikzag_categories_postcount_filter');

function zikzag_render_archive_widgets($link_html, $url, $text, $format, $before, $after)
{
	$text = wptexturize($text);
	$url  = esc_url($url);

	if ('link' == $format) {
		$link_html = "\t<link rel='archives' title='" . esc_attr($text) . "' href='$url' />\n";
	} elseif ('option' == $format) {
		$link_html = "\t<option value='$url'>$before $text $after</option>\n";
	} elseif ('html' == $format) {

		$after = str_replace('(', '', $after);
		$after = str_replace(' ', '', $after);
		$after = str_replace('&nbsp;', '', $after);
		$after = str_replace(')', '', $after);

		$after = ! empty($after) ? " <span class='post_count'>".esc_html($after)."</span> " : "";

		$link_html = "<li>" . esc_html($before) . "<a href='" . esc_url($url) . "'>" . esc_html($text) . $after . "</a></li>";
	} else { // custom
		$link_html = "\t$before<a href='$url'>$text</a>$after\n";
	}

	return $link_html;
}
add_filter( 'get_archives_link', 'zikzag_render_archive_widgets', 10, 6 );

// Add image size
if (function_exists( 'add_image_size' )) {
	add_image_size( 'zikzag-990-840',  990, 840, true  );
	add_image_size( 'zikzag-440-440',  440, 440, true  );
	add_image_size( 'zikzag-180-180',  180, 180, true  );
	add_image_size( 'zikzag-120-120',  120, 120, true  );
}

// Include Woocommerce init if plugin is active
if (class_exists( 'WooCommerce' )) {
	require_once( get_theme_file_path ( '/woocommerce/woocommerce-init.php' ) );
}

add_filter('zikzag_enqueue_shortcode_css', 'zikzag_render_css');
function zikzag_render_css($styles) {
	global $zikzag_dynamic_css;
	if (! isset($zikzag_dynamic_css['style'])) {
		$zikzag_dynamic_css = [];
		$zikzag_dynamic_css['style'] = $styles;
	} else {
		$zikzag_dynamic_css['style'] .= $styles;
	}
}

/**
* Add a pingback url auto-discovery header for single posts, pages, or attachments.
*/
function zikzag_pingback_header() {
	if ( is_singular() && pings_open() ) {
		echo '<link rel="pingback" href="', esc_url( get_bloginfo( 'pingback_url' ) ), '">';
	}
}
add_action( 'wp_head', 'zikzag_pingback_header' );

add_filter( 'wpcf7_autop_or_not', '__return_false');

function news_init()
{
	// set up product labels
	$labels = array(
	'name' => 'News',
	'singular_name' => 'News',
	'add_new' => 'Add New News',
	'add_new_item' => 'Add New News',
	'edit_item' => 'Edit News',
	'new_item' => 'New News',
	'all_items' => 'All News',
	'view_item' => 'View News',
	'search_items' => 'Search News',
	'not_found' =>  'No News Found',
	'not_found_in_trash' => 'No News found in Trash',
	'parent_item_colon' => '',
	'menu_name' => 'News',
	);

	// register post type
	$args = array(
	'labels' => $labels,
	'public' => true,
	'has_archive' => true,
	'show_ui' => true,
	'capability_type' => 'post',
	'hierarchical' => false,
	'rewrite' => array('slug' => 'news'),
	'query_var' => true,
	'menu_icon' => 'dashicons-calendar-alt',
	'supports' => array(
	'title',
	'editor',
	'excerpt',
	'trackbacks',
	'custom-fields',
	'comments',
	'revisions',
	'thumbnail',
	'author',
	'page-attributes'
	)
	);
	register_post_type( 'news', $args );

	// register taxonomy
	register_taxonomy('news_category', 'news', array('hierarchical' => true, 'label' => 'News Category', 'query_var' => true, 'rewrite' => array( 'slug' => 'news-category' )));
}
add_action( 'init', 'news_init' );


function events_init()
{
	// set up product labels
	$labels = array(
	'name' => 'Events',
	'singular_name' => 'Events',
	'add_new' => 'Add New Events',
	'add_new_item' => 'Add New Events',
	'edit_item' => 'Edit Events',
	'new_item' => 'New Events',
	'all_items' => 'All Events',
	'view_item' => 'View Events',
	'search_items' => 'Search Events',
	'not_found' =>  'No Events Found',
	'not_found_in_trash' => 'No Events found in Trash',
	'parent_item_colon' => '',
	'menu_name' => 'Events',
	);

	// register post type
	$args = array(
	'labels' => $labels,
	'public' => true,
	'has_archive' => true,
	'show_ui' => true,
	'capability_type' => 'post',
	'hierarchical' => false,
	'rewrite' => array('slug' => 'events'),
	'query_var' => true,
	'menu_icon' => 'dashicons-calendar-alt',
	'supports' => array(
	'title',
	'editor',
	'excerpt',
	'trackbacks',
	'custom-fields',
	'comments',
	'revisions',
	'thumbnail',
	'author',
	'page-attributes'
	)
	);
	register_post_type( 'events', $args );
	

	// register taxonomy
	register_taxonomy('events_category', 'events', array('hierarchical' => true, 'label' => 'Events Category', 'query_var' => true, 'rewrite' => array( 'slug' => 'events-category' )));
}
add_action( 'init', 'events_init' );


function press_init()
{
	// set up product labels
	$labels = array(
	'name' => 'Press Release',
	'singular_name' => 'Press Release',
	'add_new' => 'Add New Press Release',
	'add_new_item' => 'Add New Press Release',
	'edit_item' => 'Edit Press Release',
	'new_item' => 'New Press Release',
	'all_items' => 'All Press Release',
	'view_item' => 'View Press Release',
	'search_items' => 'Search Press Release',
	'not_found' =>  'No Press Release Found',
	'not_found_in_trash' => 'No Press Release found in Trash',
	'parent_item_colon' => '',
	'menu_name' => 'Press Release',
	);

	// register post type
	$args = array(
	'labels' => $labels,
	'public' => true,
	'has_archive' => true,
	'show_ui' => true,
	'capability_type' => 'post',
	'hierarchical' => false,
	'rewrite' => array('slug' => 'press'),
	'query_var' => true,
	'menu_icon' => 'dashicons-image-rotate-right',
	'supports' => array(
	'title',
	'editor',
	'excerpt',
	'trackbacks',
	'custom-fields',
	'comments',
	'revisions',
	'thumbnail',
	'author',
	'page-attributes'
	)
	);
	register_post_type( 'press', $args );

	// register taxonomy
	register_taxonomy('press_category', 'press', array('hierarchical' => true, 'label' => 'Press Category', 'query_var' => true, 'rewrite' => array( 'slug' => 'press-category' )));
}
add_action( 'init', 'press_init' );

/*

function framework_init()
{
	// set up product labels
	$labels = array(
	'name' => 'Framework',
	'singular_name' => 'Framework',
	'add_new' => 'Add New Framework',
	'add_new_item' => 'Add New Framework',
	'edit_item' => 'Edit Framework',
	'new_item' => 'New Framework',
	'all_items' => 'All Framework',
	'view_item' => 'View Framework',
	'search_items' => 'Search Framework',
	'not_found' =>  'No Framework Found',
	'not_found_in_trash' => 'No Framework found in Trash',
	'parent_item_colon' => '',
	'menu_name' => 'Framework',
	);

	// register post type
	$args = array(
	'labels' => $labels,
	'public' => true,
	'has_archive' => true,
	'show_ui' => true,
	'capability_type' => 'post',
	'hierarchical' => false,
	'rewrite' => array('slug' => 'framework'),
	'query_var' => true,
	'menu_icon' => 'dashicons-randomize',
	'supports' => array(
	'title',
	'editor',
	'excerpt',
	'trackbacks',
	'custom-fields',
	'comments',
	'revisions',
	'thumbnail',
	'author',
	'page-attributes'
	)
	);
	register_post_type( 'framework', $args );


	// register taxonomy
	register_taxonomy('framework_category', 'framework', array('hierarchical' => true, 'label' => 'Framework Category', 'query_var' => true, 'rewrite' => array( 'slug' => 'framework-category' )));
}
add_action( 'init', 'framework_init' );

function standards_init()
{
	// set up Standard labels
	$labels = array(
	'name' => 'Standards',
	'singular_name' => 'standards',
	'add_new' => 'Add New Standards',
	'add_new_item' => 'Add New Standards',
	'edit_item' => 'Edit Standards',
	'new_item' => 'New Standards',
	'all_items' => 'All Standards',
	'view_item' => 'View Standards',
	'search_items' => 'Search Standards',
	'not_found' =>  'No Standards Found',
	'not_found_in_trash' => 'No Standards found in Trash',
	'parent_item_colon' => '',
	'menu_name' => 'Standards',
	);

	// register post type
	$args = array(
	'labels' => $labels,
	'public' => true,
	'has_archive' => true,
	'show_ui' => true,
	'capability_type' => 'post',
	'hierarchical' => false,
	'rewrite' => array('slug' => 'standards'),
	'query_var' => true,
	'menu_icon' => 'dashicons-admin-generic',
	'supports' => array(
	'title',
	'editor',
	'excerpt',
	'trackbacks',
	'custom-fields',
	'comments',
	'revisions',
	'thumbnail',
	'author',
	'page-attributes'
	)
	);
	register_post_type( 'standards', $args );

	// register taxonomy
	register_taxonomy('standards_category', 'standards', array('hierarchical' => true, 'label' => 'Standards Category', 'query_var' => true, 'rewrite' => array( 'slug' => 'standards-category' )));
}
add_action( 'init', 'standards_init' );

// End Standards Custom Post Type





// National Urban Innovation Stack Custom Post Type
function nuis_init()
{
	
	$labels = array(
	'name' => 'National Urban Innovation Stack',
	'singular_name' => 'National Urban Innovation Stack',
	'add_new' => 'Add New National Urban Innovation Stack',
	'add_new_item' => 'Add New National Urban Innovation Stack',
	'edit_item' => 'Edit National Urban Innovation Stack',
	'new_item' => 'New National Urban Innovation Stack',
	'all_items' => 'All National Urban Innovation Stack',
	'view_item' => 'View National Urban Innovation Stack',
	'search_items' => 'Search National Urban Innovation Stack',
	'not_found' =>  'No National Urban Innovation Stack Found',
	'not_found_in_trash' => 'No National Urban Innovation Stack found in Trash',
	'parent_item_colon' => '',
	'menu_name' => 'National Urban Innovation Stack',
	);

	// register post type
	$args = array(
	'labels' => $labels,
	'public' => true,
	'has_archive' => true,
	'show_ui' => true,
	'capability_type' => 'post',
	'hierarchical' => false,
	'rewrite' => array('slug' => 'nuis'),
	'query_var' => true,
	'menu_icon' => 'dashicons-randomize',
	'supports' => array(
	'title',
	'editor',
	'excerpt',
	'trackbacks',
	'custom-fields',
	'comments',
	'revisions',
	'thumbnail',
	'author',
	'page-attributes'
	)
	);
	register_post_type( 'nuis', $args );

	// register taxonomy
	register_taxonomy('nuis_category', 'nuis', array('hierarchical' => true, 'label' => 'National Urban Innovation Stack Category', 'query_var' => true, 'rewrite' => array( 'slug' => 'nuis-category' )));
}
add_action( 'init', 'nuis_init' );


// End National Urban Innovation Stack Custom Post Type


// National Urban Learning Platform Custom Post Type
function nulp_init()
{
	// set up National Urban Learning Platform labels
	$labels = array(
	'name' => 'National Urban Learning Platform',
	'singular_name' => 'National Urban Learning Platform',
	'add_new' => 'Add New National Urban Learning Platform',
	'add_new_item' => 'Add New National Urban Learning Platform',
	'edit_item' => 'Edit National Urban Learning Platform',
	'new_item' => 'New National Urban Learning Platform',
	'all_items' => 'All National Urban Learning Platform',
	'view_item' => 'View National Urban Learning Platform',
	'search_items' => 'Search National Urban Learning Platform',
	'not_found' =>  'No National Urban Learning Platform Found',
	'not_found_in_trash' => 'No National Urban Learning Platform found in Trash',
	'parent_item_colon' => '',
	'menu_name' => 'National Urban Learning Platform',
	);

	// register post type
	$args = array(
	'labels' => $labels,
	'public' => true,
	'has_archive' => true,
	'show_ui' => true,
	'capability_type' => 'post',
	'hierarchical' => false,
	'rewrite' => array('slug' => 'nulp'),
	'query_var' => true,
	'menu_icon' => 'dashicons-image-filter',
	'supports' => array(
	'title',
	'editor',
	'excerpt',
	'trackbacks',
	'custom-fields',
	'comments',
	'revisions',
	'thumbnail',
	'author',
	'page-attributes'
	)
	);
	register_post_type( 'nulp', $args );

	// register taxonomy
	register_taxonomy('nulp_category', 'nulp', array('hierarchical' => true, 'label' => 'National Urban Learning Platform Category', 'query_var' => true, 'rewrite' => array( 'slug' => 'nulp-category' )));
}
add_action( 'init', 'nulp_init' );

// End National Urban Learning Platform Custom Post Type
// India Urban Data Exchange Custom Post Type
function nde_init()
{
	// set up product labels
	$labels = array(
	'name' => 'India Urban Data Exchange',
	'singular_name' => 'India Urban Data Exchange',
	'add_new' => 'Add New India Urban Data Exchange',
	'add_new_item' => 'Add New India Urban Data Exchange',
	'edit_item' => 'Edit India Urban Data Exchange',
	'new_item' => 'New India Urban Data Exchange',
	'all_items' => 'All India Urban Data Exchange',
	'view_item' => 'View Product',
	'search_items' => 'Search India Urban Data Exchange',
	'not_found' =>  'No India Urban Data Exchange Found',
	'not_found_in_trash' => 'No India Urban Data Exchange found in Trash',
	'parent_item_colon' => '',
	'menu_name' => 'India Urban Data Exchange',
	);

	// register post type
	$args = array(
	'labels' => $labels,
	'public' => true,
	'has_archive' => true,
	'show_ui' => true,
	'capability_type' => 'post',
	'hierarchical' => false,
	'rewrite' => array('slug' => 'nde'),
	'query_var' => true,
	'menu_icon' => 'dashicons-admin-site-alt3',
	'supports' => array(
	'title',
	'editor',
	'excerpt',
	'trackbacks',
	'custom-fields',
	'comments',
	'revisions',
	'thumbnail',
	'author',
	'page-attributes'
	)
	);
	register_post_type( 'nde', $args );

	// register taxonomy
	register_taxonomy('nde_category', 'nde', array('hierarchical' => true, 'label' => 'India Urban Data Exchange Category', 'query_var' => true, 'rewrite' => array( 'slug' => 'nde-category' )));
}
add_action( 'init', 'nde_init' );

// end India Urban Data Exchange post type




// National Urban Governance Platform Custom Post Type
function nugp_init()
{
	// set up nugp labels
	$labels = array(
	'name' => 'National Urban Governance Platform',
	'singular_name' => 'National Urban Governance Platform',
	'add_new' => 'Add New National Urban Governance Platform',
	'add_new_item' => 'Add New National Urban Governance Platform',
	'edit_item' => 'Edit National Urban Governance Platform',
	'new_item' => 'New National Urban Governance Platform',
	'all_items' => 'All National Urban Governance Platform',
	'view_item' => 'View National Urban Governance Platform',
	'search_items' => 'Search National Urban Governance Platform',
	'not_found' =>  'No National Urban Governance Platform Found',
	'not_found_in_trash' => 'No National Urban Governance Platform found in Trash',
	'parent_item_colon' => '',
	'menu_name' => 'National Urban Governance Platform',
	);

	// register post type
	$args = array(
	'labels' => $labels,
	'public' => true,
	'has_archive' => true,
	'show_ui' => true,
	'capability_type' => 'post',
	'hierarchical' => false,
	'rewrite' => array('slug' => 'nugp'),
	'query_var' => true,
	'menu_icon' => 'dashicons-networking',
	'supports' => array(
	'title',
	'editor',
	'excerpt',
	'trackbacks',
	'custom-fields',
	'comments',
	'revisions',
	'thumbnail',
	'author',
	'page-attributes'
	)
	);
	register_post_type( 'nugp', $args );

	// register taxonomy
	register_taxonomy('nugp_category', 'nugp', array('hierarchical' => true, 'label' => 'National Urban Governance Platform Category', 'query_var' => true, 'rewrite' => array( 'slug' => 'nugp-category' )));
}
add_action( 'init', 'nugp_init' );



// Platforms Custom Post Type
function platforms_init()
{
	// set up Standard labels
	$labels = array(
	'name' => 'Platforms',
	'singular_name' => 'Platforms',
	'add_new' => 'Add New Platforms',
	'add_new_item' => 'Add New Platforms',
	'edit_item' => 'Edit Platforms',
	'new_item' => 'New Platforms',
	'all_items' => 'All Platforms',
	'view_item' => 'View Platforms',
	'search_items' => 'Search Platforms',
	'not_found' =>  'No Platforms Found',
	'not_found_in_trash' => 'No Platforms found in Trash',
	'parent_item_colon' => '',
	'menu_name' => 'Platforms',
	);

	// register post type
	$args = array(
	'labels' => $labels,
	'public' => true,
	'has_archive' => true,
	'show_ui' => true,
	'capability_type' => 'post',
	'hierarchical' => false,
	'rewrite' => array('slug' => 'platforms'),
	'query_var' => true,
	'menu_icon' => 'dashicons-plugins-checked',
	'supports' => array(
	'title',
	'editor',
	'excerpt',
	'trackbacks',
	'custom-fields',
	'comments',
	'revisions',
	'thumbnail',
	'author',
	'page-attributes'
	)
	);
	register_post_type( 'platforms', $args );

	// register taxonomy
	register_taxonomy('platforms_category', 'platforms', array('hierarchical' => true, 'label' => 'Platforms Category', 'query_var' => true, 'rewrite' => array( 'slug' => 'platforms-category' )));
}
add_action( 'init', 'platforms_init' );  */



function replace_howdy( $wp_admin_bar ) {
   $my_account=$wp_admin_bar->get_node('my-account');
   $newtitle = str_replace( 'Howdy,', 'Logged in as', $my_account->title );                
   $wp_admin_bar->add_node( array(
 'id' => 'my-account',
       'title' => $newtitle,
   ) );
}
add_filter( 'admin_bar_menu', 'replace_howdy',25 );


function wpc_elementor_shortcode_new($atts)
{ 
$args=array('post_type' =>'news','orderby' => 'date',  'order' => 'DESC', 'paged' =>'5', 'posts_per_page' => '-1','post_status'=>'publish');
query_posts( $args );
?>
<div class="view-content" style="padding: 0;">
<div class="item-list">
<ul style="margin-left: 20px; padding: 20px;list-style-type: disc !important;color: #FFF">
<marquee behavior="scroll" direction="up" scrollamount="2"	onmouseover="this.stop();" 	onmouseout="this.start();" id="marquee1">
<?php while ( have_posts() ) : the_post(); 
//$documents_url= get_post_meta($post->ID,'external_link',true);
$documents_url= get_field('external_link',get_the_ID());
//print_r($documents_url);
?>  
<li class="views-row views-row-1 views-row-odd views-row-first" style="list-style-type: disc !important;color: #FFF">
<a href="<?php echo $documents_url['url']; ?>" target="_blank" class="ext-link-ajax">&#8594; &nbsp;<?php echo the_title(); ?></a></li>
<?php endwhile;?>	
</marquee>
</ul></div> </div>
<div class="view-footer">
<div class="more-link">
<a title="Play"   onClick="document.getElementById('marquee1').start();" style="cursor: pointer;">Play</a>
<a title="Pause"  onClick="document.getElementById('marquee1').stop();" style="cursor: pointer;">Pause</a>
<a title="More news" href="<?php echo site_url();?>/news/">More News..</a></div> </div>
<?php }
add_shortcode( 'my_elementor_php_output_news', 'wpc_elementor_shortcode_new');


function wpc_elementor_shortcode_new1($atts)
{ 
$args = array(
'post_type' => 'events',
'posts_per_page' =>'-1'
);
$the_query = new WP_Query( $args );
?>
<div class="view-content">
<div class="item-list">
<ul>
<marquee behavior="scroll" direction="up" scrollamount="2"	onmouseover="this.stop();" 	onmouseout="this.start();" id="marquee2">
<?php if ( $the_query->have_posts() ) : while ( $the_query->have_posts() ) : 	$the_query->the_post(); ?>			
<li class="views-row views-row-1 views-row-odd views-row-first">
<a href="#" class="ext-link-ajax"><?php the_title(); ?></a></li>
<?php endwhile; wp_reset_postdata();endif; ?>	

</marquee>
</ul></div> </div>
<div class="view-footer">
<div class="more-link">

<a title="Play"  onClick="document.getElementById('marquee2').start();" style="cursor: pointer;">Play</a>
<a title="Pause" onClick="document.getElementById('marquee2').stop();" style="cursor: pointer;">Pause</a>
<a title="More news" href="<?php echo site_url();?>/upcoming-events/">More Events..</a></div> </div>
<?php
}
add_shortcode( 'my_elementor_php_output_events', 'wpc_elementor_shortcode_new1');

function wpc_elementor_shortcode_Presence($atts)
{ ?>

<style>

/* The Modal (background) */
.modal {
display: none; /* Hidden by default */
position: fixed; /* Stay in place */
z-index: 1; /* Sit on top */
padding-top: 125px; /* Location of the box */
left: 0;
top: 0;
width: 100%; /* Full width */
height: 100%; /* Full height */
overflow: auto; /* Enable scroll if needed */
background-color: rgb(0,0,0); /* Fallback color */
background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
z-index: 999999;
}

/* Modal Content */
.modal-content {
position: relative;
background-color: #fefefe;
margin: auto;
padding: 0;
border: 1px solid #888;
width: 80%;
box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2),0 6px 20px 0 rgba(0,0,0,0.19);
-webkit-animation-name: animatetop;
-webkit-animation-duration: 0.4s;
animation-name: animatetop;
animation-duration: 0.4s
}

/* Add Animation */
@-webkit-keyframes animatetop {
from {
top: -300px;
opacity: 0
}
to {
top: 0;
opacity: 1
}
}

@keyframes animatetop {
from {
top: -300px;
opacity: 0
}
to {
top: 0;
opacity: 1
}
}

/* The Close Button */
.close {
color: #000;
float: right;
font-size: 28px;
font-weight: bold;
}

.close:hover,
.close:focus {
color: #000 !important;
text-decoration: none;
cursor: pointer;
}

.modal-header {
padding: 2px 16px;
background-color: #5cb85c;
color: white;
text-align: center;
}

.modal-body {
padding: 2px 16px;
}

.modal-footer {
padding: 2px 16px;
background-color: #5cb85c;
color: white;
}

#myBtn {
background-color: #fff;
color: #154360;
}

#myBtn:hover {
	background-color: #fff;
	color: #154360;
}

</style>

<button id="myBtn">Know More</button>

<!-- The Modal -->
<div id="myModal" class="modal">

	<!-- Modal content -->
	<div class="modal-content">
		<div class="modal-header">
			<span class="close">&times;</span>
			
		</div>
		<div class="modal-body">
			<h4 style="text-align: center;">Status of NUDM Implementation in the States/ UTs</h4>
			<p><img src="<?php echo site_url();?>/wp-content/uploads/2024/02/Status_of_NUDM_Implementation_in_the_States_UTs2-1700x2048.png"></p>
		</div>
		<div class="modal-footer">
		
		</div>
	</div>

</div>
<script>
	// Get the modal
	var modal = document.getElementById("myModal");

	// Get the button that opens the modal
	var btn = document.getElementById("myBtn");

	// Get the <span> element that closes the modal
	var span = document.getElementsByClassName("close")[0];

	// When the user clicks the button, open the modal
	btn.onclick = function() {
		modal.style.display = "block";
	}

	// When the user clicks on <span> (x), close the modal
	span.onclick = function() {
		modal.style.display = "none";
	}

	// When the user clicks anywhere outside of the modal, close it
	window.onclick = function(event) {
		if (event.target == modal) {
			modal.style.display = "none";
		}
	}
</script>

<?php }
add_shortcode( 'my_elementor_php_output_Presence', 'wpc_elementor_shortcode_Presence');


function wpc_elementor_shortcode_Published_standards($atts)
{ ?>


 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.1/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.1/assets/owl.theme.default.min.css">
<link rel="stylesheet" href="style.css">
<style>
	.carousel-wrap {
		width: 1000px;
		margin: auto;
		position: relative;
	}
	.owl-carousel .owl-nav{
		overflow: hidden;
		height: 0px;
	}

	.owl-theme .owl-dots .owl-dot.active span,
	.owl-theme .owl-dots .owl-dot:hover span {
		background: #2caae1;
	}


	.owl-carousel .item {
		text-align: center;
	}
	.owl-carousel .nav-btn{
		height: 47px;
		position: absolute;
		width: 26px;
		cursor: pointer;
		top: 100px !important;
	}

	.owl-carousel .owl-prev.disabled,
	.owl-carousel .owl-next.disabled{
		pointer-events: none;
		opacity: 0.2;
	}

	.owl-carousel .prev-slide{
		background: url(nav-icon.png) no-repeat scroll 0 0;
		left: -33px;
	}
	.owl-carousel .next-slide{
		background: url(nav-icon.png) no-repeat scroll -24px 0px;
		right: -33px;
	}
	.owl-carousel .prev-slide:hover{
		background-position: 0px -53px;
	}
	.owl-carousel .next-slide:hover{
		background-position: -24px -53px;
	}

	span.img-text {
		text-decoration: none;
		outline: none;
		transition: all 0.4s ease;
		-webkit-transition: all 0.4s ease;
		-moz-transition: all 0.4s ease;
		-o-transition: all 0.4s ease;
		cursor: pointer;
		width: 100%;
		font-size: 23px;
		display: block;
		text-transform: capitalize;
	}
	span.img-text:hover {
		color: #2caae1;
	}
	
	
	
	
	.section_padding {
		padding: 35px 0;
	}
	.section_heading {
		margin-bottom: 30px;
	}
	.section_heading h2 {
		color: #222;
		font-size: 40px;
		font-weight: 700;
		margin-bottom: 25px;
		line-height: 30px;
		text-transform: uppercase;
	}
	.section_heading h2 span {
		color: orangered;
	}
	.section_heading p {
		font-size: 16px;
		margin: 10px 0 5px;
	}
	.single-blog {
		transition: all 0.30s ease 0s;
	}
	.single-blog:hover {
		transform: translateY(-10px);
	}
	.single-blog .post-img {
		position: relative;
	}
	.single-blog .post-img img {
		max-width: 100%;
		height: auto;
	}
	.single-blog .post-img:after {
		content: "";
		position: absolute;
		width: 100%;
		height: 100%;
		top: 0;
		left: 0;
		opacity: 0;
		background: rgba(255, 69, 0, 0.6);
		transition: all 0.30s ease 0s;
	}
	.single-blog:hover .post-img:after {
		opacity: 1;
	}
	.single-blog .single_blog {
		border-top: none;
		padding: 25px 20px 25px;
		background: #fff;
		position: relative;
	}
	.single-blog .post-title {
		margin: 0 0 15px 0px;
		font-size: 20px;
		color: #333;
		display: inline-block;
		text-transform: capitalize;
		transition: all 0.3s ease 0s;
	}
	.single-blog .blog-text {
		font-size: 15px;
		line-height: 23px;
		margin: 7px 0 10px;
	}
	.icon-area {
		list-style: none;
		font-size: 14px;
		padding: 0;
	}
	.icon-area>li {
		display: inline-block;
		margin-right: 5px;
		color: #555;
		font-style: italic;
	}
	.icon-area>li i {
		color: orangered;
		margin-right: 5px;
		font-size: 14px;
	}
	.btn-area a {
		background: linear-gradient(to right, #ff512f, #f09819);
		font-size: 14px;
		letter-spacing: 0.5px;
		padding: 11px 22px;
		margin: 10px 0px 10px;
		border: none;
		font-weight: 500;
		color: #fff;
		text-transform: capitalize;
		transition: all 0.2s ease-in-out 0s;
	}

</style>


 <!-- START blog -->
<section id="blog_area" class="section_padding">
	<div class="container">

		<div class="row">
			<div class="col-md-12">
				<div class="blog_slider_area owl-carousel">
				
				
					<div class="box-area">
						<div class="single-blog">
							<div class="post-img">
								<img src="<?php echo site_url();?>/wp-content/uploads/2023/09/351494426_618425370351709_1070182356645439690_n-300x200.jpg" alt=""/>
							</div>
							<div class="single_blog">
								<a href="#">
									<h3 class="post-title">Web Design Agency</h3></a>
								
								<div class="btn-area">
									<a href="#" class="btn btn-default main_btn">read more</a>
								</div>
							</div>
						</div>
					</div>

<div class="box-area">
	<div class="single-blog">
		<div class="post-img">
			<img src="<?php echo site_url();?>/wp-content/uploads/2023/09/351494426_618425370351709_1070182356645439690_n-300x200.jpg" alt=""/>
		</div>
		<div class="single_blog">
			<a href="#">
				<h3 class="post-title">Web Design Agency</h3></a>

			<div class="btn-area">
				<a href="#" class="btn btn-default main_btn">read more</a>
			</div>
		</div>
	</div>
</div>

<div class="box-area">
	<div class="single-blog">
		<div class="post-img">
			<img src="<?php echo site_url();?>/wp-content/uploads/2023/09/351494426_618425370351709_1070182356645439690_n-300x200.jpg" alt=""/>
		</div>
		<div class="single_blog">
			<a href="#">
				<h3 class="post-title">Web Design Agency</h3></a>

			<div class="btn-area">
				<a href="#" class="btn btn-default main_btn">read more</a>
			</div>
		</div>
	</div>
</div>

<div class="box-area">
	<div class="single-blog">
		<div class="post-img">
			<img src="<?php echo site_url();?>/wp-content/uploads/2023/09/351494426_618425370351709_1070182356645439690_n-300x200.jpg" alt=""/>
		</div>
		<div class="single_blog">
			<a href="#">
				<h3 class="post-title">Web Design Agency</h3></a>

			<div class="btn-area">
				<a href="#" class="btn btn-default main_btn">read more</a>
			</div>
		</div>
	</div>
</div>
<div class="box-area">
	<div class="single-blog">
		<div class="post-img">
			<img src="<?php echo site_url();?>/wp-content/uploads/2023/09/351494426_618425370351709_1070182356645439690_n-300x200.jpg" alt=""/>
		</div>
		<div class="single_blog">
			<a href="#">
				<h3 class="post-title">Web Design Agency</h3></a>

			<div class="btn-area">
				<a href="#" class="btn btn-default main_btn">read more</a>
			</div>
		</div>
	</div>
</div>

<div class="box-area">
	<div class="single-blog">
		<div class="post-img">
			<img src="<?php echo site_url();?>/wp-content/uploads/2023/09/351494426_618425370351709_1070182356645439690_n-300x200.jpg" alt=""/>
		</div>
		<div class="single_blog">
			<a href="#">
				<h3 class="post-title">Web Design Agency</h3></a>

			<div class="btn-area">
				<a href="#" class="btn btn-default main_btn">read more</a>
			</div>
		</div>
	</div>
</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- END blog -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"> </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.1/owl.carousel.min.js"> </script>
<script>
	$(".blog_slider_area").owlCarousel({
		autoplay: true,
		slideSpeed:1000,
		items : 4,
		loop: true,
		nav:true,
		margin: 30,
		dots: true,
		responsive:{
			320:{
				items:1
			},
			767:{
				items:2
			},
			600:{
				items:2
			},
			1000:{
				items:3
			}
		}

	});
</script>

<?php }
add_shortcode( 'my_elementor_php_output_published_standards', 'wpc_elementor_shortcode_Published_standards');
// Platforms Custom Post Type
function gallery_init()
{
	// set up Standard labels
	$labels = array(
	'name' => 'Gallery',
	'singular_name' => 'Gallery',
	'add_new' => 'Add New Gallery',
	'add_new_item' => 'Add New Gallery',
	'edit_item' => 'Edit Gallery',
	'new_item' => 'New Gallery',
	'all_items' => 'All Gallery',
	'view_item' => 'View Gallery',
	'search_items' => 'Search Gallery',
	'not_found' =>  'No Gallery Found',
	'not_found_in_trash' => 'No Gallery found in Trash',
	'parent_item_colon' => '',
	'menu_name' => 'Gallery',
	);

	// register post type
	$args = array(
	'labels' => $labels,
	'public' => true,
	'has_archive' => true,
	'show_ui' => true,
	'capability_type' => 'post',
	'hierarchical' => false,
	'rewrite' => array('slug' => 'galleries'),
	'query_var' => true,
	'menu_icon' => 'dashicons-format-gallery',
	'supports' => array(
	'title',
	'editor',
	'excerpt',
	'trackbacks',
	'custom-fields',
	'comments',
	'revisions',
	'thumbnail',
	'author',
	'page-attributes'
	)
	);
	register_post_type( 'galleries', $args );
	// register taxonomy
	register_taxonomy('project_gallery_category', 'gallery', array('hierarchical' => true, 'label' => 'Gallery Category', 'query_var' => true, 'rewrite' => array( 'slug' => 'project-gallery-category' )));
}

add_action( 'init', 'gallery_init' );

function wpc_elementor_shortcode_Project_gallery($atts)
{ ?>
<style>
.mklight ul {width: 100%; display: contents;padding: 0; margin: 0;position: relative;list-style-type: none;}
.mklight ul li {margin: 10px; border: 1px solid #ddd; border-radius: 5px; background-color: #2C84CA; width: 18%;float: left;}
.example-image.new {width: 100%;height: 150px;}
.mkcaptions {color: #fff;padding: 5px;margin: 0px 0px 0 0px;line-height: 30px;}
.lb-data .lb-details {width: 100% !important;float: left;text-align: left;line-height: 1.1em;}
.lb-data .lb-caption {font-size: 20px !important;font-weight: 700;line-height: 1em;}
.lb-caption p {font-size: 20px !important;font-weight: 700;line-height: 1em;}
</style>
<link rel="stylesheet" href="<?php bloginfo('template_url');?>/gallerynew/css/lightbox.min.css">
 
<section>
<div class="mklight">
<ul>
<?php 
$args = array( 'post_type' => 'galleries', 'posts_per_page' =>-1 );
$loop = new WP_Query( $args );
while ( $loop->have_posts() ) : $loop->the_post();
$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID));
?>
<li> <a class="example-image-link" href="<?php echo $feat_image ; ?>" data-lightbox="example-set" data-title="<?php echo the_content() ;?>."><img class="example-image new" src="<?php echo $feat_image ; ?>" alt="<?php echo the_title(); ?>"/><p class="mkcaptions"><?php echo the_title(); ;?></p></a></li>  
<?php  endwhile; wp_reset_query(); ?>
</ul>
</div>
</section>
<script src="<?php bloginfo('template_url');?>/gallerynew/js/lightbox-plus-jquery.min.js"></script>
<?php }
add_shortcode( 'my_elementor_php_output_project_gallery', 'wpc_elementor_shortcode_Project_gallery');


function resource_init()
{
	// set up product labels
	$labels = array(
	'name' => 'Resource Documents',
	'singular_name' => 'Resource Documents',
	'add_new' => 'Add New Resource Documents',
	'add_new_item' => 'Add New Resource Documents',
	'edit_item' => 'Edit Resource Documents',
	'new_item' => 'New Resource Documents',
	'all_items' => 'All Resource Documents',
	'view_item' => 'View Resource Documents',
	'search_items' => 'Search Resource Documents',
	'not_found' =>  'No Resource Documents Found',
	'not_found_in_trash' => 'No Resource Documents found in Trash',
	'parent_item_colon' => '',
	'menu_name' => 'Resource Documents',
	);

	// register post type
	$args = array(
	'labels' => $labels,
	'public' => true,
	'has_archive' => true,
	'show_ui' => true,
	'capability_type' => 'post',
	'hierarchical' => false,
	'rewrite' => array('slug' => 'resource'),
	'query_var' => true,
	'menu_icon' => 'dashicons-calendar-alt',
	'supports' => array(
	'title',
	'editor',
	'excerpt',
	'trackbacks',
	'custom-fields',
	'comments',
	'revisions',
	'thumbnail',
	'author',
	'page-attributes'
	)
	);
	register_post_type( 'resource', $args );
	

	// register taxonomy
	register_taxonomy('resource_category', 'resource', array('hierarchical' => true, 'label' => 'Resource Category', 'query_var' => true, 'rewrite' => array( 'slug' => 'resource-category' )));
}
add_action( 'init', 'resource_init' ); 


add_filter( 'safe_svg_optimizer_enabled', '__return_true' );


function wpc_elementor_shortcode_map($atts)
{ ?>
<style>
      #chartdiv {
      width: 70%;
      height: 500px;
    }
    #sidebar {
      width: 30%;
      height: 500px;
      padding: 20px;
      background-color: #f4f4f4;
      box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
      overflow-y: auto;
    }
    .bar {
      height: 20px;
      margin-bottom: 10px;
      color: orange;
      padding-left: 5px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .bar-segment {
      height: 100%;
      flex-grow: 1;
      border-right: 1px solid white;
    }
    .full-bar {
      background-color: green !important;
    }
    .dashboard-bar {
      background-color: violet !important;
    }
    .bar-container {
      display: flex;
      align-items: center;
      margin-bottom: 10px;
    }
    .label {
      width: 150px;
      font-weight: bold;
      margin-right: 15px;
      text-align: right;
      white-space: nowrap;
      overflow: hidden;
    }
    #legend {
      display: flex;
      flex-direction: column;
      padding: 10px;
      margin-top: 20px;
      background-color: #f4f4f4;
      width: 100%;
    }
    .legend-item {
      display: flex;
      align-items: center;
      margin-bottom: 5px;
    }
    .legend-color {
      width: 20px;
      height: 20px;
      margin-right: 8px;
    }
    
    /* New CSS to hide the amCharts attribution text */
    .amcharts-attribution {
      display: none !important;
    }
    #stateName{font-size: 25px;}
  </style>


<div style="display: flex; height: 500px;">
  <div id="chartdiv"></div>
  <div id="sidebar">
    <h3 id="stateName">State Data</h3>
    <div id="stateBars"></div>
    
    <!-- Legend for the chart -->
    <div id="legend">
      <div class="legend-item">
        <div class="legend-color" style="background-color: lightgrey;"></div> 
        <span>0 - 4% (MOU)</span>
      </div>
      <div class="legend-item">
        <div class="legend-color" style="background-color: red;"></div> 
        <span>5 - 9% (Enablement Segment 1)</span>
      </div>
      <div class="legend-item">
        <div class="legend-color" style="background-color: orange;"></div> 
        <span>10 - 14% (Enablement Segment 2)</span>
      </div>
      <div class="legend-item">
        <div class="legend-color" style="background-color: yellow;"></div> 
        <span>15 - 19% (Implementation Segment 3)</span>
      </div>
      <div class="legend-item">
        <div class="legend-color" style="background-color: green;"></div> 
        <span>20% and above (MOU)</span>
      </div>
      <div class="legend-item">
        <div class="legend-color" style="background-color: violet;"></div> 
        <span>Dashboard</span>
      </div>
    </div>
  </div>
</div>

<script src="https://www.amcharts.com/lib/4/core.js"></script>
<script src="https://www.amcharts.com/lib/4/maps.js"></script>
<script src="https://www.amcharts.com/lib/4/geodata/india2019High.js"></script>
<script src="https://www.amcharts.com/lib/4/themes/animated.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
  // Function to display bars with labels
  function displayBars(bars) {
    $("#stateBars").empty(); // Clear existing bars

    // Get the maximum value from the bars for scaling
    var maxBarValue = Math.max(...bars.map(bar => bar.value));
    var scaleFactor = 5; // Increase this value to make bars wider

    bars.forEach(function(bar, i) {
      // Calculate width based on the scaling factor
      var barWidth = (bar.value / maxBarValue) * 200; // Adjusted for visual clarity

      var $barContainer = $('<div class="bar-container"></div>');
      var $label = $('<div class="label">' + bar.label + '</div>');

      var $bar = $('<div class="bar" style="width:0;"></div>'); // Start with width 0 for animation

      if (i === 1 || i === 2) { // Enablement and Implementation
        $bar.empty(); // Clear the text to split it into segments

        var partitionWidth = barWidth / 4; // Divide into 4 parts
        for (var j = 1; j <= 4; j++) {
          var segmentValue = (bar.value >= j * 5) ? j * 5 : 0;
          var segmentColor = (j === 1 ? 'red' : j === 2 ? 'orange' : j === 3 ? 'yellow' : 'violet');
          var $segment = $('<div class="bar-segment" style="width:' + partitionWidth + 'px; background-color:' + segmentColor + ';"></div>');
          $bar.append($segment);
        }
      } else if (i === 0) { // MOU
        $bar.css('background-color', 'green'); // MOU color
      } else { // Dashboard
        $bar.css('background-color', 'violet'); // Dashboard color
      }

      $barContainer.append($label).append($bar);
      $("#stateBars").append($barContainer);
      $bar.animate({ width: barWidth + 'px' }, 1000); // Animation duration is 1000ms
    });
  }

  var defaultBars = [
    { label: "MOU", value: 20 },          // MOU
    { label: "Enablement", value: 20 },   // Enablement
    { label: "Implementation", value: 20 }, // Implementation
    { label: "Dashboard", value: 20 }     // Dashboard
  ];

  displayBars(defaultBars);

  // Initialize amCharts with theme
  am4core.useTheme(am4themes_animated);
  var chart = am4core.create("chartdiv", am4maps.MapChart);
  chart.pan = false; // Disable dragging

  chart.geodata = am4geodata_india2019High;
  var polygonSeries = chart.series.push(new am4maps.MapPolygonSeries());
  polygonSeries.useGeodata = true;

  // Map appearance and data
  var polygonTemplate = polygonSeries.mapPolygons.template;
  polygonTemplate.tooltipText = "{name}: [bold]{value}[/]";
  polygonTemplate.fill = am4core.color("#87CEEB"); // Light sky blue for map

  // Series data for each state
  polygonSeries.data = [
    { id: "IN-AP",  value: 100, parts: { MOU: 50, Enablement: 10, Implementation: 10, Dashboard: 30 } },
    { id: "IN-Ar", value: 5, parts: { MOU: 2, Enablement: 1, Implementation: 1, Dashboard: 1 } },
    { id: "IN-AS", value: 100, parts: { MOU: 50, Enablement: 10, Implementation: 10, Dashboard: 30 } },
    { id: "IN-BR", value: 30, parts: { MOU: 12, Enablement: 8, Implementation: 5, Dashboard: 5 } },
    { id: "IN-CH", value: 25, parts: { MOU: 10, Enablement: 5, Implementation: 5, Dashboard: 5 } },
    { id: "IN-CT", value: 15, parts: { MOU: 5, Enablement: 3, Implementation: 4, Dashboard: 3 } },
    { id: "IN-DL", value: 50, parts: { MOU: 20, Enablement: 10, Implementation: 10, Dashboard: 10 } },
    { id: "IN-GA", value: 10, parts: { MOU: 4, Enablement: 2, Implementation: 2, Dashboard: 2 } },
    { id: "IN-GJ", value: 45, parts: { MOU: 18, Enablement: 10, Implementation: 10, Dashboard: 7 } },
    { id: "IN-HR", value: 35, parts: { MOU: 14, Enablement: 9, Implementation: 6, Dashboard: 6 } },
    { id: "IN-JH", value: 15, parts: { MOU: 5, Enablement: 3, Implementation: 4, Dashboard: 3 } },
    { id: "IN-KA", value: 28, parts: { MOU: 11, Enablement: 7, Implementation: 5, Dashboard: 5 } },
    { id: "IN-KL", value: 22, parts: { MOU: 9, Enablement: 5, Implementation: 4, Dashboard: 4 } },
    { id: "IN-MH", value: 33, parts: { MOU: 13, Enablement: 8, Implementation: 6, Dashboard: 6 } },
    { id: "IN-MN", value: 18, parts: { MOU: 7, Enablement: 4, Implementation: 3, Dashboard: 4 } },
    { id: "IN-OR", value: 27, parts: { MOU: 11, Enablement: 7, Implementation: 5, Dashboard: 4 } },
    { id: "IN-PB", value: 38, parts: { MOU: 15, Enablement: 9, Implementation: 8, Dashboard: 6 } },
    { id: "IN-RJ", value: 30, parts: { MOU: 12, Enablement: 8, Implementation: 5, Dashboard: 5 } },
    { id: "IN-TG", value: 19, parts: { MOU: 8, Enablement: 5, Implementation: 3, Dashboard: 3 } },
    { id: "IN-UP", value: 25, parts: { MOU: 10, Enablement: 5, Implementation: 5, Dashboard: 5 } },
    { id: "IN-WB", value: 32, parts: { MOU: 14, Enablement: 8, Implementation: 6, Dashboard: 4 } }
  ];

  // Set hover and click events
  polygonTemplate.events.on("hit", function(ev) {
    var dataItem = ev.target.dataItem;
    var stateData = dataItem.dataContext;
    $("#stateName").text(stateData.name + " Data");
    
    // Get parts data to display bars
    var bars = [];
    for (var key in stateData.parts) {
      bars.push({ label: key, value: stateData.parts[key] });
    }
    
    displayBars(bars);
  });
});

</script>
<?php }
add_shortcode( 'my_elementor_php_output_map', 'wpc_elementor_shortcode_map');





function external_domain_init()
{
	// set up product labels
	$labels = array(
	'name' => 'External Domain',
	'singular_name' => 'External Domain',
	'add_new' => 'Add New External Domain',
	'add_new_item' => 'Add New External Domain',
	'edit_item' => 'Edit External Domain',
	'new_item' => 'New External Domain',
	'all_items' => 'All External Domain',
	'view_item' => 'View External Domain',
	'search_items' => 'Search External Domain',
	'not_found' =>  'No External Domain',
	'not_found_in_trash' => 'No External Domain found in Trash',
	'parent_item_colon' => '',
	'menu_name' => 'External Domain',
	);

	// register post type
	$args = array(
	'labels' => $labels,
	'public' => true,
	'has_archive' => true,
	'show_ui' => true,
	'capability_type' => 'post',
	'hierarchical' => false,
	'rewrite' => array('slug' => 'extranal_domain'),
	'query_var' => true,
	'menu_icon' => 'dashicons-printer',
	'supports' => array(
	'title',
	'editor',
	'excerpt',
	'trackbacks',
	'custom-fields',
	'comments',
	'revisions',
	'thumbnail',
	'author',
	'page-attributes'
	)
	);
	register_post_type( 'extranal_domain', $args );
	

	// register taxonomy
	register_taxonomy('extranal_domain_category', 'extranal_domain', array('hierarchical' => true, 'label' => 'Extranal Domain Category', 'query_var' => true, 'rewrite' => array( 'slug' => 'extranal-domain-category' )));
}
add_action( 'init', 'external_domain_init' ); 


/**
* ************* security audit code*******************
*/


remove_action( 'rest_api_init', 'rest_send_cors_headers' );
add_action('rest_api_init', function () {
    remove_filter('rest_pre_serve_request', 'rest_send_cors_headers');
}, 100);




add_action('login_init', function () {

    $dynamic_value = 'WP_TEST_' . wp_generate_uuid4();

    setcookie(
        'wordpress_test_cookie',
        $dynamic_value,
        0,
        COOKIEPATH,
        COOKIE_DOMAIN,
        is_ssl(),
        true
    );
});
add_action('wp_login', function () {

    $dynamic_value = 'WP_TEST_' . bin2hex(random_bytes(16));

    setcookie(
        'wordpress_test_cookie',
        $dynamic_value,
        time() + 300,
        COOKIEPATH,
        COOKIE_DOMAIN,
        is_ssl(),
        true
    );
});



add_action('wp_logout', function () {
    setcookie(
        'wordpress_test_cookie',
        '',
        time() - 3600,
        COOKIEPATH,
        COOKIE_DOMAIN
    );
});




add_action('template_redirect', function () {

    if (!is_user_logged_in()) return;

    if (function_exists('wpas_is_ticket_page') && wpas_is_ticket_page()) {
        if (!current_user_can('administrator')) {
            wp_logout();
            wp_die('Session expired. Please login again.');
        }
    }
});

add_filter('login_message', function ($message) {
    if (!empty($_GET['session']) && $_GET['session'] === 'already-in-use') {
        return '<div class="notice notice-error" style="padding:14px;margin-bottom:15px;font-weight:bold;text-align:center;">
            ⚠️ Session is already in use on another device.
        </div>';
    }
    return $message;
});




add_action('send_headers', function () {
    header('X-Frame-Options: SAMEORIGIN');
});



remove_action('wp_head', 'wp_generator');

// Remove X-Powered-By header
add_action('init', function () {
    header_remove('X-Powered-By');
});




add_filter('wp_session_cookie_samesite', function () {
    return 'Lax';
});






/**
* *clickjacking code
*/

add_action('send_headers', function () {
    header('X-Frame-Options: SAMEORIGIN');
});


/**
* *****end
*/


/**
* *****Username and Password Enumeratio
*/




add_filter( 'authenticate', 'custom_login_error_messages', 30, 3 );

function custom_login_error_messages( $user, $username, $password ) {

    // Both username & password blank
    if ( empty( $username ) && empty( $password ) ) {
        return new WP_Error(
            'empty_username_password',
            __( 'Please enter username and password.' )
        );
    }

    // Username blank
    if ( empty( $username ) ) {
        return new WP_Error(
            'empty_username',
            __( 'Please enter the username.' )
        );
    }

    // Password blank
    if ( empty( $password ) ) {
        return new WP_Error(
            'empty_password',
            __( 'Please enter valid password.' )
        );
    }

    // Check if username/email exists
    $user_by_login = get_user_by( 'login', $username );
    $user_by_email = get_user_by( 'email', $username );

    $user_obj = $user_by_login ? $user_by_login : $user_by_email;

    // Username does not exist
    if ( ! $user_obj ) {
        return new WP_Error(
            'invalid_username',
            __( 'Incorrect username or Password.' )
        );
    }
    // Password incorrect
    if ( ! wp_check_password( $password, $user_obj->user_pass, $user_obj->ID ) ) {
        return new WP_Error(
            'invalid_password',
            __( 'Incorrect username or Password.' )
        );
    }

    // All good → login allowed
    return $user;
}




/* --------------------------------------------------
   1️⃣ Disable Cache on Login + Admin Pages
-------------------------------------------------- */

function secure_no_cache_headers() {

    if ( is_user_logged_in() || strpos($_SERVER['REQUEST_URI'], 'wp-login.php') !== false ) {
        
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: private, no-store, no-cache, must-revalidate");
        header("Pragma: no-cache");
        header("Expires: 0");
    }
}
add_action('send_headers', 'secure_no_cache_headers');


/* --------------------------------------------------
   2️⃣ Clear Login Form Completely (Back/Refresh Safe)
-------------------------------------------------- */

function secure_clear_login_form() {
?>
<script>
document.addEventListener("DOMContentLoaded", function() {

    var form = document.getElementById("loginform");
    if(form){

        form.setAttribute("autocomplete", "off");

        // Only clear text & password fields
        var inputs = form.querySelectorAll("input[type='text'], input[type='password'], input[type='email']");
        
        inputs.forEach(function(input){
            input.value = "";
            input.setAttribute("autocomplete", "new-password");
        });
    }
});

// Back button fix
window.addEventListener("pageshow", function(event) {
    if (event.persisted) {
        var inputs = document.querySelectorAll("#loginform input[type='text'], #loginform input[type='password'], #loginform input[type='email']");
        
        inputs.forEach(function(input){
            input.value = "";
        });
    }
});
</script>
<?php
}
add_action('login_footer', 'secure_clear_login_form');



/* --------------------------------------------------
   3️⃣ Safe Logout Redirect
-------------------------------------------------- */

function secure_logout_redirect() {
    wp_safe_redirect(home_url());
    exit();
}
add_action('wp_logout', 'secure_logout_redirect');








add_filter('wp_is_application_passwords_available', '__return_false');
add_filter('wp_is_application_passwords_available_for_user', '__return_false');



