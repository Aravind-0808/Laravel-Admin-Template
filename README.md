# Laravel Admin Template

<p align="center">
<img src="https://img.shields.io/badge/Laravel-11.x-red.svg" alt="Laravel Version">
<img src="https://img.shields.io/badge/PHP-8.2+-blue.svg" alt="PHP Version">
<img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License">
<img src="https://img.shields.io/badge/AdminLTE-3.x-blue.svg" alt="AdminLTE Version">
</p>

## 📖 About This Project

**Laravel Admin Template** is a professional, production-ready admin dashboard template built with Laravel 11 and AdminLTE 3. This template provides a solid foundation for building modern web applications with a beautiful, responsive admin interface and enterprise-level architecture.

Perfect for developers who want to kickstart their Laravel projects with a complete admin panel, RESTful API, and best-practice architecture out of the box.

## ✨ Features

### 🎛️ **Admin Dashboard**
- **Modern UI** - Built with AdminLTE 3 for professional appearance
- **Real-time Stats** - Live dashboard with 6 key metrics cards
- **Interactive Charts** - 4 beautiful charts in 2x2 grid layout:
  - 📊 Users per Role (Bar Chart)
  - 📈 User Registrations Over Time (Line Chart)
  - 💰 Sales Performance (Area Chart)  
  - 🍩 Product Categories (Doughnut Chart)
- **Date Range Filtering** - Filter by Today, Week, Month, Year
- **Auto Refresh** - Dashboard updates automatically
- **Cached Data** - Fast performance with intelligent caching

### 👥 **User Management**
- Complete CRUD operations
- Role-based access control (RBAC)
- User status management (Active/Inactive)
- Advanced search functionality
- Bulk operations support
- Email validation
- Secure password hashing

### 🎭 **Role Management**
- Dynamic role creation
- Permission-based roles
- Role assignment to users
- Protected role deletion (prevents deleting roles with users)
- Role hierarchy support

### 🔌 **RESTful API**
- **Full API Coverage** - All features available via API
- **Versioned Endpoints** - `/api/v1` for future compatibility
- **Standardized Responses** - Consistent JSON format
- **Request/Response Tracking** - Debug-friendly responses
- **Comprehensive Documentation** - See [API_DOCUMENTATION.md](API_DOCUMENTATION.md)
- **Error Handling** - Detailed error messages

### 🏛️ **Architecture Features**
- **Service Layer** - Clean business logic separation
- **Repository Pattern** - Database abstraction
- **Form Request Validation** - Automated input validation
- **Custom Exceptions** - Proper error handling
- **Type-Safe Enums** - PHP 8.1+ enumerations
- **Reusable Traits** - DRY principle implementation
- **Dependency Injection** - Loose coupling

### 🎨 **Frontend**
- **Responsive Design** - Mobile-first Bootstrap 5
- **Chart.js Integration** - Beautiful data visualizations
- **Tailwind CSS** - Utility-first styling
- **Vite** - Lightning-fast asset bundling
- **FontAwesome Icons** - Professional iconography
- **AdminLTE Components** - Pre-built UI components

### 🔐 **Security**
- Laravel authentication scaffolding
- Password hashing with bcrypt
- CSRF protection
- XSS protection
- SQL injection prevention
- Role-based middleware
- Form validation at multiple layers

### 🧪 **Testing**
- **Pest PHP** - Modern testing framework
- Feature tests included
- Unit tests ready
- Test database configuration
- Factory pattern for test data

## 📊 Dashboard Features

The admin dashboard includes:
- **Real-time Statistics** - 6 key metrics cards (Orders, Revenue, Customers, Products, Visitors, Performance)
- **Visual Analytics** - 4 interactive charts in a 2x2 grid layout:
  - Users per Role (Bar Chart)
  - User Registrations Over Time (Line Chart)
  - Sales Performance (Area Chart)
  - Product Categories Distribution (Doughnut Chart)
- **Date Range Filtering** - Filter data by Today, This Week, This Month, or This Year
- **Auto Refresh** - Dashboard data updates automatically
- **Responsive Layout** - Optimized for all screen sizes

## 🏗️ Project Architecture

This project follows **enterprise-level Laravel architecture** with clear separation of concerns, making it scalable, maintainable, and testable.

### Complete Directory Structure

```
app/
├── Enums/                          # Type-safe enumerations
│   ├── UserStatus.php              # User status constants (Active/Inactive)
│   └── RoleType.php                # Role types with permissions
│
├── Exceptions/                     # Custom exception classes
│   ├── UserNotFoundException.php
│   ├── RoleNotFoundException.php
│   └── RoleHasUsersException.php
│
├── Http/
│   ├── Controllers/                # Web Controllers
│   │   ├── Auth/                   # Authentication controllers
│   │   ├── DashboardController.php # Dashboard logic
│   │   ├── UserController.php      # User management
│   │   └── RoleController.php      # Role management
│   │
│   ├── Controllers/Api/            # RESTful API Controllers
│   │   ├── UserApiController.php   # User API endpoints
│   │   ├── RoleApiController.php   # Role API endpoints
│   │   └── DashboardApiController.php
│   │
│   ├── Middleware/                 # Custom middleware
│   │   └── AdminMiddleware.php     # Admin authorization
│   │
│   └── Requests/                   # Form Request Validators
│       ├── StoreUserRequest.php    # User creation validation
│       ├── UpdateUserRequest.php   # User update validation
│       ├── StoreRoleRequest.php    # Role creation validation
│       └── UpdateRoleRequest.php   # Role update validation
│
├── Models/                         # Eloquent ORM Models
│   ├── User.php                    # User model with relationships
│   └── Role.php                    # Role model with relationships
│
├── Repositories/                   # Data Access Layer
│   ├── Contracts/                  # Repository interfaces
│   │   ├── RepositoryInterface.php
│   │   └── UserRepositoryInterface.php
│   └── UserRepository.php          # User data operations
│
├── Services/                       # Business Logic Layer
│   ├── DashboardService.php        # Dashboard analytics & stats
│   ├── UserService.php             # User business logic
│   └── RoleService.php             # Role management logic
│
├── Traits/                         # Reusable traits
│   ├── ApiResponse.php             # Standardized API responses
│   ├── HasStatus.php               # Status management methods
│   └── Searchable.php              # Search functionality
│
├── Providers/                      # Service providers
│   └── AppServiceProvider.php      # App configuration
│
└── View/Components/                # Blade components
    └── AppLayout.php

database/
├── factories/                      # Model factories for testing
│   └── UserFactory.php
│
├── migrations/                     # Database schema versions
│   ├── create_roles_table.php
│   ├── create_users_table.php
│   └── add_status_to_users_table.php
│
└── seeders/                        # Database seeders
    └── DatabaseSeeder.php

resources/
├── views/
│   ├── admin/                      # Admin panel views
│   │   ├── index.blade.php         # Dashboard with charts
│   │   └── tables/                 # Data table views
│   ├── auth/                       # Authentication views
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   └── layouts/                    # Layout templates
│       └── app.blade.php
│
├── css/                            # Stylesheets
│   └── app.css
│
└── js/                             # JavaScript files
    ├── app.js
    └── bootstrap.js

routes/
├── web.php                         # Web application routes
├── api.php                         # RESTful API routes (v1)
├── auth.php                        # Authentication routes
└── console.php                     # Artisan commands

tests/
├── Feature/                        # Feature/integration tests
│   ├── ExampleTest.php
│   └── Auth/
└── Unit/                           # Unit tests
    └── ExampleTest.php
```

### 🎯 Architecture Layers Explained

#### 1️⃣ **Presentation Layer** (Controllers & Views)
- **Web Controllers** - Handle HTTP requests, return views
- **API Controllers** - Return JSON responses for API consumers
- **Views (Blade)** - User interface templates
- **Middleware** - Request/response filtering

#### 2️⃣ **Business Logic Layer** (Services)
- **Services** - Contains all business logic, rules, and workflows
- **Benefits**: 
  - Reusable across controllers
  - Easy to test
  - Single Responsibility Principle
  - Cacheable operations

#### 3️⃣ **Data Access Layer** (Repositories)
- **Repositories** - Abstract database queries
- **Interfaces** - Define contracts for data operations
- **Benefits**:
  - Database agnostic
  - Easy to mock for testing
  - Centralized query logic

#### 4️⃣ **Domain Layer** (Models & Enums)
- **Models** - Eloquent ORM entities with relationships
- **Enums** - Type-safe constants (PHP 8.1+)
- **Traits** - Shared model behaviors

#### 5️⃣ **Validation Layer** (Form Requests)
- **Form Requests** - Validate input before it reaches controllers
- **Benefits**:
  - Clean controllers
  - Reusable validation rules
  - Automatic error responses

### 🔑 Key Architecture Principles

1. **SOLID Principles**
   - Single Responsibility: Each class has one job
   - Open/Closed: Open for extension, closed for modification
   - Liskov Substitution: Repository interfaces
   - Interface Segregation: Specific contracts
   - Dependency Injection: Services injected via constructor

2. **Design Patterns Implemented**
   - ✅ Repository Pattern (Data Access)
   - ✅ Service Pattern (Business Logic)
   - ✅ Factory Pattern (Model Factories)
   - ✅ Strategy Pattern (Multiple auth guards)
   - ✅ Observer Pattern (Model events)

3. **Clean Architecture**
   - Controllers are thin (just routing)
   - Services contain business logic
   - Repositories handle data
   - Models represent domain entities
   - Validation separated from logic

4. **API-First Design**
   - RESTful API with versioning (`/api/v1`)
   - Consistent JSON response format
   - Request/Response tracking
   - Comprehensive error handling

5. **Type Safety**
   - PHP 8.1+ features
   - Type-hinted methods
   - Enums for constants
   - Strict typing enabled

### 📊 Request Flow Diagram

```
HTTP Request
    ↓
Middleware (Auth, Admin)
    ↓
Route (web.php / api.php)
    ↓
Controller (thin layer)
    ↓
Form Request Validation
    ↓
Service Layer (business logic)
    ↓
Repository (if needed)
    ↓
Model (Eloquent ORM)
    ↓
Database
    ↓
Model → Repository → Service → Controller
    ↓
Response (View/JSON)
```

### 🔄 Data Flow Example: Creating a User

```php
// 1. Route
POST /api/v1/users

// 2. Controller receives request
UserApiController@store(StoreUserRequest $request)

// 3. Validation happens automatically
StoreUserRequest validates input

// 4. Service handles business logic
$userService->createUser($validatedData)
    ├── Hash password
    ├── Set default status (using UserStatus enum)
    └── Create user via repository

// 5. Repository interacts with database
$userRepository->create($data)

// 6. Model performs database operation
User::create($data)

// 7. Response sent back
ApiResponse trait formats JSON with request/response data
```

### 🎨 Code Organization Benefits

✅ **Testability**
- Services can be unit tested independently
- Repositories can be mocked
- Controllers remain thin and simple

✅ **Maintainability**
- Business logic in one place (Services)
- Easy to find and update code
- Clear responsibility boundaries

✅ **Scalability**
- Add features without touching existing code
- Services can be cached
- API and Web share same logic

✅ **Reusability**
- Services used by both Web and API controllers
- Repositories abstract database operations
- Traits provide shared functionality

✅ **Security**
- Validation before processing
- Type-safe enums prevent invalid data
- Exception handling at every layer

## 🚀 Quick Start

### Requirements

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL/PostgreSQL/SQLite

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd bulk-messenger-app
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install NPM dependencies**
   ```bash
   npm install
   ```

4. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database in `.env` file**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run migrations and seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Build assets**
   ```bash
   npm run dev
   ```

8. **Start development server**
   ```bash
   php artisan serve
   ```

9. **Access the application**
   - Open browser: `http://localhost:8000`
   - Login with seeded credentials

## 🔐 Default Credentials

After running seeders, you can login with:
- Check `database/seeders/DatabaseSeeder.php` for user credentials

## 🎨 Customization

### Adding New Features

#### 1. Create a New Service
```php
// app/Services/ProductService.php
namespace App\Services;

class ProductService
{
    public function getAllProducts()
    {
        // Business logic here
    }
}
```

#### 2. Create Repository (Optional)
```php
// app/Repositories/ProductRepository.php
namespace App\Repositories;

class ProductRepository implements RepositoryInterface
{
    // Data access logic
}
```

#### 3. Create Form Requests
```php
// app/Http/Requests/StoreProductRequest.php
namespace App\Http\Requests;

class StoreProductRequest extends FormRequest
{
    public function rules(): array
    {
        return ['name' => 'required|string|max:255'];
    }
}
```

#### 4. Create Controller
```php
// app/Http/Controllers/ProductController.php
namespace App\Http\Controllers;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {}
}
```

### Adding New Charts
Charts are in [resources/views/admin/index.blade.php](resources/views/admin/index.blade.php)

```javascript
// Add canvas element
<canvas id="myChart" height="300"></canvas>

// Initialize in JavaScript
var ctx = document.getElementById('myChart').getContext('2d');
var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Label 1', 'Label 2'],
        datasets: [{
            label: 'My Dataset',
            data: [12, 19]
        }]
    }
});
```

### Modifying Roles & Enums
Edit [app/Enums/RoleType.php](app/Enums/RoleType.php):

```php
enum RoleType: string
{
    case ADMIN = 'admin';
    case YOUR_NEW_ROLE = 'your_role';
    
    public function permissions(): array
    {
        return match($this) {
            self::YOUR_NEW_ROLE => ['permission1', 'permission2'],
        };
    }
}
```

### Styling Customization

**AdminLTE Configuration**
- File: [config/adminlte.php](config/adminlte.php)
- Customize menu, logo, colors, etc.

**Custom CSS**
- File: [resources/css/app.css](resources/css/app.css)
- Add your custom styles

**Tailwind Configuration**
- File: [tailwind.config.js](tailwind.config.js)
- Customize colors, fonts, breakpoints

### API Customization

**Add New API Endpoint**
```php
// routes/api.php
Route::get('/v1/custom-endpoint', [YourController::class, 'method']);

// Use ApiResponse trait in controller
use App\Traits\ApiResponse;

class YourController extends Controller
{
    use ApiResponse;
    
    public function method()
    {
        return $this->success($data, 'Message');
    }
}
```

## 📦 Included Packages

### Backend
- **Laravel 11.x** - PHP framework
- **Pest PHP** - Modern testing framework
- **AdminLTE 3** - Admin dashboard template

### Frontend
- **Chart.js** - Interactive charts and graphs
- **Bootstrap 5** - Responsive CSS framework
- **Tailwind CSS** - Utility-first CSS
- **FontAwesome** - Icon library
- **Vite** - Frontend build tool

### Development
- **Laravel Debugbar** - Debug helper (dev)
- **Laravel Pint** - Code style fixer
- **PHPUnit** - Testing support

## 🧪 Testing

Run tests using Pest:
```bash
php artisan test
```

Or with coverage:
```bash
php artisan test --coverage
```

## 📝 Best Practices Implemented

### Code Quality
- ✅ **SOLID Principles** - Single responsibility, dependency injection
- ✅ **PSR Standards** - Following PHP coding standards
- ✅ **Type Hinting** - Strict typing throughout
- ✅ **DocBlocks** - Comprehensive documentation
- ✅ **DRY Principle** - Don't Repeat Yourself via traits and services

### Architecture
- ✅ **Service Layer** - Business logic separation
- ✅ **Repository Pattern** - Data access abstraction
- ✅ **Form Requests** - Validation layer
- ✅ **Custom Exceptions** - Proper error handling
- ✅ **Enumerations** - Type-safe constants

### Database
- ✅ **Migrations** - Version controlled schema
- ✅ **Factories** - Test data generation
- ✅ **Seeders** - Sample data population
- ✅ **Eloquent Relationships** - Proper ORM usage
- ✅ **Query Optimization** - Eager loading, indexes

### Security
- ✅ **Input Validation** - Multiple validation layers
- ✅ **CSRF Protection** - Cross-site request forgery prevention
- ✅ **XSS Protection** - Cross-site scripting prevention
- ✅ **SQL Injection Prevention** - Parameterized queries
- ✅ **Password Hashing** - Bcrypt encryption
- ✅ **Role-Based Access** - Authorization middleware

### Performance
- ✅ **Caching Strategy** - Dashboard statistics cached
- ✅ **Asset Bundling** - Optimized with Vite
- ✅ **Lazy Loading** - Efficient data loading
- ✅ **Query Optimization** - N+1 query prevention
- ✅ **Response Compression** - Faster page loads

### API Design
- ✅ **RESTful Endpoints** - Standard HTTP methods
- ✅ **API Versioning** - Future-proof design
- ✅ **Consistent Responses** - Standardized JSON format
- ✅ **Error Handling** - Detailed error messages
- ✅ **Request Tracking** - Debug-friendly responses

### Testing
- ✅ **Test Structure** - Feature and unit tests
- ✅ **Factory Pattern** - Reusable test data
- ✅ **Pest PHP** - Modern testing syntax
- ✅ **Test Coverage** - Comprehensive test suite

### Development Workflow
- ✅ **Environment Config** - .env for settings
- ✅ **Git Workflow** - Version control ready
- ✅ **Code Organization** - Logical file structure
- ✅ **Documentation** - README and API docs

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🙏 Acknowledgments

- Built with [Laravel](https://laravel.com)
- UI powered by [AdminLTE](https://adminlte.io)
- Charts by [Chart.js](https://www.chartjs.org)

---

**Developed with ❤️ using Laravel**
