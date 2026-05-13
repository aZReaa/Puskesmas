## 2024-05-13 - Add visible indicators for required fields
**Learning:** Many form fields have the HTML `required` attribute, but they lack a visual indicator (like a red asterisk) for the user. Users may not know a field is required until they try to submit the form and see an error or browser validation message.
**Action:** Append a `<span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span>` to the labels of required fields, and add a quick hint at the top of the form, to improve form completion rates and accessibility.
