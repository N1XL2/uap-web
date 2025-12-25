# Aogiri Security Management System - Setup Guide

Complete setup instructions for the full-stack security management application.

## 📋 Prerequisites

- **Node.js** (v18 or higher)
- **PHP** (v8.2 or higher)
- **Composer** (latest version)
- **MySQL** (v8.0 or higher) or **MariaDB**
- **Git**

## 🚀 Quick Start

### Backend Setup (Laravel)

1. **Navigate to backend directory:**
   ```bash
   cd aogiri-tree-backend
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Create environment file:**
   ```bash
   copy .env.example .env
   ```
   
   Or on Linux/Mac:
   ```bash
   cp .env.example .env
   ```

4. **Configure database in `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=aogiri_security
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

5. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

6. **Generate JWT secret:**
   ```bash
   php artisan jwt:secret
   ```

7. **Create database:**
   ```sql
   CREATE DATABASE aogiri_security CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

8. **Run migrations:**
   ```bash
   php artisan migrate
   ```

9. **Seed database (optional):**
   ```bash
   php artisan db:seed
   ```

10. **Create storage link:**
    ```bash
    php artisan storage:link
    ```

11. **Start development server:**
    ```bash
    php artisan serve
    ```
    
    Backend will run at: `http://localhost:8000`

### Frontend Setup (React)

1. **Navigate to frontend directory:**
   ```bash
   cd aogiri-frontend
   ```

2. **Install dependencies:**
   ```bash
   npm install
   ```

3. **Start development server:**
   ```bash
   npm start
   ```
   
   Frontend will run at: `http://localhost:3000`

## 🔧 Configuration Details

### Backend Environment Variables

Key environment variables in `.env`:

```env
# Application
APP_NAME="Aogiri Security"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aogiri_security
DB_USERNAME=root
DB_PASSWORD=

# JWT Authentication
JWT_SECRET=your_generated_secret
JWT_TTL=60
JWT_REFRESH_TTL=20160

# CORS
CORS_ALLOWED_ORIGINS=http://localhost:3000
```

### Frontend Configuration

The frontend is configured to connect to the backend at `http://localhost:8000/api`.

If you need to change this, edit `aogiri-frontend/src/services/api.js`:

```javascript
const api = axios.create({
    baseURL: 'http://localhost:8000/api',
    // ...
});
```

## 📦 Database Schema

### Tables Created:

1. **users** - User authentication
2. **security_personnel** - Security staff information
3. **security_assignments** - Assignment records
4. **cache** - Application cache
5. **jobs** - Queue jobs
6. **personal_access_tokens** - API tokens

## 🔐 Authentication

The system uses JWT (JSON Web Tokens) for authentication:

- **Token Storage**: localStorage
- **Token Expiry**: 60 minutes (configurable)
- **Refresh Token**: 2 weeks (configurable)

### Default Routes:

- **Public**: `/`, `/login`, `/register`
- **Protected**: `/dashboard`, `/personnel`, `/assignments`

## 🎨 Features

### Frontend Features:
- ✅ Modern dark theme UI with Tailwind CSS
- ✅ Responsive design (mobile-friendly)
- ✅ Real-time dashboard with charts
- ✅ Personnel management (CRUD)
- ✅ Assignment management (CRUD)
- ✅ Image upload for personnel
- ✅ Search and filter functionality
- ✅ Smooth animations with Framer Motion

### Backend Features:
- ✅ RESTful API
- ✅ JWT authentication
- ✅ File upload handling
- ✅ Data validation
- ✅ CORS configuration
- ✅ Database relationships
- ✅ Slug-based routing

## 🧪 Testing

### Backend Testing:
```bash
cd aogiri-tree-backend
php artisan test
```

### Frontend Testing:
```bash
cd aogiri-frontend
npm test
```

## 📝 API Endpoints

### Authentication:
- `POST /api/register` - Register new user
- `POST /api/login` - Login user
- `POST /api/logout` - Logout user
- `GET /api/me` - Get current user

### Personnel:
- `GET /api/personnel` - List all personnel
- `POST /api/personnel` - Create personnel
- `GET /api/personnel/{slug}` - Get personnel details
- `PUT /api/personnel/{slug}` - Update personnel
- `DELETE /api/personnel/{slug}` - Delete personnel

### Assignments:
- `GET /api/assignments` - List all assignments
- `POST /api/assignments` - Create assignment
- `GET /api/assignments/{slug}` - Get assignment details
- `PUT /api/assignments/{slug}` - Update assignment
- `DELETE /api/assignments/{slug}` - Delete assignment

### Dashboard:
- `GET /api/dashboard` - Get dashboard statistics

## 🐛 Troubleshooting

### Common Issues:

#### 1. CORS Errors
**Problem**: Frontend can't connect to backend

**Solution**: 
- Ensure backend is running on `http://localhost:8000`
- Check CORS configuration in `config/cors.php`
- Verify `CORS_ALLOWED_ORIGINS` in `.env`

#### 2. JWT Token Issues
**Problem**: "Token not provided" or "Token invalid"

**Solution**:
- Run `php artisan jwt:secret` to generate JWT secret
- Clear browser localStorage
- Check if `JWT_SECRET` exists in `.env`

#### 3. Database Connection Failed
**Problem**: Can't connect to database

**Solution**:
- Verify MySQL/MariaDB is running
- Check database credentials in `.env`
- Ensure database exists: `CREATE DATABASE aogiri_security;`

#### 4. Storage Link Error
**Problem**: Images not displaying

**Solution**:
```bash
php artisan storage:link
```

#### 5. Tailwind CSS Not Working
**Problem**: Styles not applying

**Solution**:
```bash
cd aogiri-frontend
npm install
npm start
```

#### 6. Port Already in Use
**Problem**: Port 3000 or 8000 already in use

**Solution**:
- Frontend: Set different port with `PORT=3001 npm start`
- Backend: `php artisan serve --port=8001`

## 🔄 Development Workflow

### Making Changes:

1. **Backend Changes:**
   - Edit files in `aogiri-tree-backend/app`
   - Run migrations if database changes: `php artisan migrate`
   - Clear cache if needed: `php artisan cache:clear`

2. **Frontend Changes:**
   - Edit files in `aogiri-frontend/src`
   - Changes auto-reload with hot module replacement

### Adding New Features:

1. **New API Endpoint:**
   - Create controller in `app/Http/Controllers/Api`
   - Add route in `routes/api.php`
   - Add validation rules

2. **New Frontend Page:**
   - Create component in `src/pages`
   - Add route in `src/App.js`
   - Update navigation in `src/components/Sidebar.js`

## 📚 Tech Stack

### Frontend:
- React 19.2.3
- React Router 7.11.0
- Tailwind CSS 3.4.17
- Axios 1.13.2
- Framer Motion 12.23.26
- Recharts 3.6.0
- Lucide React (icons)

### Backend:
- Laravel 12
- PHP 8.2+
- MySQL 8.0+
- JWT Auth (tymon/jwt-auth)
- Laravel Sanctum

## 🚢 Production Deployment

### Backend:
1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`
6. Set up proper web server (Nginx/Apache)

### Frontend:
1. Build production bundle: `npm run build`
2. Deploy `build` folder to web server
3. Configure environment variables for production API URL

## 📞 Support

For issues or questions:
- Check this documentation
- Review error logs in `storage/logs/laravel.log`
- Check browser console for frontend errors

## 📄 License

MIT License - See LICENSE file for details

---

**Last Updated**: 2025
**Version**: 1.0.0
