const { test, expect } = require('@playwright/test');

// These tests prove the fiber engine's headline guarantees in a real browser:
// focus/caret retention under re-render, an uncontrolled contentEditable
// surface that supports rich-text commands, and keyed list reconciliation that
// reuses (rather than recreates) DOM nodes.

test.beforeEach(async ({ page }) => {
    await page.goto('/');
    // Wait for PHP-WASM to boot and the editor to mount.
    await expect(page.getByTestId('surface')).toBeVisible({ timeout: 30000 });
});

test('renders the editor shell', async ({ page }) => {
    await expect(page.getByTestId('tabs')).toBeVisible();
    await expect(page.getByTestId('toolbar')).toBeVisible();
    await expect(page.getByTestId('tabs').locator('.tab')).toHaveCount(2);
    // useEffect computed the live word/char counter on mount.
    await expect(page.getByTestId('stats')).toContainText('words');
});

test('controlled title input keeps focus and caret on every keystroke', async ({ page }) => {
    const title = page.getByTestId('title-input');
    await title.click();
    await title.press('End');
    // Type char-by-char; each keystroke triggers setState -> full re-render.
    await title.pressSequentially('-X1-X2', { delay: 40 });

    // If focus were lost after the first keystroke (the historical bug), the
    // later characters would never land. All of them must be present...
    await expect(title).toHaveValue('Welcome-X1-X2');
    // ...and the input must still be the focused element.
    const focusedTestId = await page.evaluate(
        () => document.activeElement && document.activeElement.getAttribute('data-testid')
    );
    expect(focusedTestId).toBe('title-input');
});

test('contentEditable keeps caret while the live counter re-renders', async ({ page }) => {
    const surface = page.getByTestId('surface');
    const statsBefore = await page.getByTestId('stats').textContent();

    await surface.click();
    await page.keyboard.press('Control+End');
    await page.keyboard.type(' freshwords here', { delay: 30 });

    // Focus stayed in the editable surface throughout typing.
    const isSurfaceFocused = await page.evaluate(
        () => document.activeElement && document.activeElement.getAttribute('data-testid') === 'surface'
    );
    expect(isSurfaceFocused).toBe(true);

    await expect(surface).toContainText('freshwords here');
    // The surrounding UI re-rendered (counter changed) without disturbing the caret.
    const statsAfter = await page.getByTestId('stats').textContent();
    expect(statsAfter).not.toBe(statsBefore);
});

test('toolbar applies bold formatting to the selection', async ({ page }) => {
    const surface = page.getByTestId('surface');
    // Select the last few characters of the paragraph (normal weight, unlike
    // the bold-by-default <h1>) so that applying bold visibly turns them bold.
    await surface.click();
    await page.keyboard.press('Control+End');
    for (let i = 0; i < 5; i++) {
        await page.keyboard.press('Shift+ArrowLeft');
    }
    const selected = await page.evaluate(() => (window.getSelection() || '').toString());
    expect(selected.length).toBeGreaterThan(0);

    await page.getByTestId('fmt-bold').click();

    const html = await surface.evaluate((el) => el.innerHTML);
    // Chromium may emit <b>/<strong> or inline font-weight depending on mode.
    expect(html).toMatch(/<(b|strong)\b|font-weight\s*:\s*(bold|700)/i);
    // Focus returned to the surface (toolbar mousedown preventDefault).
    const isSurfaceFocused = await page.evaluate(
        () => document.activeElement && document.activeElement.getAttribute('data-testid') === 'surface'
    );
    expect(isSurfaceFocused).toBe(true);
});

test('keyed tabs reuse DOM nodes when a tab is added', async ({ page }) => {
    // Tag the existing tab-2 node with a property; if reconciliation reuses it
    // (keyed), the property survives. If it recreates the node, it is lost.
    const marked = await page.getByTestId('tab-2').evaluate((el) => {
        el.dataset.marker = 'keep-me';
        return el.dataset.marker;
    });
    expect(marked).toBe('keep-me');

    await page.getByTestId('add-tab').click();
    await expect(page.getByTestId('tabs').locator('.tab')).toHaveCount(3);

    const stillMarked = await page.getByTestId('tab-2').evaluate((el) => el.dataset.marker || null);
    expect(stillMarked).toBe('keep-me'); // same DOM node reused
});

test('switching and closing tabs swaps document content', async ({ page }) => {
    const surface = page.getByTestId('surface');
    await expect(surface).toContainText('Welcome to PHPX');

    await page.getByTestId('tab-2').click();
    await expect(surface).toContainText('A second document');

    await page.getByTestId('tab-1').click();
    await expect(surface).toContainText('Welcome to PHPX');

    // Closing the inactive tab removes it; one tab remains selectable.
    await page.getByTestId('close-2').click();
    await expect(page.getByTestId('tab-2')).toHaveCount(0);
    await expect(page.getByTestId('tabs').locator('.tab')).toHaveCount(1);
});
