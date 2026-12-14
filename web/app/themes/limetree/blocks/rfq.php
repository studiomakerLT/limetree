<?php /* Van RFQ tot overdracht: drie kaarten die trapsgewijs naar rechts schuiven. */ ?>
<section class="lt-rfq lt-cut-section" data-header="dark" id="rfq" aria-labelledby="rfq-title">
	<div class="lt-rfq__head">
		<h2 id="rfq-title" data-reveal><?php echo lt_lines(get_sub_field('title')); ?></h2>
		<p data-reveal style="--d:100ms"><?php echo esc_html(get_sub_field('text')); ?></p>
	</div>
	<ol class="lt-rfq__steps">
		<?php $i = 0; foreach (get_sub_field('steps') ?: [] as $step) : $i++; ?>
			<li class="lt-rfq__step lt-rfq__step--<?php echo $i; ?>" data-reveal style="--d:<?php echo ($i - 1) * 120; ?>ms">
				<span class="lt-rfq__num"><?php printf('%02d', $i); ?></span>
				<div>
					<h3><?php echo esc_html($step['title']); ?></h3>
					<p><?php echo esc_html($step['text']); ?></p>
				</div>
			</li>
		<?php endforeach; ?>
	</ol>
	<?php if ($closing = get_sub_field('closing')) : ?><p class="lt-rfq__closing" data-reveal><?php echo esc_html($closing); ?></p><?php endif; ?>
</section>
