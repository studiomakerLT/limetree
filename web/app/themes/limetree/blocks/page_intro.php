<section class="lt-pintro" data-header="dark" aria-labelledby="pintro-title">
	<div class="lt-pintro__branch" aria-hidden="true"><?php echo lt_svg('branch'); ?></div>
	<div class="lt-pintro__in">
		<h1 id="pintro-title" data-reveal><?php echo lt_lines(get_sub_field('title')); ?></h1>
		<?php if ($text = get_sub_field('text')) : ?><p data-reveal style="--d:120ms"><?php echo esc_html($text); ?></p><?php endif; ?>
	</div>
</section>
