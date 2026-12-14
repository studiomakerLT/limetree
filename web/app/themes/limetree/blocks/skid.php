<?php
/* Opengewerkte skid: render op een blauwdrukraster met zes labels en lijnen. Op mobiel worden de labels een lijst onder de afbeelding. */
$defaults = ['Tanks', 'Pumps', 'Piping', 'Instrumentation', 'Cabling', 'Junction boxes'];
$custom = [];
foreach (get_sub_field('labels') ?: [] as $row) $custom[] = $row['label'] ?? '';
// x, y in het vlak van 1384 x 780, plus waar de lijn naar de skid loopt (x1, y1 bij het label, x2, y2 bij het stipje)
$spots = [
	['x' => 64,   'y' => 590, 'n' => '01', 'line' => [184, 616, 690, 420]],
	['x' => 1112, 'y' => 560, 'n' => '02', 'line' => [1112, 586, 878, 568]],
	['x' => 1112, 'y' => 150, 'n' => '03', 'line' => [1112, 176, 719, 233]],
	['x' => 64,   'y' => 250, 'n' => '04', 'line' => [296, 276, 470, 285]],
	['x' => 508,  'y' => 56,  'n' => '05', 'line' => [578, 109, 578, 303]],
	['x' => 1112, 'y' => 360, 'n' => '06', 'line' => [1112, 387, 846, 515]],
];
?>
<section class="lt-oskid" data-header="light" aria-labelledby="skid-title">
	<div class="lt-oskid__head">
		<h2 id="skid-title" data-reveal><?php echo lt_lines(get_sub_field('title')); ?></h2>
		<p data-reveal style="--d:100ms"><?php echo esc_html(get_sub_field('text')); ?></p>
	</div>
	<div class="lt-oskid__stage" data-reveal>
		<div class="lt-oskid__art"><?php echo lt_image(get_sub_field('image'), 'full', []); ?></div>
		<svg class="lt-oskid__lines" viewBox="0 0 1384 780" aria-hidden="true">
			<?php foreach ($spots as $i => $s) : [$x1, $y1, $x2, $y2] = $s['line']; ?>
				<line x1="<?php echo $x1; ?>" y1="<?php echo $y1; ?>" x2="<?php echo $x2; ?>" y2="<?php echo $y2; ?>" style="--d:<?php echo 200 + $i * 120; ?>ms"/>
				<circle cx="<?php echo $x2; ?>" cy="<?php echo $y2; ?>" r="5" style="--d:<?php echo 200 + $i * 120; ?>ms"/>
			<?php endforeach; ?>
		</svg>
		<ul class="lt-oskid__labels">
			<?php foreach ($spots as $i => $s) : $label = !empty($custom[$i]) ? $custom[$i] : $defaults[$i]; ?>
				<li style="left:<?php echo round($s['x'] / 1384 * 100, 2); ?>%;top:<?php echo round($s['y'] / 780 * 100, 2); ?>%;--d:<?php echo 200 + $i * 120; ?>ms"><b><?php echo $s['n']; ?></b><?php echo esc_html($label); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<div class="lt-oskid__principles">
		<?php $i = 0; foreach (get_sub_field('principles') ?: [] as $row) : $i++; ?>
			<div class="lt-oskid__principle" data-reveal>
				<h3><span><?php printf('%02d', $i); ?></span><?php echo esc_html($row['title']); ?></h3>
				<p><?php echo esc_html($row['text']); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>
