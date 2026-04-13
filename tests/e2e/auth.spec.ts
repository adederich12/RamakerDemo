import { test, expect } from '@playwright/test';

test.describe('Authentication', () => {
    test('guest is redirected to login from dashboard', async ({ page }) => {
        await page.goto('/dashboard');
        await expect(page).toHaveURL(/login/);
    });

    test('user can register a new account', async ({ page }) => {
        await page.goto('/register');
        await expect(page.getByRole('heading', { name: 'Register' })).toBeVisible();

        await page.getByLabel('Name').fill('Test User');
        await page.getByLabel('Email').fill(`test+${Date.now()}@example.com`);
        await page.getByLabel('Password', { exact: true }).fill('password123');
        await page.getByLabel('Confirm Password').fill('password123');
        await page.getByRole('button', { name: 'Register' }).click();

        await expect(page).toHaveURL(/dashboard/);
    });

    test('user can log in with valid credentials', async ({ page }) => {
        // Register first, then log out, then log back in
        const email = `login+${Date.now()}@example.com`;

        await page.goto('/register');
        await page.getByLabel('Name').fill('Login Test');
        await page.getByLabel('Email').fill(email);
        await page.getByLabel('Password', { exact: true }).fill('password123');
        await page.getByLabel('Confirm Password').fill('password123');
        await page.getByRole('button', { name: 'Register' }).click();
        await expect(page).toHaveURL(/dashboard/);

        // Log out
        await page.getByRole('button', { name: 'Login Test' }).click();
        await page.getByRole('menuitem', { name: 'Log Out' }).click();
        await expect(page).toHaveURL('/');

        // Log back in
        await page.goto('/login');
        await page.getByLabel('Email').fill(email);
        await page.getByLabel('Password').fill('password123');
        await page.getByRole('button', { name: 'Log in' }).click();

        await expect(page).toHaveURL(/dashboard/);
    });

    test('login fails with wrong password', async ({ page }) => {
        await page.goto('/login');
        await page.getByLabel('Email').fill('nobody@example.com');
        await page.getByLabel('Password').fill('wrongpassword');
        await page.getByRole('button', { name: 'Log in' }).click();

        await expect(page.getByText('These credentials do not match')).toBeVisible();
    });
});
