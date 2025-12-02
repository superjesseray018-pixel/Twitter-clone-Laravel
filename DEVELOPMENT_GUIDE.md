# Development Guide - Twitter Clone

## 🔍 Understanding the Architecture

This Twitter clone follows the **MVC (Model-View-Controller)** architecture, exactly as described in your Laravel Fundamentals study guide.

### MVC Breakdown

```
USER REQUEST
     ↓
  ROUTE (routes/web.php) → Directs to appropriate Controller
     ↓
CONTROLLER (app/Http/Controllers/*.php) → Processes logic, queries database
     ↓
MODEL (app/Models/*.php) → Interacts with database via Eloquent
     ↓
VIEW (resources/views/*.blade.php) → Displays HTML to user
     ↓
HTTP RESPONSE
```

---

## 📝 How Each Component Works

### 1. Routes (routes/web.php)

Routes define what URLs your app responds to and which controller handles them.

```php
// Dashboard - GET request to /dashboard
Route::get('/dashboard', [PostController::class, 'index'])->name('posts.index');

// Create post - POST request to /posts
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');

// View post - GET request with Route Model Binding
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
```

**Key Concepts:**
- `Route::get()` - Retrieve data
- `Route::post()` - Submit data
- `Route::put()` - Update data
- `Route::delete()` - Remove data
- `[ControllerClass::class, 'method']` - Points to controller method
- `->name()` - Creates named route for URL generation
- `{post}` - Route model binding (Laravel injects Post model automatically)

### 2. Controllers (app/Http/Controllers/)

Controllers contain the application logic. They receive requests, interact with models, and return views.

#### PostController Example

```php
// Display all posts
public function index(): View
{
    $posts = Post::with(['user', 'comments', 'likes'])
        ->latest()  // Newest first
        ->paginate(10);  // 10 per page
    
    return view('posts.index', ['posts' => $posts]);
}

// Show form to create post
public function create(): View
{
    return view('posts.create');
}

// Store post in database
public function store(Request $request): RedirectResponse
{
    // Validate input (from study guide: Validation Rules)
    $validated = $request->validate([
        'content' => 'required|max:280|min:1',
    ]);

    // Create post associated with current user
    auth()->user()->posts()->create($validated);

    // Redirect back to dashboard
    return redirect()->route('posts.index')
        ->with('success', 'Post created!');
}
```

**Key Concepts:**
- Return types: `View`, `RedirectResponse`
- Type hints on parameters (automatic injection)
- `auth()->user()` - Get current logged-in user
- `->posts()` - Access user's posts relationship
- `->create()` - Create new post
- `redirect()->route()` - Redirect to named route
- `->with()` - Pass flash message

### 3. Models (app/Models/)

Models represent database tables and handle relationships with other models.

#### Post Model Example

```php
class Post extends Model
{
    // Which database table does this model use?
    protected $table = 'posts';  // Optional - auto-detected from model name
    
    // Which fields can be mass-assigned?
    protected $fillable = ['user_id', 'content'];

    // Relationship: Post belongs to one User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: Post has many Comments
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // Relationship: Post can be liked by many Users
    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'likes');
    }

    // Custom method: Check if user liked this post
    public function isLikedBy(User $user): bool
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }
}
```

**Usage in Controller:**

```php
$post = Post::find(1);  // Get post with ID 1
$post->user;  // Get author (uses belongsTo relationship)
$post->comments;  // Get all comments (uses hasMany)
$post->likes;  // Get all users who liked (uses belongsToMany)
$post->isLikedBy(auth()->user());  // True if current user liked
```

### 4. Views (resources/views/)

Views use Blade templating to display HTML. They receive data from controllers and render it to users.

#### Example: posts/index.blade.php

```blade
<!-- Loop through posts (from study guide: Loops) -->
@foreach($posts as $post)
    <div>
        <!-- Display post content (from study guide: Displaying Data) -->
        <p>{{ $post->content }}</p>
        
        <!-- Display author name via relationship -->
        <p>By {{ $post->user->name }}</p>
        
        <!-- Only show edit button to post owner (from study guide: Authentication) -->
        @if(auth()->user()->id === $post->user_id)
            <a href="{{ route('posts.edit', $post) }}">Edit</a>
        @endif
    </div>
@endforeach
```

**Blade Directives Used:**
- `@foreach()` / `@endforeach` - Loop over items
- `{{ $variable }}` - Display escaped output
- `@if()` / `@endif` - Conditional logic
- `@auth` / `@guest` - Authentication checks
- `{{ route('name', $model) }}` - Generate URL
- `@csrf` - CSRF protection token
- `@error('field')` - Display validation errors

---

## 🔐 Authorization with Policies

Policies check if a user is allowed to perform an action on a model.

### PostPolicy Example

```php
// Can user update this post?
public function update(User $user, Post $post): bool
{
    // Only the post owner can update it
    return $user->id === $post->user_id;
}
```

### Using Policies in Controller

```php
public function edit(Post $post)
{
    // This throws 403 Unauthorized if check fails
    $this->authorize('update', $post);
    
    return view('posts.edit', ['post' => $post]);
}
```

### Using Policies in Views

```blade
@can('update', $post)
    <a href="{{ route('posts.edit', $post) }}">Edit</a>
@endcan
```

---

## 🗄️ Database Relationships Explained

### One-to-Many: User → Posts

```php
// User Model
public function posts(): HasMany
{
    return $this->hasMany(Post::class);
}

// Post Model
public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

// Usage
$user = User::find(1);
$user->posts;  // Get all posts by this user

$post = Post::find(1);
$post->user;  // Get the author
```

### Many-to-Many: User ↔ Post (Likes)

```php
// User Model
public function likedPosts(): BelongsToMany
{
    return $this->belongsToMany(Post::class, 'likes');
}

// Post Model
public function likedBy(): BelongsToMany
{
    return $this->belongsToMany(User::class, 'likes');
}

// Usage
$user->likedPosts()->attach($post->id);  // Like a post
$user->likedPosts()->detach($post->id);  // Unlike
$user->likedPosts()->toggle($post->id);  // Toggle like
```

---

## ✅ Validation Explained

Validation ensures data meets requirements before saving to database.

```php
// In controller
$validated = $request->validate([
    'content' => 'required|max:280|min:1',
]);

// Creates an error if:
// - 'required': User didn't fill in content
// - 'max:280': Content is more than 280 characters
// - 'min:1': Content is empty

// If validation fails, user is redirected back with error messages
// If validation passes, $validated contains the clean data
```

### Common Validation Rules

```php
'field' => 'required',           // Field must have a value
'field' => 'required|max:255',   // Multiple rules separated by |
'field' => 'email',              // Must be valid email
'field' => 'unique:table_name',  // Must be unique in database
'field' => 'exists:table,column', // Must exist in database
```

---

## 🔄 Request Flow Example

Let's trace a request to create a post:

### Step 1: User submits form
```html
<form action="{{ route('posts.store') }}" method="POST">
    @csrf
    <textarea name="content">Hello!</textarea>
    <button>Post</button>
</form>
```

### Step 2: Route matches
```php
// routes/web.php
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
```

### Step 3: Controller processes
```php
// app/Http/Controllers/PostController.php
public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'content' => 'required|max:280|min:1',
    ]);

    auth()->user()->posts()->create($validated);

    return redirect()->route('posts.index')->with('success', 'Posted!');
}
```

### Step 4: Model interacts with database
```php
// Eloquent creates post:
// INSERT INTO posts (user_id, content) VALUES (1, 'Hello!');
```

### Step 5: Response rendered
```blade
<!-- User sees success message on dashboard -->
<div>Post created successfully!</div>
```

---

## 🎯 Common Patterns in This Project

### Pattern 1: Create & Store (C in CRUD)

```php
// routes/web.php
Route::get('/posts/create', [PostController::class, 'create']);
Route::post('/posts', [PostController::class, 'store']);

// app/Http/Controllers/PostController.php
public function create(): View
{
    return view('posts.create');  // Show form
}

public function store(Request $request): RedirectResponse
{
    $validated = $request->validate(['content' => 'required']);
    auth()->user()->posts()->create($validated);
    return redirect()->route('posts.index');
}
```

### Pattern 2: Edit & Update (U in CRUD)

```php
// routes/web.php
Route::get('/posts/{post}/edit', [PostController::class, 'edit']);
Route::put('/posts/{post}', [PostController::class, 'update']);

// app/Http/Controllers/PostController.php
public function edit(Post $post): View
{
    $this->authorize('update', $post);  // Check permission
    return view('posts.edit', ['post' => $post]);
}

public function update(Request $request, Post $post): RedirectResponse
{
    $this->authorize('update', $post);
    $validated = $request->validate(['content' => 'required']);
    $post->update($validated);
    return redirect()->route('posts.show', $post);
}
```

### Pattern 3: Delete (D in CRUD)

```php
// routes/web.php
Route::delete('/posts/{post}', [PostController::class, 'destroy']);

// app/Http/Controllers/PostController.php
public function destroy(Post $post): RedirectResponse
{
    $this->authorize('delete', $post);
    $post->delete();
    return redirect()->route('posts.index');
}

// resources/views/posts/show.blade.php
<form action="{{ route('posts.destroy', $post) }}" method="POST">
    @csrf
    @method('DELETE')  <!-- Method spoofing (from study guide) -->
    <button>Delete</button>
</form>
```

---

## 🚀 How to Extend This Project

### Add User Profiles

1. Create route: `Route::get('/users/{user}', ...)`
2. Create method in UserController
3. Query posts with `$user->posts`
4. Create view showing user info and posts

### Add Trending Hashtags

1. Parse hashtags from post content
2. Store in pivot table
3. Count usage
4. Display top hashtags

### Add Direct Messages

1. Create Message model with relationships
2. Create ConversationController
3. Show messages between users
4. Add real-time updates with WebSockets

---

## 🧪 Testing Tips

### Test Authorization
```php
// Login as user 1
auth()->loginUsingId(1);

// Try to edit user 2's post
$post = Post::where('user_id', 2)->first();
$response = $this->put(route('posts.update', $post), [
    'content' => 'Hacked!'
]);

// Should be 403 Forbidden
$response->assertForbidden();
```

### Test Relationships
```php
$user = User::factory()->create();
$post = $user->posts()->create(['content' => 'Test']);

// Post should belong to user
$this->assertEquals($user->id, $post->user_id);

// User should have this post
$this->assertTrue($user->posts->contains($post));
```

---

## 📖 Reference to Study Guide

This project implements all topics from your study guide:

- ✅ **Introduction to Laravel** - MVC structure
- ✅ **Routes and Views** - Web routes and Blade templates
- ✅ **Blade Templating** - Directives and loops
- ✅ **Controllers** - Request handling
- ✅ **Database and Models** - Eloquent ORM
- ✅ **Migrations** - Table definitions
- ✅ **Eloquent Relationships** - hasMany, belongsTo, belongsToMany
- ✅ **CRUD Operations** - Create, Read, Update, Delete
- ✅ **Authentication** - Login system
- ✅ **Authorization** - Policies

---

**Happy learning! 🎓**
