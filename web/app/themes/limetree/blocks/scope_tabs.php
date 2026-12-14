<?php /* Scope: tabs links, paneel rechts. Op mobiel klapt het paneel onder de tab open (accordeon). */ ?>
<section class="lt-scope" data-header="light" id="scope" aria-labelledby="scope-title">
	<h2 id="scope-title" data-reveal><?php echo lt_lines(get_sub_field('title')); ?></h2>
	<div class="lt-scope__list" data-scope>
		<?php $n = 0; while (have_rows('tabs')) : the_row(); $n++; $open = $n === 1; ?>
			<div class="lt-scope__item<?php echo $open ? ' is-open' : ''; echo $n % 2 ? ' is-dark' : ''; ?>" data-reveal style="--d:<?php echo ($n - 1) * 80; ?>ms">
				<h3><button class="lt-scope__tab" type="button" id="scope-t-<?php echo $n; ?>" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="scope-p-<?php echo $n; ?>">
					<small><?php printf('%02d', $n); ?></small>
					<span><?php echo esc_html(get_sub_field('title')); ?></span>
					<i class="lt-scope__icon" aria-hidden="true"></i>
				</button></h3>
				<div class="lt-scope__panel" id="scope-p-<?php echo $n; ?>" role="region" aria-labelledby="scope-t-<?php echo $n; ?>">
					<div class="lt-scope__panelin">
						<ul>
							<?php foreach (lt_list(get_sub_field('items')) as $item) : ?><li><?php echo lt_bullet() . esc_html($item); ?></li><?php endforeach; ?>
						</ul>
						<?php if ($note = get_sub_field('note')) : ?><p><?php echo esc_html($note); ?></p><?php endif; ?>
					</div>
				</div>
			</div>
		<?php endwhile; ?>
	</div>
</section>
