# Setup Instructions

## Quick Setup Guide

### 1. Install Dependencies
```bash
composer install
```

### 2. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup
Edit `.env` file with your database credentials, then:
```bash
php artisan migrate
php artisan db:seed
```

### 4. Storage Setup
```bash
php artisan storage:link
mkdir -p storage/app/public/projects
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 5. Web Server Configuration

#### For Apache
Ensure mod_rewrite is enabled and your virtual host points to the `public` directory.

#### For Nginx
```
root /var/www/html/Portfolio/public;

location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    include fastcgi_params;
}
```

## Default Login Credentials

After running the seeder:
- **Email:** admin@example.com
- **Password:** password

⚠️ **Change these immediately after first login!**

## Next Steps

1. Login to admin panel at `/admin/login`
2. Update your profile settings
3. Add your projects, skills, and experience
4. Customize the design as needed

## Troubleshooting

### Permission Issues
```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Storage Link Issues
```bash
php artisan storage:link
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

