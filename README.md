# Static preview build

A generated, static snapshot of the PHP website on the `main` branch. It is for temporary preview hosting only.

- **Vercel:** import this repository and select the `static-preview` branch. Set Framework Preset to "Other" and leave the build command empty. `vercel.json` provides clean URLs.
- **Netlify:** deploy this branch, or drag this folder onto Netlify Drop. Netlify serves `/about` from `about.html` automatically, and `_headers` is included.

This preview build sends a `noindex` header so that it does not compete with the real site in search results.

Regenerate it from `main` with:

```bash
php includes/export-static.php <dir>
```

Production hosting should use the PHP site on Apache.
