## 2026-04-18 - Required Field Indicators using CSS :has()
**Learning:** This app frequently wraps form inputs and labels in a `.field` container. By using the modern CSS `:has()` selector, we can automatically append required asterisks to labels when their associated input has the `required` attribute. This avoids touching every single form file in the app.
**Action:** Use `:has(input[required]) label::after` pattern for forms in this design system.

## 2026-04-18 - Improved Focus Visibility
**Learning:** The app's links and buttons lacked clear visual indication during keyboard navigation. Adding a distinct `outline` with `outline-offset` using the `:focus-visible` pseudo-class significantly improves accessibility without affecting mouse users. Buttons with `border-radius: 999px` need specific focus ring border radius matching.
**Action:** Always ensure interactive elements have clear `:focus-visible` styles, matching their border radius where applicable.
