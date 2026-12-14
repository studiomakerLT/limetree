<?php
/* Afsluiter: zet de standaard in Site instellingen (de tekst van About us) en maak de pagina's leeg
   waar de tekst gelijk is, zodat ze de standaard volgen. Draai met wp eval-file; herhalen kan. */
$about = get_page_by_path('about-us');
if (!$about) { echo "About us niet gevonden\n"; return; }
$rows = get_field('page_sections', $about->ID) ?: [];
$def = null;
foreach ($rows as $r) if (($r['acf_fc_layout'] ?? '') === 'cta') { $def = $r; break; }
if (!$def) { echo "Geen afsluiter op About us\n"; return; }
foreach (['title', 'text', 'button', 'link', 'image'] as $f) {
	if (!get_field('cta_' . $f, 'option') && !empty($def[$f])) update_field('cta_' . $f, $def[$f], 'option');
}
$img = is_array($def['image']) ? ($def['image']['ID'] ?? 0) : $def['image'];
$cleared = 0;
foreach (get_pages(['post_status' => 'publish']) as $page) {
	if ((int) $page->ID === (int) get_option('page_on_front')) continue;
	$prows = get_field('page_sections', $page->ID) ?: [];
	foreach ($prows as $i => $r) {
		if (($r['acf_fc_layout'] ?? '') !== 'cta') continue;
		$rimg = is_array($r['image']) ? ($r['image']['ID'] ?? 0) : $r['image'];
		$same = trim($r['title']) === trim($def['title']) && trim($r['text']) === trim($def['text']);
		if ($same) foreach (['title', 'text', 'button', 'link'] as $f) update_sub_field(['page_sections', $i + 1, $f], '', $page->ID);
		if ($rimg && (int) $rimg === (int) $img) update_sub_field(['page_sections', $i + 1, 'image'], '', $page->ID);
		if ($same || ((int) $rimg === (int) $img)) $cleared++;
		echo $page->post_name . ': ' . ($same ? 'tekst volgt standaard' : 'eigen tekst') . ', ' . (((int) $rimg === (int) $img) ? 'foto volgt standaard' : 'eigen foto') . "\n";
	}
}
echo "Klaar.\n";
