# Quick Start Guide - Twitter Clone

## 🚀 Get Started in 5 Minutes

### 1. Install Dependencies
```powershell
cd c:\Users\user\Lasam_twitter-clone
composer install
```

### 2. Create Database
```powershell
# Create SQLite database file
type nul > database/database.sqlite
```

### 3. Generate App Key
```powershell
php artisan key:generate
```

### 4. Run Migrations
```powershell
php artisan migrate
```

### 5. Start Server
```powershell
php artisan serve
```

Visit **http://localhost:8000** in your browser!

---

## 📝 What You Can Do

### Register a New Account
- Go to `/register` or click "Register" button
- Fill in name, email, password
- Click "Register"

### Create a Post
1. Log in
2. Type in "What's happening!" box
3. Click "Post"

### Interact with Posts
- **Like**: Click heart icon
- **Comment**: Click on post → reply
- **Edit**: Click edit icon (your posts only)
- **Delete**: Click delete icon (your posts only)

---

## 🎓 Learning Points

This project teaches you:

1. **Models & Relationships** - How database tables connect
2. **Controllers** - How to handle user requests
3. **Blade Templates** - How to create dynamic HTML
4. **Authentication** - User login system
5. **Authorization** - Permission checking
6. **Validation** - Input checking
7. **CRUD Operations** - Create, Read, Update, Delete

---

## 📚 Key Files to Study

| File | Purpose |
|------|---------|
| `app/Models/Post.php` | Post model with relationships |
| `app/Http/Controllers/PostController.php` | Handle post operations |
| `routes/web.php` | Define all routes |
| `resources/views/posts/index.blade.php` | Dashboard view |
| `database/migrations/*` | Table definitions |

---

## 🔧 Useful Commands

```bash
# View all routes
php artisan route:list

# Interactive shell
php artisan tinker

# Reset database
php artisan migrate:fresh

# Clear cache
php artisan cache:clear
```

---

## 🛠️ Need Help?

### Common Issues

**"No application key has been generated yet"**
```bash
php artisan key:generate
```

**"SQLSTATE[HY000]: General error: 1 no such table"**
```bash
php artisan migrate
```

**Port 8000 already in use?**
```bash
php artisan serve --port=8001
```

---

## 📖 Study Guide Topics Covered

✅ Introduction to Laravel  
✅ Routes and Views  
✅ Blade Templating  
✅ Controllers  
✅ Database and Models  
✅ Migrations  
✅ Eloquent Relationships  
✅ CRUD Operations  
✅ Authentication  
✅ Middleware (via auth)  

---

Happy learning! 🎉
