<?php
/* FAQ: tekst links sticky, accordion rechts. Eerste vraag staat open. */
?>
<div class="lt-stack" data-stack>
	<section class="lt-faq" id="faq" data-header="light" aria-labelledby="faq-title">
		<div class="lt-faq__intro">
			<div class="lt-faq__sticky" data-reveal>
				<h2 id="faq-title"><?php echo lt_lines(get_sub_field('title')); ?></h2>
				<p><?php echo esc_html(get_sub_field('text')); ?></p>
				<div class="lt-faq__contact">
					<?php lt_mail_card(); ?>
				</div>
			</div>
		</div>
		<div class="lt-faq__list" data-lt-faq>
			<?php $n = 0; while (have_rows('items')) : the_row(); $n++; $open = $n === 1; ?>
				<div class="lt-faq__item<?php echo $open ? ' is-open' : ''; ?>">
					<h3><button class="lt-faq__q" type="button" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="faq-<?php echo $n; ?>" id="faq-q-<?php echo $n; ?>">
						<span><?php echo esc_html(get_sub_field('question')); ?></span>
						<span class="lt-faq__icon" aria-hidden="true"><i></i><i></i></span>
					</button></h3>
					<div class="lt-faq__a" id="faq-<?php echo $n; ?>" role="region" aria-labelledby="faq-q-<?php echo $n; ?>">
						<div><?php echo wpautop(esc_html(get_sub_field('answer'))); ?></div>
					</div>
				</div>
			<?php endwhile; ?>
		</div>
	</section>
</div>
