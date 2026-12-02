<?php
/**
 * Limetree Systems theme.
 * Velden staan in acf-json/ (ACF Pro of Secure Custom Fields), de homepage is opgebouwd uit flexible content "sections".
 */

define('LT_VERSION', '1.0.1');

add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
	register_nav_menus([
		'primary' => 'Hoofdmenu',
		'footer'  => 'Footermenu',
	]);
});

add_action('wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri() . '/assets';
	wp_enqueue_style('lt-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap', [], null);
	wp_enqueue_style('lt-main', "$uri/css/main.css", [], LT_VERSION);
	wp_enqueue_script('gsap', "$uri/js/gsap.min.js", [], '3.12.5', true);
	wp_enqueue_script('gsap-scrolltrigger', "$uri/js/ScrollTrigger.min.js", ['gsap'], '3.12.5', true);
	wp_enqueue_script('three', "$uri/js/three.min.js", [], 'r150', true);
	wp_enqueue_script('lt-app', "$uri/js/app.js", ['gsap-scrolltrigger', 'three'], LT_VERSION, true);
});

add_filter('wp_resource_hints', function ($urls, $type) {
	if ($type === 'preconnect') {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = ['href' => 'https://fonts.gstatic.com', 'crossorigin'];
	}
	return $urls;
}, 10, 2);

/* Projecten: eigen post type, de homepage kiest er twee uit. */
add_action('init', function () {
	register_post_type('project', [
		'label'        => 'Projecten',
		'labels'       => ['singular_name' => 'Project', 'add_new_item' => 'Nieuw project'],
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-portfolio',
		'supports'     => ['title', 'editor', 'thumbnail'],
		'show_in_rest' => true,
		'rewrite'      => ['slug' => 'projects'],
	]);
});

/* Algemene instellingen: e-mail, header knop, klantlogo's, footer. */
add_action('acf/init', function () {
	if (function_exists('acf_add_options_page')) {
		acf_add_options_page([
			'page_title' => 'Site instellingen',
			'menu_slug'  => 'site-instellingen',
			'icon_url'   => 'dashicons-admin-generic',
			'position'   => 59,
		]);
	}
});

/* De homepage wordt met velden gevuld, de editor is daar overbodig. */
add_action('admin_init', function () {
	$id = $_GET['post'] ?? $_POST['post_ID'] ?? 0;
	if ($id && (int) $id === (int) get_option('page_on_front')) {
		remove_post_type_support('page', 'editor');
	}
});

/* Tabs per sectie boven de flexible content in de editor. */
add_action('acf/input/admin_enqueue_scripts', function () {
	$uri = get_template_directory_uri() . '/assets/admin';
	wp_enqueue_style('lt-section-tabs', "$uri/section-tabs.css", [], LT_VERSION);
	wp_enqueue_script('lt-section-tabs', "$uri/section-tabs.js", ['acf-input'], LT_VERSION, true);
});

/* ---------- Helpers voor de templates ---------- */

function lt_option($name) {
	return function_exists('get_field') ? get_field($name, 'option') : null;
}

function lt_email() {
	return lt_option('email') ?: get_option('admin_email');
}

/* Contactpersonen uit de site instellingen; zonder personen het algemene e-mailadres. */
function lt_contacts() {
	$people = array_filter(lt_option('contacts') ?: [], fn($p) => !empty($p['email']));
	return $people ?: [['name' => '', 'email' => lt_email()]];
}

/* Britse spelling: de taalcode van de site op en-GB, ook voor Yoast. */
add_filter('language_attributes', fn($output) => preg_replace('/lang="[^"]*"/', 'lang="en-GB"', $output));
add_filter('wpseo_locale', fn() => 'en_GB');

function lt_svg($name) {
	$file = get_template_directory() . "/assets/svg/$name.svg";
	return is_readable($file) ? file_get_contents($file) : '';
}

/* Tekst met enters: elke regel wordt een <br>. */
function lt_lines($text) {
	return nl2br(esc_html(trim((string) $text)), false);
}

/* Textarea met één item per regel naar een array. */
function lt_list($text) {
	return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
}

/* Ankerlinks (#about) werken alleen op de homepage, elders verwijzen ze naar home. */
function lt_url($url) {
	return (str_starts_with((string) $url, '#') && !is_front_page()) ? home_url('/' . $url) : $url;
}

function lt_image($image, $size = 'large', $attr = []) {
	if (empty($image)) return '';
	$id = is_array($image) ? $image['ID'] : (int) $image;
	return wp_get_attachment_image($id, $size, false, $attr + ['loading' => 'lazy']); // alles onder de vouw lazy, de hero geeft zelf eager mee
}

function lt_bullet() {
	return '<svg viewBox="0 0 10 10" aria-hidden="true"><path d="M0 0h10v6.2L6.6 10H0z"/></svg>';
}

/**
 * Knop met het blad dat op hover invult.
 * $link is een ACF link veld (url, title, target). $variant: white, outline-white, secondary, of leeg.
 */
function lt_button($link, $variant = 'white', $icon = true, $extra_class = '', $style = '') {
	if (empty($link['url'])) return;
	$label = esc_html($link['title'] ?: $link['url']);
	$class = 'lt-btn' . ($variant ? " lt-btn--$variant" : '') . ($icon ? '' : ' lt-btn--no-icon') . ($extra_class ? " $extra_class" : '');
	$target = !empty($link['target']) ? ' target="' . esc_attr($link['target']) . '" rel="noopener"' : '';
	printf(
		'<a class="%s" href="%s"%s%s><span class="lt-btn__leaf" aria-hidden="true"><svg viewBox="0 0 100 100"><path d="M2 50C20 8 80 8 98 50 80 92 20 92 2 50Z"/></svg></span><span class="lt-btn__label"><span>%s</span><span aria-hidden="true">%s</span></span>%s</a>',
		esc_attr($class),
		esc_url(lt_url($link['url'])),
		$target,
		$style ? ' style="' . esc_attr($style) . '"' : '',
		$label,
		$label,
		$icon ? '<span class="lt-btn__icon" aria-hidden="true"><svg viewBox="0 0 16 16"><path d="M2.5 11H7l6.5-5"/></svg></span>' : ''
	);
}

/* Menu items als platte lijst, zodat de markup gelijk blijft aan het ontwerp. */
function lt_menu_items($location) {
	$locations = get_nav_menu_locations();
	if (empty($locations[$location])) return [];
	$items = wp_get_nav_menu_items($locations[$location]) ?: [];
	return array_filter($items, fn($i) => !$i->menu_item_parent);
}
