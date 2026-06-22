## 2023-10-27 - Add confirmation for destructive actions
**Learning:** Destructive actions like toggling active status should be wrapped in native confirmation dialogs to prevent accidental changes.
**Action:** Use native browser dialogs (onsubmit="return confirm('...');") for simple destructive forms where a full modal is overkill.
