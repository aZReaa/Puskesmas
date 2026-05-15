## 2024-05-24 - Javascript Confirmation Dialog in PHP Output
**Learning:** Using `<?= e(json_encode($string)) ?>` is a robust way to safely escape PHP strings that include single quotes or special characters when outputting them within an HTML element's inline JavaScript event handler (like `onclick="return confirm(...)"`).
**Action:** Always wrap dynamic messages destined for inline JavaScript inside HTML attributes using both `json_encode` and an HTML escaper to prevent syntax errors and XSS vulnerabilities.
