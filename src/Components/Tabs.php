<?php

use Syntaxx\PHPX\Framework\Component;

/**
 * Document tabs — a keyed list. Each tab is keyed by its document id so the
 * reconciler reuses (rather than recreates) tab nodes when documents are added,
 * closed or reordered. Clicking a tab selects it; clicking × closes it.
 *
 * Event delegation invokes only the nearest handler, so clicking × fires the
 * close handler without also triggering the tab's select handler.
 */
function Tabs($props)
{
    $documents = $props['documents'];
    $activeId = $props['activeId'];
    $onSelect = $props['onSelect'];
    $onClose = $props['onClose'];
    $onAdd = $props['onAdd'];

    $tabs = array_map(function ($d) use ($activeId, $onSelect, $onClose) {
        $cls = 'tab' . ($d['id'] === $activeId ? ' active' : '');
        return (
            <div
                className={$cls}
                key={$d['id']}
                data-testid={'tab-' . $d['id']}
                onClick={fn() => $onSelect($d['id'])}
            >
                <span>{$d['title']}</span>
                <button
                    className="close"
                    data-testid={'close-' . $d['id']}
                    onClick={fn() => $onClose($d['id'])}
                >×</button>
            </div>
        );
    }, $documents);

    return (
        <div className="tabs" data-testid="tabs">
            {$tabs}
            <button className="tab-add" data-testid="add-tab" onClick={fn() => $onAdd()}>+</button>
        </div>
    );
}
