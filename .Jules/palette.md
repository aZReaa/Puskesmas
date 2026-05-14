## 2024-05-14 - Inline Form JS Confirmation Escaping
**Learning:** When injecting dynamic strings (like user names) into inline JavaScript event handlers (like `onsubmit="return confirm(...)"`) within HTML attributes, `json_encode` alone is not enough, as its double quotes will break the HTML attribute. It must be combined with HTML escaping.
**Action:** Use a combination of JS string encoding and HTML escaping: `confirm(<?= e(json_encode('Message ' . $dynamicVar)) ?>);` to safely render inline JS confirmation dialogs.
