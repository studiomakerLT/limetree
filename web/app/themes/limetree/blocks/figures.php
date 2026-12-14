<section class="lt-figures lt-cut-section" data-header="dark" aria-labelledby="figures-title">
	<h2 id="figures-title" data-reveal><?php echo esc_html(get_sub_field('title')); ?></h2>
	<div class="lt-figures__row">
		<?php $i = 0; while (have_rows('items')) : the_row(); ?>
			<div class="lt-figures__item" data-reveal style="--d:<?php echo $i++ * 100; ?>ms">
				<strong><?php echo esc_html(get_sub_field('value')); ?></strong>
				<p><?php echo esc_html(get_sub_field('text')); ?></p>
			</div>
		<?php endwhile; ?>
	</div>
</section>
