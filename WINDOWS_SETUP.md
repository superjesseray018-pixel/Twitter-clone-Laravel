# Windows Setup Guide

## Prerequisites on Windows

### 1. PHP 8.2+
- Download from: https://www.php.net/downloads
- Or use XAMPP/WAMP which includes PHP

**Verify PHP:**
```powershell
php --version
```

### 2. Composer
- Download from: https://getcomposer.org/download/
- Run the installer

**Verify Composer:**
```powershell
composer --version
```

### 3. SQLite (Included with PHP)
- Usually comes pre-installed with PHP

---

## Step-by-Step Setup

### 1. Open PowerShell as Administrator

Press `Win + X`, select "Windows PowerShell (Admin)"

### 2. Navigate to Project

```powershell
cd c:\Users\user\Lasam_twitter-clone
```

### 3. Install Dependencies

```powershell
composer install
```

**Expected output:**
```
Installing dependencies from lock file
[packages installed]
```

### 4. Create SQLite Database File

```powershell
# Create empty database file
type nul > database/database.sqlite
```

### 5. Generate Application Key

```powershell
php artisan key:generate
```

**Expected output:**
```
Application key [base64:...] set successfully.
```

### 6. Run Database Migrations

```powershell
php artisan migrate
```

**Expected output:**
```
Migration table created successfully.
Migrating: 2024_12_02_000001_create_posts_table
...
Database migrations completed successfully.
```

### 7. Start Development Server

```powershell
php artisan serve
```

**Expected output:**
```
INFO  Server running on [http://127.0.0.1:8000].
```

### 8. Visit Application

Open browser and go to: **http://localhost:8000**

---

## Troubleshooting on Windows

### Issue: "PHP command not recognized"

**Solution:**
- Add PHP to system PATH
- Go to: Settings → System → Advanced System Settings → Environment Variables
- Add PHP installation directory to PATH
- Restart PowerShell

### Issue: "Composer command not recognized"

**Solution:**
- Composer should be in PATH automatically after installation
- If not, add: `C:\Users\[YourUsername]\AppData\Roaming\Composer\vendor\bin`
- Restart PowerShell

### Issue: "No such table: posts"

**Solution:**
```powershell
php artisan migrate
```

### Issue: "Application key has been generated"

**Solution:**
```powershell
php artisan key:generate
```

### Issue: "Port 8000 already in use"

**Solution:**
```powershell
# Use different port
php artisan serve --port=8001
```

### Issue: Permission denied errors

**Solution:**
- Run PowerShell as Administrator
- Make sure `storage/` folder is writable
- Check folder permissions

---

## Using XAMPP on Windows

If you're using XAMPP for local development:

### 1. Start XAMPP Control Panel
- Click "Apache" → Start
- Click "MySQL" → Start

### 2. Create Database

```powershell
# MySQL database instead of SQLite
mysql -u root -p
```

```sql
CREATE DATABASE twitter_clone;
EXIT;
```

### 3. Update .env File

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=twitter_clone
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Run Migrations

```powershell
php artisan migrate
```

---

## Useful PowerShell Commands

```powershell
# List all routes
php artisan route:list

# Clear application cache
php artisan cache:clear

# View all commands
php artisan list

# Interactive shell
php artisan tinker

# Reset database
php artisan migrate:fresh

# Check for errors
php artisan tinker
# In tinker:
> Post::all()
> User::count()
```

---

## First Time User Workflow

1. **Register Account**
   - Click "Register" button
   - Enter name, email, password
   - Click "Sign Up"

2. **Create Post**
   - Type in textarea: "What's happening!"
   - Click "Post"

3. **Interact with Posts**
   - Click heart to like
   - Click post to view details
   - Reply to posts
   - Edit/delete your own posts

---

## File Locations

```
📁 c:\Users\user\Lasam_twitter-clone\
├── 📁 app\
│   ├── 📁 Http\Controllers\
│   └── 📁 Models\
├── 📁 database\
│   └── 📁 migrations\
├── 📁 resources\
│   └── 📁 views\
├── 📁 routes\
├── 📄 .env
├── 📄 README.md
└── 📄 composer.json
```

---

## Getting Help

### Within the Application

```powershell
# List all available commands
php artisan list

# Get help for specific command
php artisan help migrate

# Show all routes
php artisan route:list
```

### Documentation Files

- `README.md` - Full project documentation
- `QUICKSTART.md` - Quick setup guide
- `DEVELOPMENT_GUIDE.md` - How components work
- `IMPLEMENTATION_SUMMARY.md` - What was built

---

## Next Steps

1. Read `QUICKSTART.md` for immediate start
2. Read `DEVELOPMENT_GUIDE.md` to understand how it works
3. Read `README.md` for complete documentation
4. Study the code in `app/Http/Controllers/` and `app/Models/`
5. Modify views in `resources/views/` to customize design

---

**You're all set! Happy coding!** 🚀
