<?php

use Syntaxx\PHPX\Framework\Component;
use Syntaxx\PHPX\Framework\Runtime;

require_once __DIR__ . "/Components/Icons.php";
require_once __DIR__ . "/Components/QuickAccess.php";
require_once __DIR__ . "/Components/Ribbon.php";
require_once __DIR__ . "/Components/EditorApp.php";

// React-style createRoot shim.
function createRoot($root) {
    return Runtime::createRoot($root);
}

// Using VRZNO to access the browser DOM.
$window = new Vrzno();
$root = $window->document->getElementById("root");

// PHPX equivalent of: createRoot(document.getElementById("root")).render(<EditorApp />);
createRoot($root)->render(<EditorApp />);
