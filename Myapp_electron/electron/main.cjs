const { app, BrowserWindow, dialog, shell } = require('electron');
const { spawn } = require('child_process');
const fs = require('fs');
const http = require('http');
const net = require('net');
const path = require('path');

let mainWindow;
let laravelProcess;

const projectRoot = path.resolve(__dirname, '..');
const phpOptions = ['-d', 'error_reporting=8191', '-d', 'display_errors=0'];

function resolvePhpBinary() {
  if (process.platform !== 'win32') {
    return 'php';
  }

  const bundledPhp = path.join(projectRoot, 'php', 'php.exe');
  if (fs.existsSync(bundledPhp)) {
    return bundledPhp;
  }

  return 'php.exe';
}

const phpBinary = resolvePhpBinary();

function readJsonIfExists(filePath) {
  if (!fs.existsSync(filePath)) {
    return {};
  }

  return JSON.parse(fs.readFileSync(filePath, 'utf8'));
}

function loadDesktopConfig() {
  const defaults = {
    mode: 'local',
    serverHost: '127.0.0.1',
    serverPort: null,
    serverUrl: null,
    publicUrl: null,
  };

  const configPaths = [
    path.join(projectRoot, 'desktop-config.json'),
    path.join(path.dirname(process.execPath), 'desktop-config.json'),
    path.join(app.getPath('userData'), 'desktop-config.json'),
  ];

  return configPaths.reduce((config, configPath) => {
    return { ...config, ...readJsonIfExists(configPath) };
  }, defaults);
}

function getLanAddress() {
  const interfaces = require('os').networkInterfaces();

  for (const addresses of Object.values(interfaces)) {
    for (const address of addresses || []) {
      if (address.family === 'IPv4' && !address.internal) {
        return address.address;
      }
    }
  }

  return '127.0.0.1';
}

function ensureRuntimeFiles() {
  const storageDirs = [
    path.join(projectRoot, 'storage', 'logs'),
    path.join(projectRoot, 'storage', 'framework', 'cache'),
    path.join(projectRoot, 'storage', 'framework', 'sessions'),
    path.join(projectRoot, 'storage', 'framework', 'views'),
    path.join(projectRoot, 'database'),
  ];

  storageDirs.forEach((dir) => fs.mkdirSync(dir, { recursive: true }));

  const sqlitePath = path.join(projectRoot, 'database', 'database.sqlite');
  if (!fs.existsSync(sqlitePath)) {
    fs.closeSync(fs.openSync(sqlitePath, 'w'));
  }

  return sqlitePath;
}

function runtimeEnv(appUrl, sqlitePath) {
  return {
    ...process.env,
    APP_ENV: 'local',
    APP_DEBUG: 'false',
    APP_URL: appUrl,
    DB_CONNECTION: 'sqlite',
    DB_DATABASE: sqlitePath,
    CACHE_DRIVER: 'file',
    QUEUE_CONNECTION: 'sync',
    SESSION_DRIVER: 'file',
  };
}

function runArtisan(args, env) {
  return new Promise((resolve, reject) => {
    const child = spawn(phpBinary, [...phpOptions, 'artisan', ...args], {
      cwd: projectRoot,
      env,
      windowsHide: true,
    });

    let output = '';
    child.stdout.on('data', (data) => {
      output += data.toString();
    });
    child.stderr.on('data', (data) => {
      output += data.toString();
    });
    child.on('error', (error) => reject(error));
    child.on('close', (code) => {
      if (code === 0) {
        resolve(output);
      } else {
        reject(new Error(output || `php artisan ${args.join(' ')} failed with code ${code}`));
      }
    });
  });
}

function getFreePort(host = '127.0.0.1') {
  return new Promise((resolve, reject) => {
    const server = net.createServer();
    server.unref();
    server.on('error', reject);
    server.listen(0, host, () => {
      const { port } = server.address();
      server.close(() => resolve(port));
    });
  });
}

function waitForServer(url, attempts = 80) {
  return new Promise((resolve, reject) => {
    let remaining = attempts;

    const check = () => {
      const request = http.get(url, (response) => {
        response.resume();
        resolve();
      });

      request.on('error', () => {
        remaining -= 1;
        if (remaining <= 0) {
          reject(new Error(`Laravel server did not start at ${url}`));
          return;
        }
        setTimeout(check, 250);
      });
    };

    check();
  });
}

function startLaravel(host, port, env) {
  laravelProcess = spawn(
    phpBinary,
    [...phpOptions, 'artisan', 'serve', `--host=${host}`, `--port=${port}`],
    {
      cwd: projectRoot,
      env,
      windowsHide: true,
    }
  );

  laravelProcess.on('error', (error) => {
    showStartupError(error);
  });
}

function createWindow(url) {
  mainWindow = new BrowserWindow({
    width: 1280,
    height: 820,
    minWidth: 1024,
    minHeight: 680,
    title: 'Stock Management Project',
    webPreferences: {
      contextIsolation: true,
      nodeIntegration: false,
    },
  });

  mainWindow.webContents.setWindowOpenHandler(({ url: targetUrl }) => {
    shell.openExternal(targetUrl);
    return { action: 'deny' };
  });

  mainWindow.loadURL(url);
}

function showStartupError(error) {
  dialog.showErrorBox(
    'Cannot start local app',
    [
      'The desktop app could not start Laravel.',
      '',
      'Make sure PHP is installed on Windows and available in PATH.',
      'If SQLite is disabled in PHP, enable the pdo_sqlite extension.',
      '',
      String(error.message || error),
    ].join('\n')
  );
  app.quit();
}

async function boot() {
  try {
    const config = loadDesktopConfig();

    if (config.mode === 'client') {
      if (!config.serverUrl) {
        throw new Error('desktop-config.json uses client mode but serverUrl is missing.');
      }

      createWindow(config.serverUrl);
      return;
    }

    const isServerMode = config.mode === 'server';
    const host = isServerMode ? (config.serverHost || '0.0.0.0') : '127.0.0.1';
    const port = config.serverPort || await getFreePort(host);
    const publicUrl = config.publicUrl || (
      isServerMode
        ? `http://${getLanAddress()}:${port}`
        : `http://127.0.0.1:${port}`
    );
    const waitUrl = `http://127.0.0.1:${port}`;

    const sqlitePath = ensureRuntimeFiles();
    const env = runtimeEnv(publicUrl, sqlitePath);

    await runArtisan(['migrate', '--force'], env);
    await runArtisan(['db:seed', '--force'], env);
    await runArtisan(['storage:link'], env).catch(() => null);

    startLaravel(host, port, env);
    await waitForServer(waitUrl);
    createWindow(publicUrl);
  } catch (error) {
    showStartupError(error);
  }
}

app.whenReady().then(boot);

app.on('window-all-closed', () => {
  if (laravelProcess) {
    laravelProcess.kill();
  }
  app.quit();
});

app.on('before-quit', () => {
  if (laravelProcess) {
    laravelProcess.kill();
  }
});
