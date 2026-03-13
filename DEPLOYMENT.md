# Deployment Guide

This Laravel application is configured to automatically deploy to shared hosting via FTP using GitHub Actions.

## Prerequisites

1. A shared hosting account with FTP/SFTP access
2. PHP 8.2 or higher on your hosting server
3. MySQL database on your hosting server
4. Composer and Node.js installed on your hosting server (or pre-built assets)

## GitHub Secrets Setup

Before the deployment workflow can run, you need to configure the following secrets in your GitHub repository:

### How to Add Secrets:
1. Go to your GitHub repository
2. Click on **Settings** → **Secrets and variables** → **Actions**
3. Click **New repository secret**
4. Add each of the following secrets:

### Required Secrets:

| Secret Name | Description | Example |
|-------------|-------------|---------|
| `FTP_SERVER` | Your FTP server hostname | `ftp.yourdomain.com` or `yourdomain.com` |
| `FTP_USERNAME` | Your FTP username | `username@yourdomain.com` |
| `FTP_PASSWORD` | Your FTP password | `your-ftp-password` |
| `FTP_SERVER_DIR` | Directory path on server (must end with /) | `/public_html/` or `/domains/yourdomain.com/public_html/` |

## Server Setup

### 1. Database Configuration

Create a MySQL database on your hosting control panel (cPanel) and note:
- Database name
- Database username
- Database password
- Database host (usually `localhost`)

### 2. Environment File

After the first deployment, you need to manually create a `.env` file on your server:

1. Connect to your server via FTP or File Manager
2. Navigate to your application root directory
3. Create a new file named `.env`
4. Copy the contents from `.env.example` and update with your production values:

```env
APP_NAME="Inventory Web Tutorial"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

# ... other settings
```

### 3. Generate Application Key

Run this command via SSH or use a PHP script to generate your `APP_KEY`:

```bash
php artisan key:generate
```

If you don't have SSH access, create a temporary PHP file on your server:

```php
<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->call('key:generate');
echo "Key generated! Check your .env file.";
```

### 4. Run Migrations

Via SSH:
```bash
php artisan migrate --force
php artisan db:seed --force
```

Or create a temporary migration script if no SSH access is available.

### 5. Set Permissions

Ensure the following directories are writable (755 or 775):
- `storage/`
- `storage/framework/`
- `storage/framework/cache/`
- `storage/framework/sessions/`
- `storage/framework/views/`
- `storage/logs/`
- `bootstrap/cache/`

### 6. Public Directory

Most shared hosting expects your public files in `public_html` or `www`. You have two options:

**Option A: Point document root to /public**
- Configure your domain's document root to point to `/public` subdirectory
- This is the recommended approach

**Option B: Move public contents**
- Move contents of `/public` to your web root
- Update `index.php` to adjust paths accordingly

## Deployment Workflow

The deployment happens automatically when you:

1. Push code to the `main` branch
2. Manually trigger the workflow from GitHub Actions tab

### What the Workflow Does:

1. ✅ Checks out your code
2. ✅ Sets up PHP 8.2 with required extensions
3. ✅ Sets up Node.js 20
4. ✅ Installs Composer dependencies (production only)
5. ✅ Installs NPM dependencies
6. ✅ Builds frontend assets (Vite)
7. ✅ Creates deployment package (excludes dev files)
8. ✅ Uploads to your FTP server

### Files Excluded from Deployment:

- `.git/` and `.github/`
- `node_modules/`
- `tests/`
- Development configuration files
- `.env` (you must create this manually on server)

## Manual Deployment

If you need to deploy manually:

1. Build your assets locally:
   ```bash
   npm install
   npm run build
   composer install --no-dev --optimize-autoloader
   ```

2. Upload files via FTP client (FileZilla, etc.)
3. Exclude: `.git`, `node_modules`, `tests`, `.env`

## Troubleshooting

### White Screen / 500 Error
- Check `.env` file exists and is configured correctly
- Verify `APP_KEY` is set
- Check file permissions on `storage/` and `bootstrap/cache/`
- Enable `APP_DEBUG=true` temporarily to see errors

### Assets Not Loading
- Ensure `APP_URL` in `.env` matches your domain
- Check that assets were built (`npm run build`)
- Verify `public/build/` directory exists

### Database Connection Error
- Verify database credentials in `.env`
- Check if database exists
- Confirm database user has proper permissions

### FTP Deployment Fails
- Verify all GitHub secrets are set correctly
- Check FTP credentials work with an FTP client
- Ensure `FTP_SERVER_DIR` ends with `/`

## Post-Deployment Tasks

After each deployment, you may need to:

1. Clear cache (if you have SSH access):
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

2. Run new migrations (if any):
   ```bash
   php artisan migrate --force
   ```

## Security Recommendations

1. ✅ Set `APP_DEBUG=false` in production
2. ✅ Use strong `APP_KEY`
3. ✅ Never commit `.env` to Git
4. ✅ Use HTTPS for your domain
5. ✅ Keep dependencies updated
6. ✅ Restrict database user permissions
7. ✅ Use strong FTP/database passwords

## Support

For issues with:
- **GitHub Actions**: Check the Actions tab in your repository
- **Laravel**: Visit [Laravel Documentation](https://laravel.com/docs)
- **Hosting**: Contact your hosting provider's support
