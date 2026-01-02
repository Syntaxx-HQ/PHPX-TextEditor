<?php

use Syntaxx\PHPX\Framework\Component;

/**
 * Formatting toolbar. Each button applies a rich-text command to the live
 * selection in the contentEditable surface.
 *
 * onMouseDown preventDefault is the key detail: it stops the button from
 * stealing focus, so the caret/selection inside the editor is preserved when
 * the command runs on click.
 */
function Toolbar($props)
{
    $onCommand = $props['onCommand'];

    $btn = function ($label, $cmd, $arg, $testid) use ($onCommand) {
        return (
            <button
                className="tool"
                data-testid={$testid}
                onMouseDown={fn($e) => $e->preventDefault()}
                onClick={fn() => $onCommand($cmd, $arg)}
            >
                {$label}
            </button>
        );
    };

    return (
        <div className="toolbar" data-testid="toolbar">
            {$btn('B', 'bold', '', 'fmt-bold')}
            {$btn('I', 'italic', '', 'fmt-italic')}
            {$btn('U', 'underline', '', 'fmt-underline')}
            {$btn('H1', 'formatBlock', '<h1>', 'fmt-h1')}
            {$btn('• List', 'insertUnorderedList', '', 'fmt-list')}
        </div>
    );
}
