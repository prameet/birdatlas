# 🐦 Bird Atlas - Bird Watching Walk Management System

A comprehensive Laravel-based web application for managing bird watching walks, subcells, and expedition planning across geographical areas.

## 🌟 Features

### Core Functionality

-   **User Authentication** - Google OAuth integration with role-based access control
-   **Walk Management** - Schedule and manage bird watching walks with detailed planning
-   **Subcell Organization** - Manage geographical subcells for organized bird watching activities
-   **Interactive Planner Grid** - Visual grid view of walks with advanced filtering and export capabilities
-   **Admin Panel** - Complete user and content management system

### User Roles

-   **Lead** - Can create and manage their own walks
-   **Coordinator** - Full access to manage walks and subcells
-   **User Admin** - Administrative access to manage users and system settings

### Key Features

-   📊 **Interactive Grid View** - Visual planning with date-based walk organization
-   🔍 **Advanced Filtering** - Filter by cluster, subcell, lead, status, and date ranges
-   📱 **Responsive Design** - Mobile-friendly dark theme interface
-   📤 **Export Functionality** - Export planner data to Excel/CSV
-   🔐 **Secure Authentication** - Google OAuth with role-based permissions
-   📍 **Location Integration** - GPS coordinates and place links for subcells

## 🚀 Installation

### Prerequisites

-   PHP 8.1 or higher
-   Composer
-   Node.js & NPM
-   MySQL/PostgreSQL database
-   Git

### Setup Steps

1. **Clone the repository**

    ```bash
    git clone https://github.com/yourusername/birdatlas.git
    cd birdatlas
    ```

2. **Install PHP dependencies**

    ```bash
    composer install
    ```

3. **Install Node.js dependencies**

    ```bash
    npm install
    ```

4. **Environment Configuration**

    ```bash
    cp .env.example .env
    ```

    Update your `.env` file with:

    ```env
    APP_NAME="Bird Atlas"
    APP_ENV=production
    APP_URL=https://yourdomain.com

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=birdatlas_db
    DB_USERNAME=your_db_user
    DB_PASSWORD=your_db_password

    # Google OAuth Configuration
    GOOGLE_CLIENT_ID=your_google_client_id
    GOOGLE_CLIENT_SECRET=your_google_client_secret
    GOOGLE_REDIRECT_URI=https://yourdomain.com/auth/callback/google
    ```

5. **Generate application key**

    ```bash
    php artisan key:generate
    ```

6. **Run database migrations**

    ```bash
    php artisan migrate
    ```

7. **Seed initial data (optional)**

    ```bash
    php artisan db:seed
    ```

8. **Build assets**

    ```bash
    npm run build
    # or for development
    npm run dev
    ```

9. **Set up storage link**

    ```bash
    php artisan storage:link
    ```

10. **Start the application**
    ```bash
    php artisan serve
    ```

## 🔧 Configuration

### Google OAuth Setup

1. Go to [Google Developer Console](https://console.developers.google.com/)
2. Create a new project or select existing
3. Enable Google+ API
4. Create OAuth 2.0 credentials
5. Add your domain to authorized origins
6. Add redirect URI: `https://yourdomain.com/auth/callback/google`

### User Roles Setup

After installation, create admin users and assign roles:

1. Access the admin panel at `/admin/users`
2. Create users with appropriate roles:
    - `lead` - For walk organizers
    - `coordinator` - For area coordinators
    - `useradmin` - For system administrators

## 📖 Usage

### For Leads

-   **Schedule Walks**: Use "Schedule Walk" in the sidebar to create new walks
-   **Manage Walks**: View and edit your scheduled walks
-   **Track Progress**: Monitor completed and upcoming walks

### For Coordinators

-   **Full Walk Management**: Create, edit, and manage all walks
-   **Subcell Management**: Organize geographical areas
-   **Status Updates**: Approve and update walk statuses

### For Administrators

-   **User Management**: Create and manage user accounts
-   **Role Assignment**: Assign appropriate roles to users
-   **Content Management**: Manage pages and system content

## 🗂️ Project Structure

```
birdatlas/
├── app/                    # Laravel application code
│   ├── Http/Controllers/   # Controllers
│   ├── Models/            # Eloquent models
│   └── Middleware/        # Custom middleware
├── database/              # Migrations and seeders
├── public/                # Public assets
├── resources/             # Views and assets
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript files
│   └── views/            # Blade templates
├── routes/                # Route definitions
└── config/                # Configuration files
```

## 🛠️ Development

### Running Tests

```bash
php artisan test
```

### Code Style

```bash
# Run PHP CS Fixer
./vendor/bin/php-cs-fixer fix

# Run Laravel Pint
./vendor/bin/pint
```

### Building Assets

```bash
# Development
npm run dev

# Production
npm run build
```

## 📊 Database Schema

### Key Tables

-   `users` - User accounts with roles
-   `subcells` - Geographical areas for walks
-   `walks` - Scheduled bird watching activities
-   `pages` - CMS pages for content management

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

For support and questions:

-   Create an issue on GitHub
-   Check the documentation
-   Contact the development team

## 🙏 Acknowledgments

-   Built with [Laravel](https://laravel.com/)
-   Styled with [Tailwind CSS](https://tailwindcss.com/)
-   Icons from [Heroicons](https://heroicons.com/)
-   Authentication via [Laravel Fortify](https://laravel.com/docs/fortify)

---

**Happy Bird Watching! 🐦**
