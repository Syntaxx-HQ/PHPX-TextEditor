# PHPX Text Editor

A Word-style WYSIWYG text editor built entirely with PHPX, running in the browser
as WebAssembly. It showcases the PHPX fiber reconciler: state updates patch only
the nodes that changed, so the editing caret and input focus survive re-renders —
the thing a full innerHTML-replacement runtime cannot do. The UI is mounted with a
React-like `createRoot()` / `render(<EditorApp />)` entry point.

## Features

- **Rich-text editing** — a `contentEditable` surface with live formatting.
- **Modern ribbon interface** — tabbed toolbar (Home / Insert / Layout) in the
  style of a contemporary word processor, with a quick-access bar; switching tabs
  swaps the controls.
- **Bold and inline formatting** applied to the current selection.
- **AutoSave toggle** — stateful control demonstrating hooks.
- **Focus & caret retention** — powered by the fiber engine's surgical DOM
  patching; typing never loses focus on a state update.
- **React-like mounting** — `Runtime::createRoot($root)->render(<EditorApp />)`.

## Prerequisites

- PHP 8.3 or higher
- Composer
- Node.js (for the Playwright test suite)
- A modern browser with WebAssembly support

## Installation

1. Clone the repository:
```bash
git clone https://github.com/Syntaxx-HQ/PHPX-TextEditor.git
cd PHPX-TextEditor
```

2. Install dependencies:
```bash
composer install
```

3. Build the WebAssembly bundle:
```bash
composer wasm
```

## Development

Start the development server:

```bash
composer serve
```

This serves the editor at `http://localhost:9911`.

## Project Structure

```
PHPX-TextEditor/
├── bootstrap.php             # WASM bootstrap (loaded by the browser runtime)
├── public/
│   ├── index.html            # HTML entry (contains <div id="root">)
│   ├── css/                  # Editor + ribbon styles
│   └── build/                # Compiled WebAssembly output (gitignored)
├── src/
│   ├── main.php              # Entry: createRoot(#root)->render(<EditorApp />)
│   └── Components/
│       ├── EditorApp.php     # Top-level editor component (state + layout)
│       ├── Ribbon.php        # Tabbed ribbon toolbar
│       ├── QuickAccess.php   # Quick-access bar
│       └── Icons.php         # Inline SVG icons
├── tests/e2e/                # Playwright tests
└── composer.json
```

## Available Scripts

- `composer wasm` — full production build (compile + pack + export)
- `composer wasm:dev` — development build with source maps
- `composer wasm:pack` — pack only
- `composer wasm:export` — export only
- `composer wasm:watch` — watch mode (auto-rebuild on file changes)
- `composer serve` — start the dev server at `http://localhost:9911`

## How It Works

```
1. PHPX components (JSX-in-PHP) are compiled to plain PHP and packed into a
   WebAssembly data bundle.
2. The browser boots the PHP-WASM runtime; main.php mounts the editor with
   createRoot(#root)->render(<EditorApp />).
3. User interactions update component state via hooks; the fiber reconciler
   diffs the tree and patches only the affected DOM nodes — so the
   contentEditable selection and caret are preserved across re-renders.
4. DOM access (selection, formatting) goes through the Vrzno JavaScript bridge.
```

## Testing

End-to-end tests (Playwright) cover rendering, typing into the editor, applying
bold formatting to a selection, switching ribbon tabs, and toggling AutoSave:

```bash
npm install
npm test
```

## License

This project is licensed under the MIT License — see the [LICENSE](LICENSE) file
for details.

## Acknowledgments

Built on the [PHPX Framework](https://github.com/Syntaxx-HQ/PHPX-Framework) and the
PHP-to-WebAssembly runtime with the Vrzno DOM bridge.
