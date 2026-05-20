## 2024-05-20 - Adding confirmations to state toggling buttons
**Learning:** For actions like "Deactivate" inside a table listing, native HTML form submissions with an inline `onsubmit="return confirm(...)"` are very effective to prevent accidental clicks without requiring a heavy modal dependency. When injecting localized strings, remember to use proper JSON encoding and escaping.
**Action:** Always add native confirmation dialogs to destructive or state-altering inline form actions to prevent accidental changes, ensuring messages are safely escaped using `json_encode` in PHP templates.
