# Electron Windows Build

This folder is a separate Electron-ready copy of `Myapp`.

## Requirements on Windows

- Node.js LTS
- PHP 8.1 or newer available in `PATH`
- PHP extension `pdo_sqlite` enabled

The Electron launcher uses SQLite locally at `database/database.sqlite`, so MySQL is not required for desktop mode.

If you want to bundle PHP with the app later, place `php.exe` inside:

```text
php/php.exe
```

The launcher will use that bundled PHP first. If it is missing, it will use `php.exe` from Windows `PATH`.

## Run in development

```bash
npm install
npm run desktop
```

## Build Windows installer

```bash
npm run dist:win
```

The installer output will be created in:

```text
release/
```

## Same Data on Multiple PCs in the Same WiFi

Use one PC as the server, and all other PCs as clients.

### 1. Server PC

Find the server PC IP address on Windows:

```bat
ipconfig
```

Use the IPv4 address from the WiFi adapter, for example:

```text
192.168.1.10
```

Create a file named `desktop-config.json` next to the installed app exe, or inside the project root during development:

```json
{
    "mode": "server",
    "serverHost": "0.0.0.0",
    "serverPort": 8000,
    "serverUrl": null,
    "publicUrl": "http://192.168.1.10:8000"
}
```

Replace `192.168.1.10` with the real server PC IP.

Windows Firewall must allow the app or port `8000`.

### 2. Client PCs

Create a file named `desktop-config.json` next to the installed app exe:

```json
{
    "mode": "client",
    "serverHost": "127.0.0.1",
    "serverPort": null,
    "serverUrl": "http://192.168.1.10:8000",
    "publicUrl": null
}
```

Replace `192.168.1.10` with the server PC IP.

In client mode, Electron does not start Laravel or SQLite. It only opens the server app, so every PC uses the same data.

### Important

- Keep the server PC powered on while clients are working.
- Give the server PC a fixed IP in the router, or the client config must be updated when the IP changes.
- This WiFi sharing mode uses the server PC storage for uploads and images.

## Default Login

```text
Email: admin@stock.com
Password: 12345678
```

## Notes

- Electron starts Laravel with `php artisan serve` on a free local port.
- Before opening the window, it runs migrations and seeders automatically.
- The original `Myapp` folder was not modified.
