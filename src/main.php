<?php

use Syntaxx\PHPX\Framework\Component;
use Syntaxx\PHPX\Framework\Runtime;

require_once __DIR__ . "/Components/Tabs.php";
require_once __DIR__ . "/Components/Toolbar.php";
require_once __DIR__ . "/Components/EditorApp.php";

// Mount the editor into #root, just like createRoot(...).render(<EditorApp />).
$window = new Vrzno();
$root = $window->document->getElementById("root");

Runtime::createRoot($root)->render(Component::create("EditorApp", [], []));
