<?php
/* Markten: kop en foto blijven sticky, de tekstblokken rechts scrollen en wisselen de foto. */
$blocks = get_sub_field('blocks') ?: [];
?>
<div class="lt-stack" data-stack>
	<section class="lt-expertise lt-cut-section" id="expertise" data-header="dark" data-lt-expertise>
		<div class="lt-exp">
			<div class="lt-exp__stage-wrap">
				<div class="lt-expertise__head" data-reveal>
					<?php if ($eyebrow = get_sub_field('eyebrow')) : ?><p class="lt-eyebrow"><?php echo esc_html($eyebrow); ?></p><?php endif; ?>
					<h2><?php echo lt_lines(get_sub_field('title')); ?></h2>
					<p><?php echo esc_html(get_sub_field('text')); ?></p>
				</div>
				<div class="lt-card lt-exp__card is-static">
					<div class="lt-exp__stage lt-cut-card">
						<?php foreach ($blocks as $i => $block) : ?>
							<?php echo lt_image($block['image'], 'large', ['data-exp-img' => "b$i"]); ?>
						<?php endforeach; ?>
					</div>
				</div>
			</div>

			<div class="lt-exp__text">
				<?php foreach ($blocks as $i => $block) : ?>
					<article class="lt-exp__block" data-exp="b<?php echo $i; ?>">
						<div>
							<h3><?php echo esc_html($block['title']); ?></h3>
							<p><?php echo esc_html($block['text']); ?></p>
						</div>
						<?php lt_button($block['button'], $block['button_style'] ?: 'white'); ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
		<?php if ($more = get_sub_field('more_text')) : ?>
			<div class="lt-expertise__more" data-reveal>
				<p><?php echo wp_kses($more, ['strong' => [], 'em' => [], 'br' => [], 'a' => ['href' => []]]); ?></p>
				<?php lt_button(get_sub_field('more_button'), 'outline-white', false); ?>
			</div>
		<?php endif; ?>
	</section>
</div>
