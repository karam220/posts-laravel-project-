# Blog Application

A modern, responsive blog application built with Laravel that allows users to create, manage, and edit their personal blog posts.

## Features

### 🔐 User Authentication
- **User Registration**: Create new accounts with name, email, and password
- **User Login**: Secure authentication system
- **User Logout**: Safe session management
- **Password Protection**: Bcrypt hashed passwords

### 📝 Post Management
- **Create Posts**: Write new blog posts with title and content
- **View Posts**: Display all your posts in a beautiful card layout
- **Edit Posts**: Update existing post content and titles
- **Delete Posts**: Remove posts with confirmation dialog
- **Post Details**: View individual posts with metadata

### 🎨 Modern Interface
- **Bootstrap 5**: Responsive design that works on all devices
- **Font Awesome Icons**: Beautiful icons throughout the interface
- **Card-based Layout**: Clean, organized post display
- **Responsive Navigation**: Mobile-friendly navigation menu
- **Professional Styling**: Modern, attractive user interface

## Screenshots

The application includes:
- Welcome page with feature highlights
- Login and registration forms
- Dashboard with post statistics
- Post listing with action buttons
- Create/edit post forms
- Individual post view pages

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd final_project
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies (optional - for frontend assets)**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database configuration**
   - Update `.env` file with your database credentials
   - Run migrations: `php artisan migrate`
   - Seed the database: `php artisan db:seed`

6. **Start the application**
   ```bash
   php artisan serve
   ```

## Usage

### For New Users
1. Visit the welcome page
2. Click "Create Account" to register
3. Fill in your details and create an account
4. Start creating your first blog post!

### For Existing Users
1. Click "Login" from the welcome page
2. Enter your email and password
3. Access your dashboard to manage posts
4. Create, edit, or delete posts as needed

### Post Management
- **Create**: Click "New Post" button and fill in title/content
- **View**: See all posts in the "My Posts" section
- **Edit**: Click the edit button on any post
- **Delete**: Click delete button with confirmation
- **View Details**: Click view button to see full post

## File Structure

```
app/
├── Http/Controllers/
│   ├── AuthController.php    # Handles login/register/logout
│   └── PostController.php    # Handles CRUD operations for posts
├── Models/
│   ├── User.php             # User model with posts relationship
│   └── Post.php             # Post model
resources/views/
├── layouts/
│   └── app.blade.php        # Main layout with navigation
├── auth/
│   ├── login.blade.php      # Login form
│   └── register.blade.php   # Registration form
├── posts/
│   ├── index.blade.php      # List all posts
│   ├── create.blade.php     # Create new post form
│   ├── edit.blade.php       # Edit post form
│   └── show.blade.php       # View individual post
├── dashboard.blade.php       # User dashboard
└── welcome.blade.php         # Landing page
routes/
└── web.php                   # Application routes
```

## Routes

- `/` - Welcome page
- `/login` - Login form
- `/register` - Registration form
- `/dashboard` - User dashboard
- `/posts` - List user's posts
- `/posts/create` - Create new post
- `/posts/{id}` - View specific post
- `/posts/{id}/edit` - Edit specific post

## Security Features

- **CSRF Protection**: All forms include CSRF tokens
- **Password Hashing**: Bcrypt encryption for passwords
- **Session Management**: Secure session handling
- **Authorization**: Users can only access their own posts
- **Input Validation**: Server-side validation for all inputs

## Technologies Used

- **Backend**: Laravel 10+ (PHP)
- **Frontend**: Bootstrap 5, Font Awesome
- **Database**: MySQL/PostgreSQL/SQLite
- **Authentication**: Custom session-based auth
- **Styling**: CSS3 with Bootstrap components

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

If you encounter any issues or have questions:
1. Check the Laravel documentation
2. Review the error logs in `storage/logs/`
3. Ensure all dependencies are properly installed
4. Verify database configuration

---

**Happy Blogging! 🚀**
