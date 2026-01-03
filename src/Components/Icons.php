<?php

use Syntaxx\PHPX\Framework\Component;

/**
 * Inline line-icons. The SVG is injected as raw HTML via
 * dangerouslySetInnerHTML so the browser parses it in the SVG namespace
 * (document.createElement can't create real SVG nodes). Icons are static, so
 * the surrounding span is an uncontrolled host boundary — perfect for this.
 */
function wwIconSvg(string $name): string
{
    $open = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" '
        . 'stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">';
    $paths = [
        'save'    => '<path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/>',
        'undo'    => '<path d="M3 7v6h6"/><path d="M21 17a9 9 0 0 0-9-9 9 9 0 0 0-6.3 2.6L3 13"/>',
        'redo'    => '<path d="M21 7v6h-6"/><path d="M3 17a9 9 0 0 1 9-9 9 9 0 0 1 6.3 2.6L21 13"/>',
        'chevron' => '<path d="M6 9l6 6 6-6"/>',
        'paste'   => '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>',
        'bullets' => '<circle cx="4" cy="6" r="1.3"/><circle cx="4" cy="12" r="1.3"/><circle cx="4" cy="18" r="1.3"/><path d="M9 6h11M9 12h11M9 18h11"/>',
        'numbers' => '<path d="M10 6h10M10 12h10M10 18h10"/><text x="2.5" y="8" font-size="7" stroke="none" fill="currentColor">1</text><text x="2.5" y="14" font-size="7" stroke="none" fill="currentColor">2</text><text x="2.5" y="20" font-size="7" stroke="none" fill="currentColor">3</text>',
        'alignLeft'    => '<path d="M4 6h16M4 12h10M4 18h13"/>',
        'alignCenter'  => '<path d="M4 6h16M7 12h10M5 18h14"/>',
        'alignRight'   => '<path d="M4 6h16M10 12h10M7 18h13"/>',
        'alignJustify' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'left'    => '<path d="M15 6l-6 6 6 6"/>',
        'right'   => '<path d="M9 6l6 6-6 6"/>',
        'clear'   => '<path d="M7 21h11"/><path d="M5 16l4-4 8 8h-4z"/><path d="M9 12l5-5 4 4-5 5"/>',
        'table'   => '<rect x="3" y="4" width="18" height="16" rx="1"/><path d="M3 10h18M3 15h18M9 4v16M15 4v16"/>',
        'image'   => '<rect x="3" y="4" width="18" height="16" rx="1"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="M21 16l-5-5-7 7"/>',
        'link'    => '<path d="M10 13a5 5 0 0 0 7 0l2-2a5 5 0 0 0-7-7l-1 1"/><path d="M14 11a5 5 0 0 0-7 0l-2 2a5 5 0 0 0 7 7l1-1"/>',
        'hr'      => '<path d="M4 12h16"/>',
    ];
    return $open . ($paths[$name] ?? '') . '</svg>';
}

function wwIcon(string $name)
{
    return Component::create('span', [
        'className' => 'ic',
        'dangerouslySetInnerHTML' => ['__html' => wwIconSvg($name)],
    ], []);
}
