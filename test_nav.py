from playwright.sync_api import sync_playwright

with sync_playwright() as p:
    browser = p.chromium.launch(headless=True)
    page = browser.new_page()

    # We can just check the homepage instead since it's the default and requires no login for the header.
    page.goto("http://localhost:8000/?page=home")

    print("Navigating to home...")
    page.screenshot(path="home_after_nav_changes.png", full_page=True)

    # Verify the DOM
    # 1. Nav class
    nav_elem = page.locator('nav.main-nav')
    print("Nav aria-label:", nav_elem.get_attribute("aria-label"))

    # 2. aria-current
    dashboard_link = page.locator('nav.main-nav a.is-active')
    print("Active link text:", dashboard_link.inner_text())
    print("Active link aria-current:", dashboard_link.get_attribute("aria-current"))

    browser.close()
