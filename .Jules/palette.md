## 2026-05-22 - Native JS confirm with PHP string injection
**Learning:** When adding native confirmation dialogues (onsubmit='return confirm(...)') that require dynamic PHP variables inside the message, relying solely on HTML escaping or raw string concatenation can break the HTML attribute or result in syntax errors. The safe and reliable pattern is combining  for proper string formatting and  for HTML attribute escaping.
**Action:** Use the pattern  for safe dynamic native dialogs in PHP views.
## 2024-05-22 - Native JS confirm with PHP string injection
**Learning:** When adding native confirmation dialogues (onsubmit="return confirm(...)") that require dynamic PHP variables inside the message, relying solely on HTML escaping or raw string concatenation can break the HTML attribute or result in syntax errors. The safe and reliable pattern is combining `json_encode` for proper string formatting and `e()` for HTML attribute escaping.
**Action:** Use the pattern `onsubmit="return confirm(<?= e(json_encode('Message ' . $variable)) ?>);"` for safe dynamic native dialogs in PHP views.
