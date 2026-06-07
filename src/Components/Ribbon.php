<?php

use Syntaxx\PHPX\Framework\Component;

/**
 * The ribbon: a tab strip (File / Home / Insert / Layout) plus the grouped
 * controls for the active tab. Every command goes through $actions so the
 * editor owns selection handling. Buttons use onMouseDown preventDefault so the
 * document selection survives the click and formatting applies to it.
 */
function Ribbon($props)
{
    $activeTab = $props['activeTab'];
    $onTab = $props['onTab'];
    $actions = $props['actions'];
    $fontFamily = $props['fontFamily'];
    $fontSize = $props['fontSize'];
    $onFont = $props['onFont'];
    $onSize = $props['onSize'];

    // Small icon command button.
    $tbtn = function ($icon, $title, $testid, $cmd, $arg = '') use ($actions) {
        return (
            <button className="btn" title={$title} data-testid={$testid}
                onMouseDown={fn($e) => $e->preventDefault()}
                onClick={fn() => $actions['exec']($cmd, $arg)}>{wwIcon($icon)}</button>
        );
    };

    $group = function ($label, $body) {
        return (
            <div className="group">
                <div className="group-body">{$body}</div>
                <div className="group-label">{$label}</div>
            </div>
        );
    };

    $tabNames = ['File', 'Home', 'Insert', 'Layout'];
    $tabEls = array_map(function ($name) use ($activeTab, $onTab) {
        $cls = 'tab' . ($name === $activeTab ? ' active' : '');
        return (
            <button className={$cls} data-testid={'tab-' . $name} onClick={fn() => $onTab($name)}>{$name}</button>
        );
    }, $tabNames);

    // ---- Tab content ----
    $groups = [];

    if ($activeTab === 'Home') {
        $fonts = ['Arial', 'Calibri', 'Times New Roman', 'Georgia', 'Courier New', 'Verdana'];
        $sizes = ['8', '9', '10', '11', '12', '14', '16', '18', '24', '36', '48'];

        $clipboard = (
            <button className="btn-lg" title="Paste" data-testid="paste"
                onMouseDown={fn($e) => $e->preventDefault()}
                onClick={fn() => $actions['paste']()}>
                {wwIcon('paste')}<span className="lbl">Paste</span>
            </button>
        );

        $font = (
            <div className="col">
                <div className="row">
                    <div className="select font">
                        <select data-testid="font-family" onChange={fn($e) => $onFont($e->target->value)}>
                            {array_map(fn($f) => <option value={$f} selected={$f === $fontFamily}>{$f}</option>, $fonts)}
                        </select>
                    </div>
                    <div className="select size">
                        <select data-testid="font-size" onChange={fn($e) => $onSize($e->target->value)}>
                            {array_map(fn($s) => <option value={$s} selected={$s === $fontSize}>{$s}</option>, $sizes)}
                        </select>
                    </div>
                </div>
                <div className="row">
                    <button className="btn bold" title="Bold" data-testid="fmt-bold"
                        onMouseDown={fn($e) => $e->preventDefault()} onClick={fn() => $actions['exec']('bold', '')}>B</button>
                    <button className="btn italic" title="Italic" data-testid="fmt-italic"
                        onMouseDown={fn($e) => $e->preventDefault()} onClick={fn() => $actions['exec']('italic', '')}>I</button>
                    <button className="btn underline" title="Underline" data-testid="fmt-underline"
                        onMouseDown={fn($e) => $e->preventDefault()} onClick={fn() => $actions['exec']('underline', '')}>U</button>
                    <button className="btn strike" title="Strikethrough" data-testid="fmt-strike"
                        onMouseDown={fn($e) => $e->preventDefault()} onClick={fn() => $actions['exec']('strikeThrough', '')}>S</button>
                    <button className="btn" title="Subscript" data-testid="fmt-sub"
                        onMouseDown={fn($e) => $e->preventDefault()} onClick={fn() => $actions['exec']('subscript', '')}>X<sub>2</sub></button>
                    <button className="btn" title="Superscript" data-testid="fmt-sup"
                        onMouseDown={fn($e) => $e->preventDefault()} onClick={fn() => $actions['exec']('superscript', '')}>X<sup>2</sup></button>
                    <button className="btn swatch" title="Font color" data-testid="fmt-color"
                        onMouseDown={fn($e) => $e->preventDefault()} onClick={fn() => $actions['exec']('foreColor', '#d23b3b')}>
                        A<span className="bar fg"></span>
                    </button>
                    <button className="btn swatch" title="Highlight" data-testid="fmt-highlight"
                        onMouseDown={fn($e) => $e->preventDefault()} onClick={fn() => $actions['exec']('hiliteColor', '#ffe14d')}>
                        <span className="hl"></span>
                    </button>
                </div>
            </div>
        );

        $paragraph = (
            <div className="row">
                {$tbtn('bullets', 'Bulleted list', 'fmt-ul', 'insertUnorderedList')}
                {$tbtn('numbers', 'Numbered list', 'fmt-ol', 'insertOrderedList')}
                {$tbtn('alignLeft', 'Align left', 'align-left', 'justifyLeft')}
                {$tbtn('alignCenter', 'Align center', 'align-center', 'justifyCenter')}
                {$tbtn('alignRight', 'Align right', 'align-right', 'justifyRight')}
                {$tbtn('alignJustify', 'Justify', 'align-justify', 'justifyFull')}
                {$tbtn('left', 'Decrease indent', 'indent-dec', 'outdent')}
                {$tbtn('right', 'Increase indent', 'indent-inc', 'indent')}
            </div>
        );

        $editing = (
            <button className="btn-lg" title="Clear formatting" data-testid="clear"
                onMouseDown={fn($e) => $e->preventDefault()}
                onClick={fn() => $actions['exec']('removeFormat', '')}>
                {wwIcon('clear')}<span className="lbl">Clear</span>
            </button>
        );

        $groups = [
            $group('Clipboard', $clipboard),
            $group('Font', $font),
            $group('Paragraph', $paragraph),
            $group('Editing', $editing),
        ];
    } elseif ($activeTab === 'Insert') {
        $tableHtml = '<table><tr><td>&nbsp;</td><td>&nbsp;</td></tr><tr><td>&nbsp;</td><td>&nbsp;</td></tr></table>';
        $imgHtml = '<img alt="placeholder" width="160" height="90" '
            . 'src="data:image/svg+xml;utf8,&lt;svg xmlns=&quot;http://www.w3.org/2000/svg&quot; width=&quot;160&quot; height=&quot;90&quot;&gt;&lt;rect width=&quot;160&quot; height=&quot;90&quot; fill=&quot;%23dfe3ea&quot;/&gt;&lt;/svg&gt;" />';
        $groups = [
            $group('Tables', $tbtn('table', 'Insert table', 'ins-table', 'insertHTML', $tableHtml)),
            $group('Illustrations', $tbtn('image', 'Insert image', 'ins-image', 'insertHTML', $imgHtml)),
            $group('Links', $tbtn('link', 'Insert link', 'ins-link', 'createLink', 'https://example.com')),
            $group('Symbols', $tbtn('hr', 'Horizontal rule', 'ins-hr', 'insertHorizontalRule')),
        ];
    } elseif ($activeTab === 'Layout') {
        $indent = (
            <div className="row">
                {$tbtn('left', 'Decrease indent', 'lay-outdent', 'outdent')}
                {$tbtn('right', 'Increase indent', 'lay-indent', 'indent')}
            </div>
        );
        $align = (
            <div className="row">
                {$tbtn('alignLeft', 'Align left', 'lay-left', 'justifyLeft')}
                {$tbtn('alignCenter', 'Align center', 'lay-center', 'justifyCenter')}
                {$tbtn('alignRight', 'Align right', 'lay-right', 'justifyRight')}
            </div>
        );
        $groups = [$group('Paragraph', $indent), $group('Alignment', $align)];
    } else { // File
        $file = (
            <div className="row">
                <button className="btn-lg" data-testid="file-new"
                    onMouseDown={fn($e) => $e->preventDefault()} onClick={fn() => $actions['newDoc']()}>
                    {wwIcon('image')}<span className="lbl">New</span>
                </button>
                <button className="btn-lg" data-testid="file-save"
                    onMouseDown={fn($e) => $e->preventDefault()} onClick={fn() => $actions['save']()}>
                    {wwIcon('save')}<span className="lbl">Save</span>
                </button>
            </div>
        );
        $groups = [$group('Document', $file)];
    }

    return (
        <div>
            <div className="tabs" data-testid="tabs">{$tabEls}</div>
            <div className="ribbon" data-testid="ribbon">{$groups}</div>
        </div>
    );
}
