<?php
function category_icon(string $title): array
{
    $icons = [
        'battery' => [
            'fa' => 'fa-battery-full',
            'keywords' => ['batter', 'cell', 'accumulator'],
            'svg' => '<rect x="2.5" y="7" width="16" height="10" rx="2"/><path d="M21.5 10.5v3"/><path d="M6.5 10v4M10 10v4M13.5 10v4"/>',
        ],
        'charger' => [
            'fa' => 'fa-plug',
            'keywords' => ['charg', 'power', 'cable', 'adapter'],
            'svg' => '<path d="M13 2.5 5.5 13.5H12l-1 8 7.5-11H12z"/>',
        ],
        'audio' => [
            'fa' => 'fa-headphones',
            'keywords' => ['audio', 'sound', 'speaker', 'headphone', 'earbud', 'music'],
            'svg' => '<path d="M4 15v-3a8 8 0 0 1 16 0v3"/><rect x="2.5" y="14" width="5" height="7" rx="2"/><rect x="16.5" y="14" width="5" height="7" rx="2"/>',
        ],
        'accessory' => [
            'fa' => 'fa-gamepad',
            'keywords' => ['accessor', 'mouse', 'keyboard', 'storage', 'memory'],
            'svg' => '<rect x="6" y="2.5" width="12" height="19" rx="6"/><path d="M12 6.5v4"/>',
        ],
        'gadget' => [
            'fa' => 'fa-mobile',
            'keywords' => ['gadget', 'watch', 'smart', 'device'],
            'svg' => '<rect x="6" y="6" width="12" height="12" rx="3"/><path d="M9 6l.8-3.5h4.4L15 6M9 18l.8 3.5h4.4L15 18"/><path d="M12 9.5V12l1.5 1.5"/>',
        ],
        'phone' => [
            'keywords' => ['phone', 'mobile', 'tablet'],
            'svg' => '<rect x="6.5" y="2.5" width="11" height="19" rx="2.5"/><path d="M11 18.5h2"/>',
        ],
        'computer' => [
            'keywords' => ['laptop', 'computer', 'pc', 'monitor'],
            'svg' => '<rect x="4" y="4.5" width="16" height="11" rx="1.5"/><path d="M2 19.5h20"/>',
        ],
    ];
    $lower = mb_strtolower($title);
    $type = 'other';
    $fa = null;
    $svg = '<path d="M3 12V4.5A1.5 1.5 0 0 1 4.5 3H12l9 9-9 9z"/><circle cx="7.5" cy="7.5" r="1.5"/>';
    foreach ($icons as $name => $icon) {
        foreach ($icon['keywords'] as $keyword) {
            if (str_contains($lower, $keyword)) {
                $type = $name;
                $svg = $icon['svg'];
                $fa = $icon['fa'] ?? null;
                break 2;
            }
        }
    }
    if ($fa !== null) {
        return ['type' => $type, 'svg' => '<i class="fa ' . $fa . '" aria-hidden="true"></i>'];
    }
    return [
        'type' => $type,
        'svg' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $svg . '</svg>',
    ];
}
