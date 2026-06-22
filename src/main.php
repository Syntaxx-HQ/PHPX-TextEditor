<?php

use Syntaxx\PHPX\Framework\Browser;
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

// Access the browser DOM via the framework's Browser seam (no direct Vrzno).
$root = Browser::document()->getElementById("root");

// PHPX equivalent of: createRoot(document.getElementById("root")).render(<EditorApp />);
createRoot($root)->render(<EditorApp />);
