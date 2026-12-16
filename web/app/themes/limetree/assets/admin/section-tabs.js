/* Tabs boven de flexible content "Secties": per sectie een tab, zodat je ziet waar je bent.
   Flexible blijft: toevoegen, verwijderen en slepen werkt via de tab "Alle secties". */
(function ($) {
	if (typeof acf === 'undefined') return;

	var current = 0; // index van de actieve sectie, -1 = alle secties

	function build($field) {
		var $values = $field.find('> .acf-input > .acf-flexible-content > .values');
		var $rows = $values.children('.layout:not(.acf-clone)');
		var $bar = $field.children('.lt-section-tabs');
		if (!$bar.length) $bar = $('<nav class="nav-tab-wrapper lt-section-tabs"></nav>').insertBefore($field.children('.acf-input'));
		$bar.empty();

		if (current >= $rows.length) current = $rows.length - 1;

		$rows.each(function (i) {
			var label = $(this).find('.acf-fc-layout-title').first().text().trim();
			$('<a href="#" class="nav-tab"></a>').text(label || 'Sectie ' + (i + 1)).attr('data-i', i)
				.toggleClass('nav-tab-active', i === current)
				.on('click', function (e) { e.preventDefault(); if ($bar.data('lt-dragged')) return; current = i; build($field); })
				.appendTo($bar);
		});
		$('<a href="#" class="nav-tab lt-section-tabs__all">Alle secties</a>')
			.toggleClass('nav-tab-active', current === -1)
			.on('click', function (e) { e.preventDefault(); current = -1; build($field); })
			.appendTo($bar);

		// Tabs verslepen = secties van volgorde wisselen
		if ($.fn.sortable) {
			if ($bar.data('ui-sortable')) $bar.sortable('destroy');
			$bar.sortable({
				items: '> .nav-tab:not(.lt-section-tabs__all)', axis: 'x', distance: 6, tolerance: 'pointer',
				stop: function () {
					var order = $bar.children('.nav-tab[data-i]').map(function () { return +$(this).attr('data-i'); }).get();
					var active = current === -1 ? -1 : order.indexOf(current);
					var rows = $rows.toArray();
					order.forEach(function (idx) { $values.append(rows[idx]); });
					current = active;
					$bar.data('lt-dragged', true); setTimeout(function () { $bar.removeData('lt-dragged'); }, 50);
					build($field);
					acf.doAction('sortstop', $values.children('.layout').first());
				}
			});
		}

		$field.toggleClass('lt-show-all', current === -1);
		$rows.each(function (i) {
			$(this).toggleClass('lt-tab-hidden', current !== -1 && i !== current)
				.removeClass('-collapsed'); // in een tab wil je de velden meteen zien
		});
	}

	function refresh() {
		$('.acf-field-flexible-content[data-name="sections"], .acf-field-flexible-content[data-name="page_sections"]').each(function () { build($(this)); });
	}

	acf.addAction('ready', refresh);
	acf.addAction('sortstop', refresh);
	acf.addAction('remove', function () { setTimeout(refresh, 400); }); // na de verwijder-animatie
	acf.addAction('append', function ($el) {
		if (!$el.hasClass('layout')) return;
		current = $el.index(); // nieuwe sectie meteen openen
		refresh();
	});
})(jQuery);
