const { test, expect } = require('@playwright/test');

// E2E for the WebWord ribbon editor. Proves the fiber engine's guarantees in a
// real browser: controlled-input focus retention, contentEditable caret held
// while the live counter re-renders, rich-text formatting on the selection, and
// ribbon tab switching driven by state.

test.beforeEach(async ({ page }) => {
    await page.goto('/');
    await expect(page.getByTestId('surface')).toBeVisible({ timeout: 30000 });
});

test('renders the ribbon shell', async ({ page }) => {
    await expect(page.getByTestId('tabs').locator('.tab')).toHaveCount(4);
    await expect(page.locator('.tab.active')).toHaveText('Home');
    // Home group labels.
    const labels = await page.locator('.group-label').allTextContents();
    expect(labels).toEqual(expect.arrayContaining(['Clipboard', 'Font', 'Paragraph', 'Editing']));
    // Default document content from the mockup.
    await expect(page.locator('.page h1')).toContainText('WebWord');
    await expect(page.getByTestId('stats')).toContainText('words');
});

test('controlled document name keeps focus on every keystroke', async ({ page }) => {
    const name = page.getByTestId('doc-name');
    await name.click();
    await name.press('End');
    await name.pressSequentially('-draft', { delay: 40 });

    await expect(name).toHaveValue('Document1-draft');
    const focused = await page.evaluate(
        () => document.activeElement && document.activeElement.getAttribute('data-testid')
    );
    expect(focused).toBe('doc-name');
});

test('contentEditable keeps caret while the live counter re-renders', async ({ page }) => {
    const surface = page.getByTestId('surface');
    const before = await page.getByTestId('stats').textContent();

    await surface.click();
    await page.keyboard.press('Control+End');
    await page.keyboard.type(' freshwords here', { delay: 30 });

    const focused = await page.evaluate(
        () => document.activeElement && document.activeElement.getAttribute('data-testid') === 'surface'
    );
    expect(focused).toBe(true);
    await expect(surface).toContainText('freshwords here');
    expect(await page.getByTestId('stats').textContent()).not.toBe(before);
});

test('bold formatting applies to the selection', async ({ page }) => {
    const surface = page.getByTestId('surface');
    await surface.click();
    await page.keyboard.press('Control+End');
    for (let i = 0; i < 5; i++) {
        await page.keyboard.press('Shift+ArrowLeft');
    }
    const selected = await page.evaluate(() => (window.getSelection() || '').toString());
    expect(selected.length).toBeGreaterThan(0);

    await page.getByTestId('fmt-bold').click();

    const html = await surface.evaluate((el) => el.innerHTML);
    expect(html).toMatch(/<(b|strong)\b|font-weight\s*:\s*(bold|700)/i);
    const stillFocused = await page.evaluate(
        () => document.activeElement && document.activeElement.getAttribute('data-testid') === 'surface'
    );
    expect(stillFocused).toBe(true);
});

test('switching ribbon tabs swaps the controls', async ({ page }) => {
    await expect(page.getByTestId('fmt-bold')).toBeVisible();

    await page.getByTestId('tab-Insert').click();
    await expect(page.getByTestId('ins-table')).toBeVisible();
    await expect(page.getByTestId('fmt-bold')).toHaveCount(0);

    await page.getByTestId('tab-Home').click();
    await expect(page.getByTestId('fmt-bold')).toBeVisible();
});

test('AutoSave toggle flips state', async ({ page }) => {
    const toggle = page.getByTestId('autosave');
    await expect(page.locator('.autosave')).toContainText('Off');
    await toggle.click();
    await expect(page.locator('.autosave')).toContainText('On');
});
