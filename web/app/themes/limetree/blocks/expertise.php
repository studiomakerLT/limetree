<?php
/* Markten (Figma 554:4064 "sticky-features"): kop met intro rechts, twee witte kaarten naast elkaar
   (foto, titel, tekst, knop) en daaronder een balk met de extra tekst en knop. */
$blocks = get_sub_field('blocks') ?: [];
?>
<div class="lt-stack" data-stack>
	<section class="lt-expertise lt-feat lt-cut-section" id="expertise" data-header="dark">
		<div class="lt-feat__inner">
			<div class="lt-feat__head" data-reveal>
				<h2><?php echo lt_lines(get_sub_field('title')); ?></h2>
				<p><?php echo esc_html(get_sub_field('text')); ?></p>
			</div>
			<div class="lt-feat__cards">
				<?php foreach ($blocks as $i => $block) : ?>
					<article class="lt-feat__card" data-reveal style="--d:<?php echo $i * 100; ?>ms">
						<div class="lt-feat__img<?php echo $i === 0 ? ' is-cut' : ''; ?>"><?php echo lt_image($block['image'], 'large', []); ?></div>
						<div class="lt-feat__body">
							<div>
								<h3><?php echo esc_html($block['title']); ?></h3>
								<p><?php echo esc_html($block['text']); ?></p>
							</div>
							<?php lt_button($block['button'], 'secondary'); ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<?php if ($more = get_sub_field('more_text')) : ?>
				<div class="lt-feat__bar" data-reveal>
					<p><?php echo wp_kses($more, ['strong' => [], 'em' => [], 'br' => [], 'a' => ['href' => []]]); ?></p>
					<?php lt_button(get_sub_field('more_button'), 'secondary'); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
</div>
