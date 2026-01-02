<?php

use Syntaxx\PHPX\Framework\Component;
use function Syntaxx\PHPX\Framework\useState;
use function Syntaxx\PHPX\Framework\useRef;
use function Syntaxx\PHPX\Framework\useEffect;

/**
 * The editor application and single source of truth.
 *
 * It deliberately stresses the fiber engine's hardest cases:
 *  - a controlled <input> for the document title (the classic "caret jumps on
 *    every keystroke" bug — now fixed by surgical patching + SelectionManager);
 *  - an uncontrolled contentEditable surface (a host boundary via
 *    dangerouslySetInnerHTML + ref) whose inner DOM the engine never diffs, so
 *    rich-text editing and the caret are left untouched;
 *  - a live word/char counter that re-renders the whole app on EVERY keystroke
 *    yet never disturbs the caret, because the surface's HTML prop is unchanged
 *    while typing and is only rewritten on tab switch;
 *  - keyed document tabs to exercise list reconciliation.
 */
function EditorApp()
{
    [$documents, $setDocuments] = useState([
        ['id' => 1, 'title' => 'Welcome', 'html' => '<h1>Welcome to PHPX</h1><p>Type here — your caret never jumps.</p>'],
        ['id' => 2, 'title' => 'Scratch', 'html' => '<p>A second document.</p>'],
    ]);
    [$activeId, $setActiveId] = useState(1);
    [$stats, $setStats] = useState(['words' => 0, 'chars' => 0]);
    $surfaceRef = useRef(null);
    $window = new Vrzno();

    $activeDoc = $documents[0];
    foreach ($documents as $d) {
        if ($d['id'] === $activeId) {
            $activeDoc = $d;
        }
    }

    $recomputeStats = function () use ($surfaceRef, $setStats) {
        $node = $surfaceRef->current;
        if ($node === null) {
            return;
        }
        $text = trim((string) $node->textContent);
        $chars = mb_strlen($text);
        $words = $text === '' ? 0 : count(preg_split('/\s+/', $text));
        $setStats(['words' => $words, 'chars' => $chars]);
    };

    // Recompute the counter after mount and whenever the active document changes
    // (i.e. after its content has been written into the surface).
    useEffect($recomputeStats, [$activeId]);

    $readActiveHtml = function () use ($surfaceRef) {
        $node = $surfaceRef->current;
        return $node === null ? null : (string) $node->innerHTML;
    };

    $handleInput = function ($e) use ($recomputeStats) {
        $recomputeStats();
    };

    $handleTitle = function ($e) use ($activeId, $setDocuments) {
        $val = (string) $e->target->value;
        $setDocuments(function ($docs) use ($activeId, $val) {
            foreach ($docs as &$d) {
                if ($d['id'] === $activeId) {
                    $d['title'] = $val;
                }
            }
            unset($d);
            return $docs;
        });
    };

    $selectTab = function ($id) use ($activeId, $readActiveHtml, $setDocuments, $setActiveId) {
        if ($id === $activeId) {
            return;
        }
        $html = $readActiveHtml();
        if ($html !== null) {
            $setDocuments(function ($docs) use ($activeId, $html) {
                foreach ($docs as &$d) {
                    if ($d['id'] === $activeId) {
                        $d['html'] = $html;
                    }
                }
                unset($d);
                return $docs;
            });
        }
        $setActiveId($id);
    };

    $addTab = function () use ($documents, $activeId, $readActiveHtml, $setDocuments, $setActiveId) {
        $html = $readActiveHtml();
        $ids = array_map(fn($d) => $d['id'], $documents);
        $newId = (count($ids) > 0 ? max($ids) : 0) + 1;
        $setDocuments(function ($docs) use ($activeId, $html, $newId) {
            if ($html !== null) {
                foreach ($docs as &$d) {
                    if ($d['id'] === $activeId) {
                        $d['html'] = $html;
                    }
                }
                unset($d);
            }
            $docs[] = ['id' => $newId, 'title' => 'Untitled', 'html' => '<p></p>'];
            return $docs;
        });
        $setActiveId($newId);
    };

    $closeTab = function ($id) use ($documents, $activeId, $setDocuments, $setActiveId) {
        if (count($documents) <= 1) {
            return;
        }
        $remaining = array_values(array_filter($documents, fn($d) => $d['id'] !== $id));
        $setDocuments($remaining);
        if ($id === $activeId) {
            $setActiveId($remaining[0]['id']);
        }
    };

    $applyFormat = function ($cmd, $arg = '') use ($window, $surfaceRef, $recomputeStats) {
        $surface = $surfaceRef->current;
        if ($surface !== null) {
            $surface->focus();
        }
        $window->document->execCommand($cmd, false, $arg);
        $recomputeStats();
    };

    return (
        <div className="editor">
            <Tabs
                documents={$documents}
                activeId={$activeId}
                onSelect={$selectTab}
                onClose={$closeTab}
                onAdd={$addTab}
            />
            <div className="title-row">
                <input
                    className="title-input"
                    type="text"
                    value={$activeDoc['title']}
                    onInput={$handleTitle}
                    data-testid="title-input"
                />
            </div>
            <Toolbar onCommand={$applyFormat} />
            <div
                className="surface"
                contentEditable="true"
                data-testid="surface"
                ref={$surfaceRef}
                onInput={$handleInput}
                dangerouslySetInnerHTML={['__html' => $activeDoc['html']]}
            />
            <div className="status">
                <span>Document: {$activeDoc['title']}</span>
                <span className="live" data-testid="stats">
                    {$stats['words']} words · {$stats['chars']} chars
                </span>
            </div>
        </div>
    );
}
