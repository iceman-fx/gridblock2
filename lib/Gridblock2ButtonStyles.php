<?php
/*
	Redaxo-Addon Gridblock²
	Zentrale Button-Stile
	v1.0
	by Falko Müller @ 2026 (based gridblock 1.x)
*/

class Gridblock2ButtonStyles
{
	public const FIELD = 'gb_builder_buttons';

	public const PREFIX = 'btn:';

	public const CSS_MARKER = '/* @gb-buttons */';

	public const EXAMPLE = '{"primary": {"label": "Primär", "class": ".btn-primary", "type": "fill"}, "more": {"label": "Mehr lesen", "class": ".link-more", "type": "link", "icon": "fas fa-arrow-right", "icon_position": "rechts"}}';

	private const ENTRY_FIELDS = ['label', 'class', 'type', 'icon', 'icon_position', 'layer', 'icon_class_left', 'icon_class_right'];

	private static array $cache = [];

	public static function parse(string $text): array
	{	$text = trim($text);
		if ($text === '') {
			return ['entries' => [], 'errors' => []];
		}

		$data = json_decode($text, true);
		if (!is_array($data) || ($data !== [] && array_is_list($data))) {
			return ['entries' => [], 'errors' => [rex_i18n::msg('a2034_buttons_err_json')]];
		}

		return self::parseRows($data);
	}

	private static function parseRows(array $data): array
	{	$entries = [];
		$errors = [];
		foreach ($data as $key => $row) {
			$key = (string) $key;
			if (!preg_match('/^[a-z0-9][a-z0-9_-]{0,39}$/', $key)) {
				$errors[] = rex_i18n::msg('a2034_buttons_err_key', $key);
				continue;
			}
			if (!is_array($row) || array_diff(array_map('strval', array_keys($row)), self::ENTRY_FIELDS) !== [] || array_filter($row, static fn ($value): bool => !is_scalar($value)) !== []) {
				$errors[] = rex_i18n::msg('a2034_buttons_err_entry', $key);
				continue;
			}

			$label = trim((string) ($row['label'] ?? ''));
			$class = (string) Gridblock2Palette::normalizeClass((string) ($row['class'] ?? ''));
			if ($label === '' || $class === '') {
				$errors[] = rex_i18n::msg('a2034_buttons_err_required', $key);
				continue;
			}

			$type = (string) ($row['type'] ?? 'fill');
			$position = (string) ($row['icon_position'] ?? 'links');
			$icon = trim((string) ($row['icon'] ?? ''));
			$entries[$key] = [
				'key' => $key,
				'label' => $label,
				'class' => $class,
				'type' => in_array($type, ['outline', 'link'], true) ? $type : 'fill',
				'icon' => preg_match('/^[A-Za-z0-9 _-]{1,60}$/', $icon) ? $icon : '',
				'icon_position' => $position === 'rechts' ? 'rechts' : 'links',
				'layer' => !empty($row['layer']),
				'icon_class_left' => (string) Gridblock2Palette::normalizeClass((string) ($row['icon_class_left'] ?? '')),
				'icon_class_right' => (string) Gridblock2Palette::normalizeClass((string) ($row['icon_class_right'] ?? '')),
			];
		}

		return ['entries' => $entries, 'errors' => $errors];
	}

	public static function getEntries(): array
	{	$text = Gridblock2Builder_MultiSite::getValue(self::FIELD);
		$context = Gridblock2Builder_Preview::getPreviewContext();
		$cacheKey = md5($text).'|'.$context['articleId'].'|'.$context['clangId'].'|'.$context['domainId'];
		if (!isset(self::$cache[$cacheKey])) {
			$own = json_decode(trim($text), true);
			$own = is_array($own) ? $own : [];
			$extended = rex_extension::registerPoint(new rex_extension_point('GRIDBLOCK2_BUTTONS', $own, $context));
			$parsed = self::parseRows(is_array($extended) ? $extended : $own);
			if ($parsed['errors'] !== []) {
				rex_logger::logError(E_USER_WARNING, 'Gridblock2 Button-Stile (GRIDBLOCK2_BUTTONS): '.implode(' ', $parsed['errors']), __FILE__, __LINE__);
			}
			self::$cache[$cacheKey] = $parsed['entries'];
		}

		return self::$cache[$cacheKey];
	}

	public static function fromValue(string $value): ?array
	{	if (!str_starts_with($value, self::PREFIX)) {
			return null;
		}

		return self::getEntries()[substr($value, strlen(self::PREFIX))] ?? null;
	}

	public static function selectOptions($rows): string
	{	$html = '';
		foreach (['fill' => 'Gefüllt', 'outline' => 'Umrandet', 'link' => 'Textlink'] as $value => $label) {
			$html .= '<option value="'.$value.'" data-gbtype="'.$value.'">'.$label.'</option>';
		}

		$central = self::getEntries();
		$decoded = is_array($rows) ? $rows : json_decode(htmlspecialchars_decode((string) $rows, ENT_QUOTES), true);
		$extra = [];
		foreach ((array) $decoded as $row) {
			$value = (string) (((array) $row)['stil'] ?? '');
			if (str_starts_with($value, self::PREFIX) && !isset($central[substr($value, strlen(self::PREFIX))])) {
				$extra[$value] = ['label' => 'Alt: '.substr($value, strlen(self::PREFIX)), 'type' => 'fill'];
			}
		}
		foreach ($central as $key => $entry) {
			$extra[self::PREFIX.$key] = $entry;
		}
		if ($extra === []) {
			return $html;
		}

		$html .= '<optgroup label="Zentrale Stile">';
		foreach ($extra as $value => $entry) {
			$html .= '<option value="'.rex_escape($value).'" data-gbtype="'.rex_escape((string) $entry['type']).'" data-gbown="1">'.rex_escape((string) $entry['label']).'</option>';
		}

		return $html.'</optgroup>';
	}

	public static function rowButton(array $row, array $palette, string $form, string $shadow, string $class = ''): ?array
	{	$entry = self::fromValue((string) ($row['stil'] ?? ''));
		if ($entry === null) {
			return null;
		}

		$icon = trim((string) ($row['icon'] ?? ''));
		$position = (string) ($row['iconposition'] ?? '');
		if ($icon === '') {
			$icon = (string) $entry['icon'];
			$position = $position !== '' ? $position : (string) $entry['icon_position'];
		} elseif ($position === '') {
			$position = (string) $entry['icon_position'];
		}
		$position = $position === 'rechts' ? 'rechts' : 'links';

		$colors = empty($row['ownfarbe']) ? ['colors' => [], 'class' => ''] : self::rowColors($row, (string) $entry['type'], $palette);
		$attrs = self::attributes($entry, [
			'form' => $form,
			'shadow' => $shadow,
			'iconPosition' => $position,
			'colors' => $colors['colors'],
			'class' => trim($colors['class'].' '.$class),
		]);

		return ['class' => $attrs['class'], 'style' => $attrs['style'], 'icon' => $icon, 'position' => $position];
	}

	private static function rowColors(array $row, string $type, array $palette): array
	{	$key = (string) ($row['farbe'] ?? '');
		if ($palette !== [] && $key !== '' && $key !== 'ind') {
			$entry = $palette[$key] ?? null;
			if ($entry === null) {
				return ['colors' => [], 'class' => ''];
			}
			if ((string) $entry['bg'] === '') {
				return ['colors' => [], 'class' => (string) $entry['class']];
			}

			return ['colors' => self::paletteRoles($type, $entry), 'class' => ''];
		}

		$value = static fn (string $field): string => trim((string) ($row[$field] ?? ''));

		return ['colors' => self::colorRoles($type, $type === 'fill' ? $value('bgcolor') : '', $value('textcolor'), $type === 'link' ? '' : $value('hbgcolor'), $value('htextcolor')), 'class' => ''];
	}

	private static function cssColor(string $raw): string
	{	$raw = trim($raw);
		if ($raw === '') {
			return '';
		}
		if (preg_match('/^(?:(?:repeating-)?(?:linear|radial|conic)-gradient|color-mix)\([A-Za-z0-9#(),.%\s\/_+-]+\)$/', $raw)) {
			return $raw;
		}

		return (string) Gridblock2Palette::normalizeValue($raw);
	}

	public static function attributes(array $entry, array $options = []): array
	{	$classes = ['gb-btn', 'gb-btn-type-'.$entry['type'], $entry['class']];
		if (!empty($entry['layer'])) {
			$classes[] = 'gb-btn-layered';
		}

		$form = (string) ($options['form'] ?? 'stil');
		if (in_array($form, ['pille', 'abgerundet', 'eckig'], true)) {
			$classes[] = 'gb-btn-r-'.$form;
		}
		$shadow = (string) ($options['shadow'] ?? 'stil');
		if (in_array($shadow, ['ein', 'aus'], true)) {
			$classes[] = 'gb-btn-s-'.$shadow;
		}
		$classes[] = (string) $entry[(($options['iconPosition'] ?? 'links') === 'rechts') ? 'icon_class_right' : 'icon_class_left'];
		$classes[] = (string) ($options['class'] ?? '');

		$style = '';
		foreach ((array) ($options['colors'] ?? []) as $role => $color) {
			$color = in_array($role, ['bg', 'fg', 'bd', 'hbg', 'hfg', 'hbd'], true) ? self::cssColor((string) $color) : '';
			if ($color !== '') {
				$classes[] = 'gb-btn-has-'.$role;
				$style .= '--gb-btn-'.$role.':'.$color.';';
			}
		}

		return ['class' => implode(' ', array_filter($classes)), 'style' => $style];
	}

	public static function colorRoles(string $type, string $bg, string $fg, string $hbg, string $hfg): array
	{	if ($type === 'link') {
			$color = $fg !== '' ? $fg : $bg;
			return ['fg' => $color, 'hfg' => $hfg];
		}

		if ($type === 'outline') {
			$main = $bg !== '' ? $bg : $fg;
			$hover = $hbg !== '' ? $hbg : $main;
			return ['fg' => $main, 'bd' => $main, 'hbg' => $hover, 'hbd' => $hover, 'hfg' => $hfg !== '' ? $hfg : (($hover !== '' && $fg !== '' && $fg !== $main) ? $fg : ($hover !== '' ? '#ffffff' : ''))];
		}

		$solid = $bg !== '' && stripos($bg, 'gradient(') === false;
		$hover = $hbg !== '' ? $hbg : ($solid ? 'color-mix(in srgb, '.$bg.' 85%, #000)' : $bg);

		return ['bg' => $bg, 'bd' => $solid ? $bg : ($bg !== '' ? 'transparent' : ''), 'fg' => $fg, 'hbg' => $hover, 'hbd' => ($hbg !== '' && stripos($hbg, 'gradient(') === false) ? $hbg : ($bg !== '' ? 'transparent' : ''), 'hfg' => $hfg !== '' ? $hfg : $fg];
	}

	public static function paletteRoles(string $type, array $entry): array
	{	$bg = (string) $entry['bg'];
		$fg = (string) $entry['fg'];
		if ($type === 'link') {
			return ['fg' => $bg === 'transparent' ? $fg : $bg, 'hfg' => (string) $entry['hbg']];
		}
		if ($bg === 'transparent') {
			$border = $type === 'outline' ? $fg : 'transparent';

			return ['bg' => 'transparent', 'bd' => $border, 'fg' => $fg, 'hbg' => 'transparent', 'hbd' => $border, 'hfg' => $fg];
		}

		return self::colorRoles($type, $bg, $fg, (string) $entry['hbg'], (string) $entry['hfg']);
	}

	public static function css(): string
	{	$b = '.gb-btn.gb-btn.gb-btn';
		$states = static fn (string $selector, string $pseudo = ''): string => $selector.$pseudo.','.$selector.':hover'.$pseudo.','.$selector.':focus-visible'.$pseudo;
		$hover = static fn (string $selector, string $pseudo = ''): string => $selector.':hover'.$pseudo.','.$selector.':focus-visible'.$pseudo;
		$css = '';
		foreach (['pille' => '999px', 'abgerundet' => 'var(--gb-btn-radius, 8px)', 'eckig' => '0'] as $form => $radius) {
			$css .= $b.'.gb-btn-r-'.$form.','.$b.'.gb-btn-r-'.$form.'.gb-btn-layered::before,'.$b.'.gb-btn-r-'.$form.'.gb-btn-layered::after{border-radius:'.$radius.'}'."\n";
		}
		$css .= $b.'.gb-btn-r-pille.gb-btn-layered::before,'.$b.'.gb-btn-r-pille.gb-btn-layered::after{transform:none}'."\n";
		$css .= $states($b.'.gb-btn-s-aus').','.$states($b.'.gb-btn-s-aus.gb-btn-layered', '::before').'{box-shadow:none}'."\n";
		$css .= $states($b.'.gb-btn-s-ein:not(.gb-btn-layered):not(.gb-btn-type-link)').','.$states($b.'.gb-btn-s-ein.gb-btn-layered:not(.gb-btn-type-link)', '::before').'{box-shadow:0 4px 12px rgba(0, 0, 0, 0.2)}'."\n";
		$css .= $b.'.gb-btn-has-fg{color:var(--gb-btn-fg)}'."\n";
		$css .= $b.'.gb-btn-has-bg:not(.gb-btn-layered),'.$b.'.gb-btn-has-bg.gb-btn-layered::before{background:var(--gb-btn-bg)}'."\n";
		$css .= $b.'.gb-btn-has-bd:not(.gb-btn-layered),'.$b.'.gb-btn-has-bd.gb-btn-layered::before{border-color:var(--gb-btn-bd)}'."\n";
		$css .= $hover($b.'.gb-btn-has-hfg').'{color:var(--gb-btn-hfg)}'."\n";
		$css .= $hover($b.'.gb-btn-has-hbg:not(.gb-btn-layered)').','.$hover($b.'.gb-btn-has-hbg.gb-btn-layered', '::before').'{background:var(--gb-btn-hbg)}'."\n";
		$css .= $hover($b.'.gb-btn-has-hbd:not(.gb-btn-layered)').','.$hover($b.'.gb-btn-has-hbd.gb-btn-layered', '::before').'{border-color:var(--gb-btn-hbd)}'."\n";

		return $css;
	}
}
