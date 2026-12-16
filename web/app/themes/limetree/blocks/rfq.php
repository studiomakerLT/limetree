<?php /* Van RFQ tot overdracht (Figma 424:982): forest met groot sage blad, intro links en de stappen als lijst rechts. */ ?>
<section class="lt-rfq lt-rfq--list lt-cut-section" data-header="dark" id="rfq" aria-labelledby="rfq-title">
	<div class="lt-bigleaf" aria-hidden="true"><?php echo lt_svg('leaf-big'); ?></div>
	<div class="lt-rfq__intro" data-reveal>
		<h2 id="rfq-title"><?php echo lt_lines(get_sub_field('title')); ?></h2>
		<?php if ($text = get_sub_field('text')) : ?><p><?php echo esc_html($text); ?></p><?php endif; ?>
		<?php if ($closing = get_sub_field('closing')) : ?><p><?php echo esc_html($closing); ?></p><?php endif; ?>
	</div>
	<ol class="lt-rfq__list">
		<?php $i = 0; foreach (get_sub_field('steps') ?: [] as $step) : $i++; ?>
			<li data-reveal style="--d:<?php echo ($i - 1) * 100; ?>ms">
				<small><?php printf('%02d', $i); ?></small>
				<div>
					<h3><?php echo esc_html($step['title']); ?></h3>
					<?php if (!empty($step['text'])) : ?><p><?php echo esc_html($step['text']); ?></p><?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ol>
</section>
