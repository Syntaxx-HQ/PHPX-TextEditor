<?php

use Syntaxx\PHPX\Framework\Component;
use Syntaxx\PHPX\Framework\Runtime;

require_once __DIR__ . "/Components/Icons.php";
require_once __DIR__ . "/Components/QuickAccess.php";
require_once __DIR__ . "/Components/Ribbon.php";
require_once __DIR__ . "/Components/EditorApp.php";

// Mount the editor into #root, like createRoot(...).render(<EditorApp />).
$window = new Vrzno();
$root = $window->document->getElementById("root");

Runtime::createRoot($root)->render(Component::create("EditorApp", [], []));
