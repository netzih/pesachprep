# Pesach Prep 2026

A simple, mobile-friendly family app to coordinate Pesach preparation — track inventory and assign jobs.

## Setup

1. Upload `index.html` and `api.php` to your web server
2. Make sure PHP is enabled on the server
3. Ensure the directory is writable (the app creates a `data.json` file automatically)
4. Open the URL in a browser and enter the password: `pesach86`

### File Permissions

The web server needs write permission to create and update `data.json`:

```bash
chmod 755 /path/to/pesachprep/
chmod 644 /path/to/pesachprep/api.php
chmod 644 /path/to/pesachprep/index.html
```

## Features

- **Inventory tab**: Track what you have and what you still need. Add quantity for missing items.
- **Jobs tab**: Tasks grouped by deadline. Family members can claim jobs by typing their name. Mark jobs done when complete.
- **Multi-device**: All family members see the same data (syncs every 10 seconds).
- **Mobile-first**: Designed for phone screens with large touch targets.

## Password

Default password: `pesach86` (can be changed in `api.php` on the `PASSWORD` line)
