<?php
/* Groene paginakop. Zonder titel en tekst (Contact) is het alleen de balk met logo en menu, zoals in Figma. */
$title = trim((string) get_sub_field('title'));
$text  = trim((string) get_sub_field('text'));
$empty = $title === '' && $text === '';
?>
<section class="lt-pintro<?php echo $empty ? ' lt-pintro--empty' : ''; ?>" data-header="dark"<?php echo $empty ? ' aria-label="' . esc_attr(get_the_title()) . '"' : ' aria-labelledby="pintro-title"'; ?>>
	<div class="lt-pintro__branch" aria-hidden="true"><?php echo lt_svg('branch'); ?></div>
	<?php if (!$empty) : ?>
	<div class="lt-pintro__in">
		<h1 id="pintro-title" data-reveal><?php echo lt_lines($title); ?></h1>
		<?php if ($text) : ?><p data-reveal style="--d:120ms"><?php echo esc_html($text); ?></p><?php endif; ?>
	</div>
	<?php endif; ?>
</section>
