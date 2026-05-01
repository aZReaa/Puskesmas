from playwright.sync_api import sync_playwright

with sync_playwright() as p:
    browser = p.chromium.launch()
    page = browser.new_page()
    page.goto('http://localhost:8000/index.php?page=login')
    page.fill('input[name="username"]', 'bidan')
    page.fill('input[name="password"]', 'bidan123')
    page.click('button[type="submit"]')
    page.wait_for_load_state('networkidle')
    page.screenshot(path='dashboard.png', full_page=True)
    browser.close()
