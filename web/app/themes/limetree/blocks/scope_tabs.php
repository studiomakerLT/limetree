<?php
/* Scope (Figma 504:1587): twee panelen naast elkaar in een sage-dark kader. Links (eerste tab) sage-dark met witte
   regels, rechts (tweede tab) wit. Elke regel krijgt de Limetree haak. Op mobiel onder elkaar. */
$hook = '<span class="lt-hook" aria-hidden="true"><svg viewBox="0 0 16 16"><path d="M2.5 11H7l6.5-5"/></svg></span>';
?>
<section class="lt-scope lt-scope--panels" data-header="light" id="scope" aria-labelledby="scope-title">
	<h2 id="scope-title" data-reveal><?php echo lt_lines(get_sub_field('title')); ?></h2>
	<div class="lt-scope__frame" data-reveal>
		<?php $n = 0; while (have_rows('tabs')) : the_row(); $n++; ?>
			<div class="lt-scope__pane<?php echo $n === 1 ? ' is-dark' : ''; ?>">
				<h3><?php echo esc_html(get_sub_field('title')); ?></h3>
				<ul>
					<?php foreach (lt_list(get_sub_field('items')) as $item) : ?><li><?php echo $hook . '<span>' . esc_html($item) . '</span>'; ?></li><?php endforeach; ?>
				</ul>
				<?php if ($btn = get_sub_field('button')) : ?><div class="lt-scope__btn"><?php lt_button($btn, $n === 1 ? 'white' : 'secondary'); ?></div><?php endif; ?>
				<?php if ($note = get_sub_field('note')) : ?><p><?php echo esc_html($note); ?></p><?php endif; ?>
			</div>
		<?php endwhile; ?>
	</div>
</section>
