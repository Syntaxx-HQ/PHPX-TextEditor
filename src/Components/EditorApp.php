<?php

use Syntaxx\PHPX\Framework\Browser;
use Syntaxx\PHPX\Framework\Component;
use function Syntaxx\PHPX\Framework\useState;
use function Syntaxx\PHPX\Framework\useRef;
use function Syntaxx\PHPX\Framework\useEffect;

/**
 * WebWord — a Word-style ribbon editor and the integration showcase for the
 * fiber engine.
 *
 * The document page is an uncontrolled contentEditable host boundary: its HTML
 * is written once (and on New/Load) via dangerouslySetInnerHTML, never on every
 * keystroke, so the caret is never disturbed while the live word counter and
 * the rest of the chrome re-render. Toolbar commands run on the live selection
 * (preserved via onMouseDown preventDefault); font/size selects, which steal
 * focus, restore a saved range first.
 */
function EditorApp()
{
    $defaultHtml = '<h1>Welcome to <u>WebWord</u></h1>'
        . '<p>This is a feature-rich document editor with many capabilities similar to '
        . 'Microsoft Word. Start typing to create your document.</p>'
        . '<p><strong>Features include:</strong></p>'
        . '<ul>'
        . '<li>Rich text formatting (bold, italic, underline, etc.)</li>'
        . '<li>Font and size selection</li>'
        . '<li>Text alignment and indentation</li>'
        . '<li>Bulleted and numbered lists</li>'
        . '<li>Tables with full editing capabilities</li>'
        . '<li>Image insertion</li>'
        . '</ul>';

    [$activeTab, $setActiveTab] = useState('Home');
    [$autoSave, $setAutoSave] = useState(false);
    [$docName, $setDocName] = useState('Document1');
    [$fontFamily, $setFontFamily] = useState('Arial');
    [$fontSize, $setFontSize] = useState('12');
    [$docHtml, $setDocHtml] = useState($defaultHtml);
    [$stats, $setStats] = useState(['words' => 0, 'chars' => 0]);

    $surfaceRef = useRef(null);
    $rangeRef = useRef(null);
    $window = Browser::window();

    $recomputeStats = function () use ($surfaceRef, $setStats) {
        $node = $surfaceRef->current;
        if ($node === null) {
            return;
        }
        $text = trim((string) $node->textContent);
        $words = $text === '' ? 0 : count(preg_split('/\s+/', $text));
        $setStats(['words' => $words, 'chars' => mb_strlen($text)]);
    };

    // Compute the counter after mount and whenever the document is (re)loaded.
    useEffect($recomputeStats, [$docHtml]);

    // Track the live selection inside the page so font/size selects (which steal
    // focus) can restore it before applying.
    $saveSel = function () use ($window, $rangeRef) {
        $sel = $window->getSelection();
        if ($sel !== null && (int) ($sel->rangeCount ?? 0) > 0) {
            $rangeRef->current = $sel->getRangeAt(0);
        }
    };
    $restoreSel = function () use ($window, $surfaceRef, $rangeRef) {
        $s = $surfaceRef->current;
        if ($s !== null) {
            $s->focus();
        }
        $r = $rangeRef->current;
        if ($r !== null) {
            $sel = $window->getSelection();
            $sel->removeAllRanges();
            $sel->addRange($r);
        }
    };

    $handleInput = function ($e) use ($recomputeStats, $saveSel, $autoSave, $window, $surfaceRef) {
        $saveSel();
        $recomputeStats();
        if ($autoSave) {
            $s = $surfaceRef->current;
            if ($s !== null) {
                $window->localStorage->setItem('webword:doc', (string) $s->innerHTML);
            }
        }
    };

    $actions = [
        'exec' => function ($cmd, $arg = '') use ($window, $surfaceRef, $recomputeStats) {
            $s = $surfaceRef->current;
            if ($s !== null) {
                $s->focus();
            }
            $window->document->execCommand($cmd, false, $arg);
            $recomputeStats();
        },
        'paste' => function () use ($window, $surfaceRef) {
            $s = $surfaceRef->current;
            if ($s !== null) {
                $s->focus();
            }
            $window->document->execCommand('paste', false, '');
        },
        'save' => function () use ($window, $surfaceRef) {
            $s = $surfaceRef->current;
            if ($s !== null) {
                $window->localStorage->setItem('webword:doc', (string) $s->innerHTML);
            }
        },
        'newDoc' => function () use ($setDocHtml) {
            $setDocHtml('<p><br></p>');
        },
    ];

    $onFont = function ($font) use ($restoreSel, $window, $setFontFamily, $recomputeStats) {
        $setFontFamily($font);
        $restoreSel();
        $window->document->execCommand('fontName', false, $font);
        $recomputeStats();
    };

    $onSize = function ($pt) use ($restoreSel, $window, $surfaceRef, $setFontSize, $recomputeStats) {
        $setFontSize($pt);
        $restoreSel();
        // execCommand fontSize only takes 1-7; tag with 7, then rewrite to points.
        $window->document->execCommand('fontSize', false, '7');
        $s = $surfaceRef->current;
        if ($s !== null) {
            $fonts = $s->querySelectorAll('font[size="7"]');
            $len = (int) $fonts->length;
            for ($i = 0; $i < $len; $i++) {
                $f = $fonts->item($i);
                $f->removeAttribute('size');
                $f->style->fontSize = $pt . 'pt';
            }
        }
        $recomputeStats();
    };

    return (
        <div className="app">
            <QuickAccess
                autoSave={$autoSave}
                onToggleAutoSave={fn() => $setAutoSave(!$autoSave)}
                docName={$docName}
                onRename={$setDocName}
                actions={$actions}
            />
            <Ribbon
                activeTab={$activeTab}
                onTab={$setActiveTab}
                actions={$actions}
                fontFamily={$fontFamily}
                fontSize={$fontSize}
                onFont={$onFont}
                onSize={$onSize}
            />
            <div className="doc-area">
                <div
                    className="page"
                    contentEditable="true"
                    data-testid="surface"
                    ref={$surfaceRef}
                    onInput={$handleInput}
                    onKeyUp={$saveSel}
                    onMouseUp={$saveSel}
                    dangerouslySetInnerHTML={['__html' => $docHtml]}
                />
            </div>
            <div className="status">
                <span>Page 1 of 1</span>
                <span className="live" data-testid="stats">
                    {$stats['words']} words · {$stats['chars']} characters
                </span>
            </div>
        </div>
    );
}
