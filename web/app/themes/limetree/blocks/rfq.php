<?php
/* Van RFQ tot overdracht (Figma 424:982): forest met groot sage blad, intro links en de stappen rechts.
   De stappen zijn een accordeon zoals bij de skid: op desktop staat de sectie stil en gaat bij scrollen
   steeds de volgende stap open. Klikken op een stap scrolt ernaartoe; op mobiel klap je ze open en dicht. */
$steps = get_sub_field('steps') ?: [];
?>
<div class="lt-rfq-track" data-rfq style="--rfq-n:<?php echo max(1, count($steps)); ?>">
	<section class="lt-rfq lt-rfq--list lt-cut-section" data-header="dark" id="rfq" aria-labelledby="rfq-title">
		<div class="lt-bigleaf" aria-hidden="true"><?php echo lt_svg('leaf-big'); ?></div>
		<div class="lt-rfq__intro" data-reveal>
			<h2 id="rfq-title"><?php echo lt_lines(get_sub_field('title')); ?></h2>
			<?php if ($text = get_sub_field('text')) : ?><p><?php echo esc_html($text); ?></p><?php endif; ?>
			<?php if ($closing = get_sub_field('closing')) : ?><p><?php echo esc_html($closing); ?></p><?php endif; ?>
		</div>
		<ol class="lt-rfq__list" data-reveal style="--d:120ms">
			<?php foreach ($steps as $i => $step) : $open = $i === 0; ?>
				<li class="lt-rfq__item<?php echo $open ? ' is-active' : ''; ?>" data-rfq-item>
					<button type="button" class="lt-rfq__btn" id="rfq-b-<?php echo $i; ?>" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="rfq-p-<?php echo $i; ?>">
						<small><?php printf('%02d', $i + 1); ?></small>
						<span><?php echo esc_html($step['title']); ?></span>
						<i class="lt-rfq__icon" aria-hidden="true"></i>
					</button>
					<?php if (!empty($step['text'])) : ?>
						<div class="lt-rfq__more" id="rfq-p-<?php echo $i; ?>" role="region" aria-labelledby="rfq-b-<?php echo $i; ?>"><div><p><?php echo esc_html($step['text']); ?></p></div></div>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>
</div>
