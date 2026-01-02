const { defineConfig, devices } = require('@playwright/test');

// E2E config for the PHPX editor. The app boots PHP-in-WASM in the browser,
// which takes a few seconds, so timeouts are generous and tests wait for the
// editor surface to appear before asserting.
module.exports = defineConfig({
    testDir: './tests/e2e',
    timeout: 60000,
    expect: { timeout: 30000 },
    fullyParallel: false,
    workers: 1,
    reporter: 'line',
    use: {
        baseURL: 'http://localhost:9911',
        trace: 'retain-on-failure',
    },
    projects: [
        { name: 'chromium', use: { ...devices['Desktop Chrome'] } },
    ],
    webServer: {
        command: 'php -S localhost:9911 -t public',
        port: 9911,
        reuseExistingServer: true,
        timeout: 30000,
    },
});
