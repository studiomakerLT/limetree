<?php
/* Ready for: de groene achtergrond fadet in bij scroll, de woorden volgen na elkaar. */
$words = lt_list(get_sub_field('words'));
?>
<section class="lt-ready lt-stack" data-stack id="process" data-lt-ready data-header="light">
	<div class="lt-ready__bg lt-cut-section" aria-hidden="true"></div>

	<div class="lt-ready__inner">
		<div>
			<h2 class="lt-ready__title" data-ready-title><?php echo esc_html(get_sub_field('title')); ?><span class="lt-dots" aria-hidden="true"><i>.</i><i>.</i><i>.</i></span><span class="lt-visually-hidden">...</span></h2>
			<p class="lt-ready__list">
				<?php foreach ($words as $i => $word) : ?>
					<span data-ready-follow style="--d:<?php echo 950 + $i * 200; ?>ms"><?php echo esc_html($word); ?></span>
				<?php endforeach; ?>
			</p>
		</div>
		<?php if (have_rows('columns')) : ?>
			<div class="lt-ready__cols" data-ready-follow style="--d:<?php echo 950 + count($words) * 200 + 50; ?>ms">
				<?php while (have_rows('columns')) : the_row(); ?>
					<div>
						<h3><?php echo esc_html(get_sub_field('title')); ?></h3>
						<p><?php echo esc_html(get_sub_field('text')); ?></p>
						<?php lt_button(get_sub_field('button'), 'secondary'); ?>
					</div>
				<?php endwhile; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
