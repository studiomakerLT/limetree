<?php
/**
 * Dubbele foto's opruimen: elke dubbele wordt vervangen door de beste versie (waar hij gebruikt wordt) en daarna verwijderd.
 * Draai met:  wp eval-file web/app/themes/limetree/seed/dedupe-media.php        (alleen laten zien)
 *             APPLY=1 wp eval-file web/app/themes/limetree/seed/dedupe-media.php (uitvoeren)
 * Bestanden worden op bestandsnaam gevonden, dus dit werkt op elke omgeving.
 */
if (!defined('WP_CLI')) exit;
global $wpdb;
$apply = (bool) getenv('APPLY');
$map = [ // dubbele => beste versie
	'og-frames.jpg' => 'f336e95b13.jpg',
	'45e09bc20c.jpg' => '8c45d08003.jpg',
	'team-india.jpg' => '1a690c234e.jpg',
	'ba6344d750.jpg' => '36cfc57ba3.jpg',
	'1aa9f073fc.jpg' => '36cfc57ba3.jpg',
	'about-intro.jpg' => '36cfc57ba3.jpg',
	'6d35acc0d7.jpg' => '36cfc57ba3.jpg',
	'dea45c09b6.jpg' => 'e92f8f6d88.jpg',
	'17892478f0.jpg' => 'mike.avif', 'mike.jpg' => 'mike.avif',
	'cd3dc154fc.jpg' => 'vince.avif', 'vince.jpg' => 'vince.avif', 'card-mike.jpg' => 'card-mike.avif', 'card-vince.jpg' => 'card-vince.avif',
];
for ($i = 1; $i <= 12; $i++) $map[sprintf('og-show-%02d.jpg', $i)] = sprintf('og-show-%02d.avif', $i); // eigen AVIF-bestanden (2560 breed) in plaats van de jpg's

/* Ontbrekende beste versies uit seed/img importeren. */
require_once ABSPATH . 'wp-admin/includes/image.php'; require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php';
foreach (array_unique(array_values($map)) as $keep) {
	if (lt_media_id_early($keep) || !is_readable(__DIR__ . "/img/$keep")) continue;
	if (!$apply) { WP_CLI::log("$keep wordt geïmporteerd."); continue; }
	$tmp = wp_tempnam($keep); copy(__DIR__ . "/img/$keep", $tmp);
	$id = media_handle_sideload(['name' => $keep, 'tmp_name' => $tmp], 0, pathinfo($keep, PATHINFO_FILENAME));
	if (is_wp_error($id)) { WP_CLI::warning("$keep: " . $id->get_error_message()); continue; }
	update_post_meta($id, '_lt_seed', $keep);
	WP_CLI::log("$keep geïmporteerd (#$id).");
}
function lt_media_id_early($base) { return lt_media_id($base); }
function lt_media_id($base) {
	global $wpdb;
	$ids = $wpdb->get_col($wpdb->prepare("SELECT post_id FROM $wpdb->postmeta WHERE meta_key = '_wp_attached_file' AND meta_value REGEXP %s ORDER BY post_id", '(^|/)' . preg_quote(pathinfo($base, PATHINFO_FILENAME)) . '(-scaled|-e[0-9]+)?\\.' . pathinfo($base, PATHINFO_EXTENSION) . '$'));
	return $ids ? (int) $ids[0] : 0;
}
function lt_swap($v, $from, $to) { // vervangt in getal, tekst of (geserialiseerde) lijst
	if (is_array($v)) { foreach ($v as $k => $x) $v[$k] = lt_swap($x, $from, $to); return $v; }
	if ((is_int($v) || (is_string($v) && ctype_digit($v))) && (int) $v === $from) return is_int($v) ? $to : (string) $to;
	return $v;
}
function lt_is_image_field($ref) {
	if (!function_exists('acf_get_field') || !is_string($ref) || strpos($ref, 'field_') !== 0) return false;
	$f = acf_get_field($ref); return $f && in_array($f['type'], ['image', 'gallery'], true);
}
$ids = [];
foreach ($map as $dup => $keep) {
	$d = lt_media_id($dup); $k = lt_media_id($keep);
	if (!$d) { WP_CLI::log("$dup: niet aanwezig, overgeslagen."); continue; }
	if (!$k) { WP_CLI::warning("$dup: beste versie $keep ontbreekt, overgeslagen."); continue; }
	$ids[$d] = $k;
}
$changed = 0;
foreach ($ids as $d => $k) {
	$hits = [];
	// berichten/pagina's: uitgelichte afbeelding en ACF beeldvelden
	foreach ($wpdb->get_results("SELECT meta_id, post_id, meta_key, meta_value FROM $wpdb->postmeta WHERE post_id <> $d") as $r) {
		if (!preg_match('/(^|[^0-9])' . $d . '([^0-9]|$)/', (string) $r->meta_value)) continue;
		if ($r->meta_key === '_thumbnail_id') { $ok = true; }
		else { $ref = get_post_meta($r->post_id, '_' . $r->meta_key, true); $ok = lt_is_image_field($ref); }
		if (!$ok) continue;
		$hits[] = ['postmeta', $r->meta_id, $r->meta_key, $r->meta_value];
	}
	foreach ($wpdb->get_results("SELECT option_id, option_name, option_value FROM $wpdb->options WHERE option_name LIKE 'options\\_%'") as $r) {
		if (!preg_match('/(^|[^0-9])' . $d . '([^0-9]|$)/', (string) $r->option_value)) continue;
		if (!lt_is_image_field(get_option('_' . $r->option_name))) continue;
		$hits[] = ['option', $r->option_id, $r->option_name, $r->option_value];
	}
	WP_CLI::log(sprintf('#%d %s -> #%d %s: %d plaatsen', $d, basename(get_attached_file($d)), $k, basename(get_attached_file($k)), count($hits)));
	if (!$apply) continue;
	foreach ($hits as $h) {
		$val = maybe_unserialize($h[3]); $new = lt_swap($val, $d, $k);
		$new = is_array($new) ? maybe_serialize($new) : (string) $new;
		if ($h[0] === 'postmeta') $wpdb->update($wpdb->postmeta, ['meta_value' => $new], ['meta_id' => $h[1]]);
		else $wpdb->update($wpdb->options, ['option_value' => $new], ['option_id' => $h[1]]);
		$changed++;
	}
	wp_delete_attachment($d, true);
	WP_CLI::log("  verwijderd #$d");
}
wp_cache_flush();
WP_CLI::success($apply ? "Klaar, $changed verwijzingen aangepast." : 'Dit was een proefrun. Zet APPLY=1 om uit te voeren.');
