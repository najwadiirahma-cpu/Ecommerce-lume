# Lume Jewellery - Hosting Setup Guide

This guide will help you deploy your Lume Jewellery e-commerce application to a hosting environment.

## 📋 Pre-Deployment Checklist

### 1. Database Setup
- [ ] Create a MySQL database on your hosting control panel (cPanel/Plesk/etc.)
- [ ] Note down the database credentials:
  - Database Host (usually `localhost` or `127.0.0.1`)
  - Database Name
  - Database Username
  - Database Password

### 2. Import Database
- [ ] Access phpMyAdmin on your hosting
- [ ] Select your database
- [ ] Click "Import" tab
- [ ] Upload `database/jewellery_shop.sql` (or your database export file)
- [ ] Click "Go" to import

## 🔧 Configuration Steps

### Step 1: Update Database Configuration

Open `database/config.php` and update these lines with your hosting credentials:

```php
define('DB_HOST', 'your_hosting_db_host');     // e.g., 'localhost' or '127.0.0.1'
define('DB_USER', 'your_hosting_db_username'); // Your database username
define('DB_PASS', 'your_hosting_db_password'); // Your database password
define('DB_NAME', 'your_hosting_db_name');     // Your database name
```

**Alternative:** You can use the `database/config_hosting.php` template:
1. Copy `database/config_hosting.php`
2. Update the database credentials
3. Rename it to replace `database/config.php`

### Step 2: Handle index.php Redirect

The `index.html` file will automatically redirect to `index.php` for servers that don't use DirectoryIndex.

✅ **Already created:** `index.html` with automatic redirect to `index.php`

## 📤 Upload Files

### Using FTP/SFTP:
1. Connect to your hosting via FTP client (FileZilla, WinSCP, etc.)
2. Upload all files to your `public_html` or `www` directory
3. Ensure file permissions are correct (usually 644 for files, 755 for directories)

### Using File Manager:
1. Compress your project folder as `.zip`
2. Upload via hosting control panel File Manager
3. Extract in `public_html` or `www` directory

## 🔒 Security Recommendations

### For Nginx Hosting

If your hosting uses **Nginx**, ask your hosting provider to add this to your Nginx configuration:

```nginx
# Deny access to sensitive files
location ~ \.(sql|db|sqlite)$ {
    deny all;
}

location ~ /database/.*\.php$ {
    deny all;
}

location ~ /includes/.*\.php$ {
    deny all;
}

# Only allow index.php in root
location / {
    index index.php index.html;
    try_files $uri $uri/ /index.php?$query_string;
}

# PHP handling
location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php-fpm.sock;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}
```

### For Apache Hosting

The `.htaccess` file is already configured to:
- Protect sensitive files (`.sql`, `.db`, config files)
- Prevent directory listing
- Enable compression and caching

### Additional Security Steps

1. **Move Database File:** Delete or move `database/*.sql` outside the web root after importing
2. **Enable Error Logging:** In production, add to your PHP files:
```php
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '/path/to/error.log');
```

## 🧪 Testing

After deployment:

1. ✅ Visit your domain (should load `index.php`)
2. ✅ Test user registration
3. ✅ Test user login
4. ✅ Test product catalog (Rings, Earrings, Necklaces, Bracelets)
5. ✅ Test shopping cart
6. ✅ Test checkout process
7. ✅ Test admin panel login (`/admin`)

## ❓ Troubleshooting

### Database Connection Errors

**Error:** `Connection failed: SQLSTATE[HY000] [2002]`

**Solutions:**
1. Try changing `DB_HOST` from `localhost` to `127.0.0.1` (or vice versa)
2. Verify database credentials are correct
3. Check if MySQL service is running
4. Contact hosting support for correct database host

### index.php Not Loading

**Solutions:**
1. Ensure `index.html` exists and contains the redirect code
2. Check file permissions (should be 644)
3. Clear browser cache
4. Try accessing `yourdomain.com/index.php` directly

### Images Not Displaying

**Solutions:**
1. Check `uploads/` and `assets/` folder permissions (should be 755)
2. Verify image paths in database
3. Ensure images were uploaded correctly

### Admin Panel Not Working

**Solutions:**
1. Check `admin/` folder permissions
2. Verify admin user exists in database
3. Test database connection

## 🎉 Success!

Once everything is working:
- [ ] Test all features thoroughly
- [ ] Disable error display
- [ ] Enable error logging
- [ ] Set up regular database backups
- [ ] Monitor site performance

---

**Note:** This guide assumes standard shared hosting. For VPS or dedicated servers, you may have more control over server configuration.
