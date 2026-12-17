<?php /* Pakketscope: kop met tekst, drie tekstkolommen en een transparant hoekje rechtsboven (uitgesneden met clip-path). Figma 424:801. */ ?>
<?php
// Iconen uit Figma (424:801): 1 scope, 2 ISO 9001 op een blad, 3 team. Alle drie op een lichtgroen blad.
$icons = [
	lt_svg('icon-scope'),
	'<span class="lt-oskid__iso"><span class="lt-oskid__isoleaf">' . lt_svg('icon-leafsm') . '</span><b>ISO 9001</b></span>',
	lt_svg('icon-team'),
];
?>
<section class="lt-oskid lt-cut-section" data-header="light" aria-labelledby="skid-title">
	<div class="lt-oskid__head">
		<h2 id="skid-title" data-reveal><?php echo lt_lines(get_sub_field('title')); ?></h2>
		<p data-reveal style="--d:100ms"><?php echo esc_html(get_sub_field('text')); ?></p>
	</div>
	<div class="lt-oskid__principles">
		<?php $i = 0; foreach (get_sub_field('principles') ?: [] as $row) : $i++; ?>
			<div class="lt-oskid__principle" data-reveal style="--d:<?php echo ($i - 1) * 100; ?>ms">
				<div class="lt-oskid__top">
					<?php if (!empty($row['icon'])) : ?><span class="lt-oskid__icon lt-oskid__icon--img"><?php echo wp_get_attachment_image((int) $row['icon'], 'medium', false, ['alt' => '', 'loading' => 'lazy']); ?></span>
					<?php elseif (isset($icons[$i - 1])) : ?><span class="lt-oskid__icon"><?php echo $icons[$i - 1]; ?></span><?php endif; ?>
					<h3><?php echo esc_html($row['title']); ?></h3>
				</div>
				<p><?php echo esc_html($row['text']); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>
