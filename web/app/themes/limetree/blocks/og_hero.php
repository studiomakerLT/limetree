<?php
/* Oil & gas hero: tekst links op donkergroen, foto rechts met afgesneden hoek links onder. */
?>
<section class="lt-oghero" data-header="dark" aria-labelledby="oghero-title">
	<div class="lt-oghero__text">
		<h1 id="oghero-title" data-reveal>
			<?php echo lt_lines(get_sub_field('title')); ?>
			<?php if ($muted = get_sub_field('title_muted')) : ?><span><?php echo esc_html($muted); ?></span><?php endif; ?>
		</h1>
		<p class="lt-oghero__lead" data-reveal style="--d:100ms"><?php echo esc_html(get_sub_field('lead')); ?></p>
		<p class="lt-oghero__sub" data-reveal style="--d:160ms"><?php echo esc_html(get_sub_field('text')); ?></p>
		<div class="lt-oghero__actions" data-reveal style="--d:220ms">
			<?php lt_button(get_sub_field('button'), 'white'); ?>
			<?php lt_button(get_sub_field('button2'), 'outline-white', false); ?>
		</div>
	</div>
	<div class="lt-oghero__photo">
		<?php echo lt_image(get_sub_field('image'), 'full', ['loading' => 'eager', 'fetchpriority' => 'high']); ?>
		<svg class="lt-oghero__corner" viewBox="0 0 201 151" aria-hidden="true"><path d="M0 0v151h201C183 151 168 146 154 135L47 55C33 45 17 0 0 0Z"/></svg>
	</div>
</section>
