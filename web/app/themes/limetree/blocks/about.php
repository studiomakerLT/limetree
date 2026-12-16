<?php /* Over Limetree (Figma 336:247): tekst en knop links, teamfoto rechts met 37° hoek, sage blad op de achtergrond. */ ?>
<div class="lt-stack" data-stack>
	<section class="lt-about" id="about" data-header="dark" aria-labelledby="about-title">
		<svg class="lt-about__leaf" viewBox="0 0 375.026 1034.79" aria-hidden="true"><path d="M372.379 107.591L300.549 5.41032C296.1 -0.458547 287.513 -1.93546 281.943 2.88401C200.598 73.155 0 245.49 0 245.49L0.348112 1021.07C0.348112 1028.65 6.30502 1034.79 13.6157 1034.79H139.637C146.948 1034.79 152.905 1028.65 152.905 1021.07V312.224C152.905 312.224 308.633 175.025 369.826 126.325C375.55 121.738 376.788 113.499 372.34 107.63L372.379 107.591Z"/></svg>
		<div class="lt-about__row">
			<div class="lt-about__story" data-reveal>
				<div class="lt-about__text">
					<h2 id="about-title"><?php echo lt_lines(get_sub_field('title')); ?></h2>
					<?php if ($lead = get_sub_field('lead')) : ?><p class="lt-about__lead"><?php echo lt_lines($lead); ?></p><?php endif; ?>
					<?php echo wpautop(esc_html(get_sub_field('text'))); ?>
				</div>
				<?php lt_button(get_sub_field('button'), 'white'); ?>
			</div>
			<div class="lt-about__img" data-reveal style="--d:150ms"><?php echo lt_image(get_sub_field('image'), 'large'); ?></div>
		</div>
	</section>
</div>
