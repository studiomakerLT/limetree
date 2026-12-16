<?php /* Contact: kop met tekst, daaronder het adres en Mike en Vince als fotokaarten. Figma 424:431 (03 / Mike en Vince). */ ?>
<section class="lt-cmeet lt-cut-section" data-header="light" aria-labelledby="cmeet-title">
	<div class="lt-cmeet__head" data-reveal>
		<h2 id="cmeet-title"><?php echo lt_lines(get_sub_field('title')); ?></h2>
		<p><?php echo esc_html(get_sub_field('sub')); ?></p>
	</div>
	<div class="lt-cmeet__row">
		<div class="lt-cmeet__address" data-reveal>
			<div class="lt-map" aria-hidden="true"><div class="lt-map__plane"><?php echo lt_svg('map-alphen'); ?></div></div>
			<span><?php echo esc_html(get_sub_field('address_label')); ?></span>
			<div class="lt-cmeet__addr">
				<a href="<?php echo esc_url(get_sub_field('maps_url')); ?>" target="_blank" rel="noopener"><?php echo preg_replace('/\(([^)]*)\)/', '<span class="lt-cmeet__unit">($1)</span>', lt_lines(get_sub_field('address'))); ?></a>
				<button class="lt-faq__copy" type="button" data-copy="<?php echo esc_attr(str_replace("\n", ', ', trim(str_replace("\r", '', (string) get_sub_field('address'))))); ?>" data-copied-text="Address copied" aria-label="Copy address">
					<svg viewBox="0 0 16 16" aria-hidden="true"><rect x="5.5" y="5.5" width="8" height="8" rx="1"/><path d="M10.5 3.5v-1h-8v8h1"/></svg>
					<span class="lt-faq__copied" role="status"></span>
				</button>
			</div>
		</div>
		<?php $n = 0; foreach (array_filter(lt_team('limetree'), fn($p) => !empty($p['email'])) as $p) : $n++; ?>
			<article class="lt-cmeet__card" data-reveal style="--d:<?php echo $n * 100; ?>ms">
				<?php echo lt_image($p['portrait'] ?: $p['avatar'], 'large', ['class' => 'lt-cmeet__img']); ?>
				<div class="lt-cmeet__shade" aria-hidden="true"></div>
				<div class="lt-cmeet__info">
					<h3><?php echo esc_html($p['name']); ?></h3>
					<p><?php echo esc_html($p['role']); ?></p>
					<?php if ($pills = lt_list($p['pills'])) : ?><ul><?php foreach ($pills as $pill) : ?><li><?php echo esc_html($pill); ?></li><?php endforeach; ?></ul><?php endif; ?>
				</div>
				<a class="lt-cmeet__mail" href="mailto:<?php echo esc_attr($p['email']); ?>" aria-label="<?php echo esc_attr('Mail ' . lt_first_name($p['name'])); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5.5" width="17" height="13" rx="1.5"/><path d="m4 7 8 6 8-6"/></svg></a>
			</article>
		<?php endforeach; ?>
	</div>
</section>
