<?php /* Veelgestelde vragen: tekst en contactkaart links, accordeon rechts. Hergebruikt de stijl van de homepage. */ ?>
<section class="lt-faq lt-faq--page" data-header="light" id="faq" aria-labelledby="faqp-title">
	<div class="lt-faq__intro">
		<div class="lt-faq__sticky" data-reveal>
			<h2 id="faqp-title"><?php echo lt_lines(get_sub_field('title')); ?></h2>
			<p><?php echo esc_html(get_sub_field('text')); ?></p>
			<div class="lt-faq__contact">
				<?php lt_mail_card(); ?>
			</div>
		</div>
	</div>
	<div class="lt-faq__list" data-lt-faq>
		<?php $n = 0; while (have_rows('items')) : the_row(); $n++; $open = $n === 1; ?>
			<div class="lt-faq__item<?php echo $open ? ' is-open' : ''; ?>">
				<h3><button class="lt-faq__q" type="button" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="faqp-<?php echo $n; ?>" id="faqp-q-<?php echo $n; ?>">
					<span><?php echo esc_html(get_sub_field('question')); ?></span>
					<span class="lt-faq__icon" aria-hidden="true"><i></i><i></i></span>
				</button></h3>
				<div class="lt-faq__a" id="faqp-<?php echo $n; ?>" role="region" aria-labelledby="faqp-q-<?php echo $n; ?>">
					<div><?php echo wpautop(esc_html(get_sub_field('answer'))); ?></div>
				</div>
			</div>
		<?php endwhile; ?>
	</div>
</section>
