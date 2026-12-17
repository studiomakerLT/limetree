<?php
/**
 * Limetree Systems theme.
 * Velden staan in acf-json/ (ACF Pro of Secure Custom Fields), de homepage is opgebouwd uit flexible content "sections".
 */

define('LT_VERSION', '1.0.15');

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
	wp_enqueue_style('lt-main', "$uri/css/main.css", [], filemtime(get_template_directory() . '/assets/css/main.css'));
	wp_enqueue_script('gsap', "$uri/js/gsap.min.js", [], '3.12.5', true);
	wp_enqueue_script('gsap-scrolltrigger', "$uri/js/ScrollTrigger.min.js", ['gsap'], '3.12.5', true);
	wp_enqueue_script('three', "$uri/js/three.min.js", [], 'r150', true);
	wp_enqueue_script('lt-app', "$uri/js/app.js", ['gsap-scrolltrigger', 'three'], filemtime(get_template_directory() . '/assets/js/app.js'), true);
	wp_enqueue_script('lt-pages', "$uri/js/pages.js", [], filemtime(get_template_directory() . '/assets/js/pages.js'), true);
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
		'public'       => false, // geen eigen projectpagina, de homepage toont de kaarten
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-portfolio',
		'supports'     => ['title', 'thumbnail'], // geen teksteditor: de tekst staat in de velden
	]);
});

/* Team: elke persoon is een eigen item met foto, functie en tekst; de volgorde stel je in met "Volgorde". */
add_action('init', function () {
	register_post_type('lt_team', [
		'label'               => 'Team',
		'labels'              => ['singular_name' => 'Persoon', 'add_new' => 'Persoon toevoegen', 'add_new_item' => 'Nieuwe persoon', 'edit_item' => 'Persoon bewerken', 'title_placeholder' => 'Naam'],
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => false,
		'menu_icon'           => 'dashicons-groups',
		'menu_position'       => 21,
		'supports'            => ['title', 'page-attributes'],
		'exclude_from_search' => true,
	]);
});
add_filter('enter_title_here', fn($t, $post) => $post->post_type === 'lt_team' ? 'Naam' : $t, 10, 2);
add_filter('manage_lt_team_posts_columns', function () {
	return ['cb' => '<input type="checkbox">', 'lt_avatar' => '', 'title' => 'Naam', 'lt_role' => 'Functie', 'lt_group' => 'Hoort bij', 'lt_order' => 'Volgorde'];
});
add_action('manage_lt_team_posts_custom_column', function ($col, $id) {
	if ($col === 'lt_avatar') echo wp_get_attachment_image((int) get_post_meta($id, 'avatar', true), [48, 48], false, ['style' => 'border-radius:50%;width:48px;height:48px;object-fit:cover']);
	if ($col === 'lt_role') echo esc_html(get_post_meta($id, 'role', true));
	if ($col === 'lt_group') echo get_post_meta($id, 'group', true) === 'advisory' ? 'Adviesraad (RMS)' : 'Limetree team';
	if ($col === 'lt_order') echo (int) get_post_field('menu_order', $id);
}, 10, 2);
add_action('pre_get_posts', function ($q) {
	if (is_admin() && $q->is_main_query() && $q->get('post_type') === 'lt_team' && !$q->get('orderby')) {
		$q->set('orderby', 'menu_order title'); $q->set('order', 'ASC');
	}
});
add_action('admin_head', function () {
	if (get_current_screen()->post_type === 'lt_team') echo '<style>.column-lt_avatar{width:64px}.column-lt_order{width:90px}</style>';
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

/* Pagina's worden met velden gevuld, zoals Projecten: geen blokeditor en geen tekstvak,
   de velden staan direct onder de titel over de volle breedte. */
add_filter('use_block_editor_for_post_type', fn($use, $type) => $type === 'page' ? false : $use, 10, 2);
add_action('init', function () { remove_post_type_support('page', 'editor'); }, 20);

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
	wp_enqueue_script('lt-section-tabs', "$uri/section-tabs.js", ['acf-input', 'jquery-ui-sortable'], LT_VERSION, true);
});

/* ---------- Helpers voor de templates ---------- */

/* Kaarten voor de projectslider uit project-posts (CPT Projecten). */
function lt_project_cards($projects) {
	$cards = [];
	foreach ((array) $projects as $project) {
		$photos = get_field('photos', $project) ?: [];
		if (!$photos && ($thumb = get_post_thumbnail_id($project))) $photos = [$thumb];
		$cards[] = [
			'title'   => get_the_title($project),
			'client'  => get_field('client', $project),
			'logo'    => get_field('client_logo', $project),
			'tag'     => '',
			'text'    => get_field('summary', $project),
			'bullets' => get_field('bullets', $project),
			'note'    => get_field('note', $project),
			'button'  => get_field('button', $project),
			'photos'  => $photos,
		];
	}
	return $cards;
}


function lt_option($name) {
	return function_exists('get_field') ? get_field($name, 'option') : null;
}

function lt_email() {
	return lt_option('email') ?: get_option('admin_email');
}

/* Mensen uit Team (menu links). $group: limetree of advisory; zonder groep iedereen. */
function lt_team($group = null) {
	$posts = get_posts(['post_type' => 'lt_team', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC', 'post_status' => 'publish']);
	$rows = [];
	foreach ($posts as $p) {
		$m = fn($k) => get_post_meta($p->ID, $k, true);
		$rows[] = [
			'name' => $p->post_title, 'group' => $m('group') ?: 'limetree', 'role' => $m('role'), 'email' => $m('email'),
			'avatar' => (int) $m('avatar'), 'portrait' => (int) $m('portrait'), 'pills' => $m('pills'), 'bio' => $m('bio'),
		];
	}
	if ($group) $rows = array_values(array_filter($rows, fn($r) => $r['group'] === $group));
	return $rows;
}

function lt_first_name($name) {
	return explode(' ', trim((string) $name))[0];
}

/* Contactpersonen: het Limetree team met een e-mailadres; zonder personen het algemene e-mailadres. */
function lt_contacts() {
	$people = array_filter(lt_team('limetree'), fn($p) => !empty($p['email']));
	return $people ?: [['name' => '', 'email' => lt_email()]];
}

/* "Mail us"-kaart (FAQ): avatar, naam, rol en e-mailadres per persoon, zoals op Contact. */
function lt_mail_card() {
	echo '<div class="lt-cdirect__people lt-cut-card-static"><span>Mail us</span>';
	foreach (lt_contacts() as $p) {
		echo '<div class="lt-cdirect__person"><div class="lt-cdirect__who">' . (!empty($p['avatar']) ? lt_image($p['avatar'], 'medium', []) : '') . '</div><div class="lt-cdirect__text">';
		if (!empty($p['name'])) echo '<a class="lt-cdirect__name" href="mailto:' . esc_attr($p['email']) . '">' . esc_html('Mail ' . lt_first_name($p['name'])) . '</a>';
		if (!empty($p['role'])) echo '<span>' . esc_html($p['role']) . '</span>';
		echo '<a href="mailto:' . esc_attr($p['email']) . '">' . esc_html($p['email']) . '</a></div></div>';
	}
	echo '</div>';
}

/* Pasfoto's van het Limetree team (FAQ). */
function lt_team_avatars() {
	return array_values(array_filter(array_map(fn($p) => $p['avatar'] ?? 0, lt_team('limetree'))));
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
/* Afsluiter: waarde van de sectie op de pagina, of de standaard uit Site instellingen als die leeg is. */
function lt_cta($name) {
	$v = get_sub_field($name);
	return $v ?: lt_option('cta_' . $name);
}

function lt_url($url) {
	if (!str_starts_with((string) $url, '#') || is_front_page()) return $url;
	// Op een pagina met secties blijft een anker op die pagina als het blok daar staat, anders gaat het naar de homepage.
	static $ids = null;
	if ($ids === null) {
		$ids = [];
		$map = ['cta' => 'contact', 'team_cards' => 'team', 'faq_page' => 'faq', 'proof' => 'proof', 'scope_tabs' => 'scope', 'rfq' => 'rfq'];
		foreach ((function_exists('get_field') && is_page() ? get_field('page_sections') : null) ?: [] as $row) {
			if (isset($map[$row['acf_fc_layout']])) $ids[] = $map[$row['acf_fc_layout']];
		}
	}
	return in_array(ltrim($url, '#'), $ids, true) ? $url : home_url('/' . $url);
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

/* Achtergrondkleur per sectie voor pagina's: de hoek van de volgende sectie krijgt deze kleur. */
function lt_section_bg($layout, $variant = '') {
	if (in_array($layout, ['page_intro', 'og_hero'], true)) return 'var(--lt-sage-dark)';
	if ($layout === 'proof') return 'var(--lt-mist)';
	if ($layout === 'rfq') return 'var(--lt-sage)';
	if ($layout === 'figures') return 'var(--lt-sage-dark)';
	if ($layout === 'cta' || ($layout === 'visit' && $variant === 'dark')) return 'var(--lt-forest)';
	if (in_array($layout, ['team_cards', 'advisory', 'service_cards'], true)) return 'var(--lt-mist)';
	return 'var(--lt-white)';
}

/* Geen WordPress-adminbalk op de site, ook niet als je ingelogd bent (de header staat anders deels eronder). */
add_filter('show_admin_bar', '__return_false');

/* SVG-uploads in de mediabibliotheek, alleen voor beheerders. Scripts en event-handlers worden bij het uploaden uit het bestand gehaald. */
add_filter('upload_mimes', function ($mimes) {
	if (current_user_can('manage_options')) $mimes['svg'] = 'image/svg+xml';
	return $mimes;
});
add_filter('wp_check_filetype_and_ext', function ($data, $file, $filename, $mimes) {
	if (substr($filename, -4) === '.svg' && current_user_can('manage_options')) {
		$data['ext'] = 'svg'; $data['type'] = 'image/svg+xml'; $data['proper_filename'] = $filename;
	}
	return $data;
}, 10, 4);
add_filter('wp_handle_upload_prefilter', function ($file) {
	if (substr($file['name'], -4) !== '.svg') return $file;
	$svg = file_get_contents($file['tmp_name']);
	if ($svg === false || stripos($svg, '<svg') === false) { $file['error'] = 'Dit bestand is geen geldige SVG.'; return $file; }
	$svg = preg_replace('#<script\b.*?</script>#is', '', $svg);
	$svg = preg_replace('#<foreignObject\b.*?</foreignObject>#is', '', $svg);
	$svg = preg_replace('#\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\')#i', '', $svg);
	$svg = preg_replace('#(href|xlink:href)\s*=\s*("|\')\s*javascript:[^"\']*\2#i', '', $svg);
	file_put_contents($file['tmp_name'], $svg);
	return $file;
});
