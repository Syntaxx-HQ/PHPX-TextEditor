<?php

/**
 * Application entry point, executed inside PHP-WASM in the browser.
 */

require __DIR__ . '/vendor/autoload.php';

// All hook helpers (useState/useEffect/useRef/useMemo/useCallback) are defined
// in the framework's autoloaded useState.php, so they are available here.
require_once __DIR__ . '/src/main.php';
