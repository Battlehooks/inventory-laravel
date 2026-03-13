# Deployment Guide - Railway.app

This Laravel application is configured to automatically deploy to Railway.app with zero configuration.

## Prerequisites

1. A GitHub account
2. A Railway.app account (free tier available)
3. Your repository pushed to GitHub

## Quick Start Deployment

### 1. Connect to Railway

1. Go to [railway.app](https://railway.app)
2. Click **Start a New Project**
3. Select **Deploy from GitHub repo**
4. Authorize Railway to access your GitHub account
5. Select the `inventory-web-tutorial` repository
6. Railway will automatically detect it's a Laravel application and start deploying

### 2. Add Database

1. In your Railway project dashboard, click **+ New**
2. Select **Database** → **Add PostgreSQL** (or MySQL if preferred)
3. Railway will automatically create a database and set the `DATABASE_URL` environment variable

### 3. Configure Environment Variables

Railway auto-generates some variables, but you need to add Laravel-specific ones:

1. Go to your service → **Variables** tab
2. Click **+ New Variable** and add:

| Variable | Value | Notes |
|----------|-------|-------|
| `APP_NAME` | `Inventory Web Tutorial` | Your app name |
| `APP_ENV` | `production` | Environment |
| `APP_KEY` | Generate using command below | Laravel encryption key |
| `APP_DEBUG` | `false` | Disable debug in production |
| `APP_URL` | Your Railway URL | Will be provided after first deploy |
| `DB_CONNECTION` | `mysql` or `pgsql` | Match your database type |

**To generate APP_KEY:**
```bash
php artisan key:generate --show
```
Copy the output and paste it as the `APP_KEY` value.

### 4. Database Configuration (PostgreSQL)

If using Railway's PostgreSQL, the `DATABASE_URL` is automatically set. Laravel will parse it if you add this to your `config/database.php`:

Railway automatically provides these from `DATABASE_URL`:
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

### 5. Deploy

Railway automatically deploys when you:
- Push to your `main` branch (or configured branch)
- Manually trigger a deployment from the Railway dashboard

## What Railway Does Automatically

1. ✅ Detects Laravel application
2. ✅ Installs PHP 8.2+ with required extensions
3. ✅ Runs `composer install --optimize-autoloader --no-dev`
4. ✅ Runs `npm install && npm run build`
5. ✅ Runs migrations (`php artisan migrate --force`)
6. ✅ Caches config, routes, and views
7. ✅ Starts the application with `php artisan serve`
8. ✅ Provides HTTPS automatically
9. ✅ Auto-scales based on traffic (paid plans)

## Custom Configuration Files

This repository includes:

### `railway.json`
Configures build and deployment commands for Railway.

### `Procfile`
Defines the web process command.

## Deployment Workflow

Every push to `main` triggers:
1. Railway pulls latest code
2. Installs dependencies
3. Builds assets
4. Runs migrations
5. Caches configuration
6. Restarts the application
7. Health check verification

## Monitoring & Logs

### View Logs
1. Go to your Railway project
2. Click on your service
3. Click **Deployments** → Select deployment → **View Logs**

### Metrics
Railway provides:
- CPU usage
- Memory usage
- Network traffic
- Request metrics (paid plans)

## Custom Domain

### Add Your Domain
1. Go to your service → **Settings**
2. Scroll to **Domains**
3. Click **+ Custom Domain**
4. Enter your domain (e.g., `inventory.yourdomain.com`)
5. Add the CNAME record to your DNS provider as instructed
6. Update `APP_URL` environment variable to match your domain

## Database Management

### Run Migrations Manually
1. Go to your service → **Settings**
2. Scroll to **Deploy**
3. Add a one-time command:
   ```bash
   php artisan migrate --force
   ```

### Seed Database
```bash
php artisan db:seed --force
```

### Access Database
Railway provides a direct connection string in the **Connect** tab of your database service.

## Troubleshooting

### Application Error / 500
1. Check logs in Railway dashboard
2. Verify `APP_KEY` is set
3. Ensure database is connected
4. Check environment variables

### Assets Not Loading
1. Verify `APP_URL` matches your Railway domain
2. Check build logs to ensure `npm run build` succeeded
3. Verify `public/build/` directory exists in deployment

### Database Connection Error
1. Verify database service is running
2. Check `DATABASE_URL` or individual DB variables are set
3. Ensure database type matches `DB_CONNECTION`

### Build Fails
1. Check build logs for specific errors
2. Verify `composer.json` and `package.json` are valid
3. Ensure PHP version compatibility

### Migration Fails
1. Check if database is accessible
2. Verify migration files are valid
3. Check logs for specific SQL errors

## Rollback Deployment

1. Go to **Deployments** tab
2. Find the previous successful deployment
3. Click **⋮** → **Redeploy**

## Environment-Specific Settings

### Production (Railway)
```env
APP_ENV=production
APP_DEBUG=false
LOG_CHANNEL=stack
LOG_LEVEL=error
SESSION_DRIVER=database
QUEUE_CONNECTION=database
```

### Development (Local)
```env
APP_ENV=local
APP_DEBUG=true
LOG_CHANNEL=single
LOG_LEVEL=debug
```

## Cost Optimization

Railway free tier includes:
- $5 credit per month
- 500 hours of execution time
- 1GB RAM
- 1GB storage

**Tips:**
- Use sleep mode for development projects
- Monitor usage in Railway dashboard
- Optimize database queries
- Use caching effectively

## Security Best Practices

1. ✅ Never commit `.env` to Git
2. ✅ Set `APP_DEBUG=false` in production
3. ✅ Use strong `APP_KEY`
4. ✅ Enable HTTPS (automatic on Railway)
5. ✅ Restrict database access to Railway network
6. ✅ Keep dependencies updated
7. ✅ Use Railway's environment variables for secrets
8. ✅ Enable Railway's built-in DDoS protection

## CI/CD with GitHub Actions (Optional)

While Railway handles deployment automatically, you can add GitHub Actions for testing:

```yaml
name: Tests
on: [push, pull_request]
jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
      - run: composer install
      - run: php artisan test
```

## Support & Resources

- **Railway Docs**: [docs.railway.app](https://docs.railway.app)
- **Laravel Docs**: [laravel.com/docs](https://laravel.com/docs)
- **Railway Discord**: [discord.gg/railway](https://discord.gg/railway)
- **Railway Status**: [status.railway.app](https://status.railway.app)
