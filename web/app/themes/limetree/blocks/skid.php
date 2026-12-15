<?php /* Pakketscope: kop met tekst, drie tekstkolommen en een groen hoekje rechtsboven. Figma 424:801. */ ?>
<section class="lt-oskid" data-header="light" aria-labelledby="skid-title">
	<svg class="lt-oskid__corner" viewBox="0 0 168 131" aria-hidden="true"><path d="M0 0H168V131C168 119 163.208 109.39 153.623 102.169L32.377 10.831C22.7923 3.61033 12 0 0 0Z"/></svg>
	<div class="lt-oskid__head">
		<h2 id="skid-title" data-reveal><?php echo lt_lines(get_sub_field('title')); ?></h2>
		<p data-reveal style="--d:100ms"><?php echo esc_html(get_sub_field('text')); ?></p>
	</div>
	<div class="lt-oskid__principles">
		<?php $i = 0; foreach (get_sub_field('principles') ?: [] as $row) : $i++; ?>
			<div class="lt-oskid__principle" data-reveal style="--d:<?php echo ($i - 1) * 100; ?>ms">
				<h3><?php echo esc_html($row['title']); ?></h3>
				<p><?php echo esc_html($row['text']); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>
