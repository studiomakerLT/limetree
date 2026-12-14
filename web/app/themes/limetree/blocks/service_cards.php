<?php /* Diensten: grote kaarten met foto naar de subpagina's (Oil & gas, New technologies). */ ?>
<section class="lt-svc lt-cut-section" data-header="light" aria-label="Services">
	<div class="lt-svc__grid">
		<?php $i = 0; foreach (get_sub_field('cards') ?: [] as $card) : $link = $card['link'] ?: []; ?>
			<a class="lt-project lt-svc__card" href="<?php echo esc_url(lt_url($link['url'] ?? '#')); ?>" data-reveal style="--d:<?php echo $i++ * 120; ?>ms">
				<div class="lt-project__img"><?php echo lt_image($card['image'], 'large', ['alt' => '']); ?></div>
				<div class="lt-project__body">
					<h3><?php echo esc_html($card['title']); ?></h3>
					<p><?php echo esc_html($card['text']); ?></p>
					<?php if (!empty($link['title'])) : ?><span class="lt-svc__more"><?php echo esc_html($link['title']); ?> <svg viewBox="0 0 16 10" aria-hidden="true"><path d="M0 5h14M10 1l4 4-4 4"/></svg></span><?php endif; ?>
				</div>
				<svg class="lt-project__corner" viewBox="0 0 190 149" preserveAspectRatio="none" aria-hidden="true"><path d="M0 149H190V0C190 17.126 183.153 30.828 169.459 41.103L46.2162 133.586C32.5225 143.862 17.1171 149 0 149Z"/></svg>
			</a>
		<?php endforeach; ?>
	</div>
</section>
