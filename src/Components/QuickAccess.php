<?php

use Syntaxx\PHPX\Framework\Component;

/**
 * The top quick-access bar: AutoSave toggle, save/undo/redo, and an editable
 * document name. The name is a controlled <input> so renaming exercises the
 * engine's controlled-input focus retention.
 */
function QuickAccess($props)
{
    $autoSave = $props['autoSave'];
    $onToggleAutoSave = $props['onToggleAutoSave'];
    $docName = $props['docName'];
    $onRename = $props['onRename'];
    $actions = $props['actions'];

    $toggleClass = 'toggle' . ($autoSave ? ' on' : '');

    return (
        <div className="quick">
            <div className="autosave">
                <span>AutoSave</span>
                <button
                    className={$toggleClass}
                    data-testid="autosave"
                    onMouseDown={fn($e) => $e->preventDefault()}
                    onClick={fn() => $onToggleAutoSave()}
                ><span className="knob"></span></button>
                <span>{$autoSave ? 'On' : 'Off'}</span>
            </div>

            <button className="qa-btn" title="Save" data-testid="qa-save"
                onMouseDown={fn($e) => $e->preventDefault()}
                onClick={fn() => $actions['save']()}>{wwIcon('save')}</button>
            <button className="qa-btn" title="Undo" data-testid="qa-undo"
                onMouseDown={fn($e) => $e->preventDefault()}
                onClick={fn() => $actions['exec']('undo', '')}>{wwIcon('undo')}</button>
            <button className="qa-btn" title="Redo" data-testid="qa-redo"
                onMouseDown={fn($e) => $e->preventDefault()}
                onClick={fn() => $actions['exec']('redo', '')}>{wwIcon('redo')}</button>

            <span className="spacer"></span>

            <div className="doc-title">
                <input
                    className="doc-name"
                    type="text"
                    data-testid="doc-name"
                    value={$docName}
                    onInput={fn($e) => $onRename($e->target->value)}
                />
                <span>{" \u{2013} WebWord"}</span>
            </div>
        </div>
    );
}
