import { test, expect, Page } from '@playwright/test';

async function registerAndLogin(page: Page): Promise<string> {
    const email = `todo+${Date.now()}@example.com`;

    await page.goto('/register');
    await page.getByLabel('Name').fill('Todo User');
    await page.getByLabel('Email').fill(email);
    await page.getByLabel('Password', { exact: true }).fill('password123');
    await page.getByLabel('Confirm Password').fill('password123');
    await page.getByRole('button', { name: 'Register' }).click();
    await expect(page).toHaveURL(/dashboard/);

    return email;
}

test.describe('Todo Management', () => {
    test('authenticated user sees the todo list', async ({ page }) => {
        await registerAndLogin(page);

        await expect(page.getByPlaceholder('Add a new todo...')).toBeVisible();
        await expect(page.getByRole('button', { name: 'All' })).toBeVisible();
        await expect(page.getByRole('button', { name: 'Incomplete' })).toBeVisible();
        await expect(page.getByRole('button', { name: 'Done' })).toBeVisible();
    });

    test('user can add a new todo', async ({ page }) => {
        await registerAndLogin(page);

        await page.getByPlaceholder('Add a new todo...').fill('Buy milk');
        await page.getByRole('button', { name: 'Add' }).click();

        await expect(page.getByText('Buy milk')).toBeVisible();
    });

    test('empty todo title shows validation error', async ({ page }) => {
        await registerAndLogin(page);

        await page.getByRole('button', { name: 'Add' }).click();

        await expect(page.getByText('The title field is required')).toBeVisible();
    });

    test('user can mark a todo as complete', async ({ page }) => {
        await registerAndLogin(page);

        await page.getByPlaceholder('Add a new todo...').fill('Walk the dog');
        await page.getByRole('button', { name: 'Add' }).click();
        await expect(page.getByText('Walk the dog')).toBeVisible();

        const checkbox = page.locator('li').filter({ hasText: 'Walk the dog' }).locator('input[type="checkbox"]');
        await checkbox.click();

        await expect(page.locator('li').filter({ hasText: 'Walk the dog' }).locator('span')).toHaveClass(/line-through/);
    });

    test('filter by incomplete hides completed todos', async ({ page }) => {
        await registerAndLogin(page);

        // Add two todos
        await page.getByPlaceholder('Add a new todo...').fill('Incomplete task');
        await page.getByRole('button', { name: 'Add' }).click();

        await page.getByPlaceholder('Add a new todo...').fill('Done task');
        await page.getByRole('button', { name: 'Add' }).click();

        // Mark second one complete
        const checkbox = page.locator('li').filter({ hasText: 'Done task' }).locator('input[type="checkbox"]');
        await checkbox.click();
        await expect(page.locator('li').filter({ hasText: 'Done task' }).locator('span')).toHaveClass(/line-through/);

        // Filter to incomplete
        await page.getByRole('button', { name: 'Incomplete' }).click();

        await expect(page.getByText('Incomplete task')).toBeVisible();
        await expect(page.getByText('Done task')).not.toBeVisible();
    });

    test('filter by done shows only completed todos', async ({ page }) => {
        await registerAndLogin(page);

        await page.getByPlaceholder('Add a new todo...').fill('Still to do');
        await page.getByRole('button', { name: 'Add' }).click();

        await page.getByPlaceholder('Add a new todo...').fill('Finished');
        await page.getByRole('button', { name: 'Add' }).click();

        const checkbox = page.locator('li').filter({ hasText: 'Finished' }).locator('input[type="checkbox"]');
        await checkbox.click();

        await page.getByRole('button', { name: 'Done' }).click();

        await expect(page.getByText('Finished')).toBeVisible();
        await expect(page.getByText('Still to do')).not.toBeVisible();
    });

    test('user can edit a todo title', async ({ page }) => {
        await registerAndLogin(page);

        await page.getByPlaceholder('Add a new todo...').fill('Old title');
        await page.getByRole('button', { name: 'Add' }).click();

        await page.locator('li').filter({ hasText: 'Old title' }).getByTitle('Edit').click();
        await page.locator('input[type="text"]').last().fill('New title');
        await page.getByRole('button', { name: 'Save' }).click();

        await expect(page.getByText('New title')).toBeVisible();
        await expect(page.getByText('Old title')).not.toBeVisible();
    });

    test('user can delete a todo', async ({ page }) => {
        await registerAndLogin(page);

        await page.getByPlaceholder('Add a new todo...').fill('Delete me');
        await page.getByRole('button', { name: 'Add' }).click();
        await expect(page.getByText('Delete me')).toBeVisible();

        page.on('dialog', dialog => dialog.accept());
        await page.locator('li').filter({ hasText: 'Delete me' }).getByTitle('Delete').click();

        await expect(page.getByText('Delete me')).not.toBeVisible();
    });
});
