## 2024-06-25 - Safe Injection of Dynamic Strings in Inline JavaScript
**Learning:** When adding native confirmation dialogs (`onsubmit="return confirm(...);"`) that contain dynamic data (like a user's name), directly interpolating PHP variables can break the HTML attribute or introduce XSS vulnerabilities if the string contains quotes.
**Action:** Use a combination of `json_encode` to safely convert the PHP string to a valid JavaScript string literal, and then wrap the output in the application's HTML escaping function (e.g., `e()`) before injecting it into the HTML attribute.
