# 🛡️ Aogiri Security Management System

A modern, full-stack security personnel and assignment management system built with React and Laravel.

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![React](https://img.shields.io/badge/React-19.2.3-61dafb.svg)
![Laravel](https://img.shields.io/badge/Laravel-12-ff2d20.svg)
![PHP](https://img.shields.io/badge/PHP-8.2+-777bb4.svg)

## 📸 Screenshots

### Dashboard
Modern analytics dashboard with real-time statistics and charts.

### Personnel Management
Complete CRUD operations for security personnel with photo uploads.

### Assignment Management
Efficient assignment scheduling and tracking system.

## ✨ Features

### 🎯 Core Features
- **User Authentication** - Secure JWT-based authentication system
- **Dashboard Analytics** - Real-time statistics with interactive charts
- **Personnel Management** - Complete CRUD operations for security staff
- **Assignment Management** - Schedule and track security assignments
- **File Uploads** - Photo management for personnel profiles
- **Search & Filter** - Quick search across all data
- **Responsive Design** - Mobile-friendly interface

### 🎨 UI/UX Features
- Modern dark theme interface
- Smooth animations with Framer Motion
- Interactive charts with Recharts
- Collapsible sidebar navigation
- Toast notifications
- Loading states
- Error handling

### 🔐 Security Features
- JWT token authentication
- Password hashing with bcrypt
- CORS protection
- Input validation
- SQL injection prevention
- XSS protection

## 🏗️ Architecture

```
uap/
├── aogiri-frontend/          # React frontend application
│   ├── public/               # Static files
│   ├── src/
│   │   ├── components/       # Reusable components
│   │   ├── context/          # React context (Auth)
│   │   ├── pages/            # Page components
│   │   ├── services/         # API services
│   │   └── App.js            # Main app component
│   └── package.json
│
├── aogiri-tree-backend/      # Laravel backend API
│   ├── app/
│   │   ├── Http/
│   │   │   └── Controllers/  # API controllers
│   │   └── Models/           # Eloquent models
│   ├── config/               # Configuration files
│   ├── database/
│   │   ├── migrations/       # Database migrations
│   │   └── seeders/          # Database seeders
│   ├── routes/
│   │   └── api.php           # API routes
│   └── composer.json
│
├── SETUP.md                  # Detailed setup guide
└── README.md                 # This file
```

## 🚀 Quick Start

### Prerequisites
- Node.js (v18+)
- PHP (v8.2+)
- Composer
- MySQL (v8.0+)

### Installation

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd uap
   ```

2. **Backend Setup:**
   ```bash
   cd aogiri-tree-backend
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan jwt:secret
   php artisan migrate
   php artisan storage:link
   php artisan serve
   ```

3. **Frontend Setup:**
   ```bash
   cd aogiri-frontend
   npm install
   npm start
   ```

4. **Access the application:**
   - Frontend: http://localhost:3000
   - Backend API: http://localhost:8000

For detailed setup instructions, see [SETUP.md](SETUP.md)

## 📚 Tech Stack

### Frontend
| Technology | Version | Purpose |
|------------|---------|---------|
| React | 19.2.3 | UI Framework |
| React Router | 7.11.0 | Routing |
| Tailwind CSS | 3.4.17 | Styling |
| Axios | 1.13.2 | HTTP Client |
| Framer Motion | 12.23.26 | Animations |
| Recharts | 3.6.0 | Charts |
| Lucide React | 0.562.0 | Icons |

### Backend
| Technology | Version | Purpose |
|------------|---------|---------|
| Laravel | 12 | PHP Framework |
| PHP | 8.2+ | Language |
| MySQL | 8.0+ | Database |
| JWT Auth | * | Authentication |
| Laravel Sanctum | 4.0 | API Authentication |

## 📖 API Documentation

### Authentication Endpoints

#### Register User
```http
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

#### Login
```http
POST /api/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

#### Get Current User
```http
GET /api/me
Authorization: Bearer {token}
```

### Personnel Endpoints

#### List All Personnel
```http
GET /api/personnel
Authorization: Bearer {token}
```

#### Create Personnel
```http
POST /api/personnel
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "full_name": "John Smith",
  "employee_id": "EMP001",
  "position": "Guard",
  "status": "active",
  "phone": "+1234567890",
  "photo": <file>
}
```

### Assignment Endpoints

#### List All Assignments
```http
GET /api/assignments
Authorization: Bearer {token}
```

#### Create Assignment
```http
POST /api/assignments
Authorization: Bearer {token}
Content-Type: application/json

{
  "personnel_id": 1,
  "client_name": "ABC Corp",
  "location": "Building A",
  "assignment_type": "Building Security",
  "start_date": "2025-01-01",
  "end_date": "2025-01-31",
  "shift": "Morning",
  "status": "scheduled"
}
```

For complete API documentation, see [SETUP.md](SETUP.md)

## 🧪 Testing

### Backend Tests
```bash
cd aogiri-tree-backend
php artisan test
```

### Frontend Tests
```bash
cd aogiri-frontend
npm test
```

## 🔧 Configuration

### Environment Variables

#### Backend (.env)
```env
APP_NAME="Aogiri Security"
APP_URL=http://localhost:8000
DB_DATABASE=aogiri_security
DB_USERNAME=root
DB_PASSWORD=
JWT_SECRET=your_secret_here
CORS_ALLOWED_ORIGINS=http://localhost:3000
```

#### Frontend
API endpoint is configured in `src/services/api.js`:
```javascript
baseURL: 'http://localhost:8000/api'
```

## 🐛 Troubleshooting

### Common Issues

**CORS Errors:**
- Ensure backend is running on port 8000
- Check CORS configuration in `config/cors.php`

**JWT Token Issues:**
- Run `php artisan jwt:secret`
- Clear browser localStorage

**Database Connection:**
- Verify MySQL is running
- Check credentials in `.env`

For more troubleshooting tips, see [SETUP.md](SETUP.md)

## 📝 Development

### Code Style
- **Frontend**: ESLint + Prettier
- **Backend**: PSR-12 coding standard

### Git Workflow
1. Create feature branch
2. Make changes
3. Test thoroughly
4. Submit pull request

### Adding Features

**New API Endpoint:**
1. Create controller in `app/Http/Controllers/Api`
2. Add route in `routes/api.php`
3. Add validation rules

**New Frontend Page:**
1. Create component in `src/pages`
2. Add route in `src/App.js`
3. Update navigation

## 🚢 Deployment

### Production Checklist
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure production database
- [ ] Set up SSL certificate
- [ ] Configure web server (Nginx/Apache)
- [ ] Build frontend: `npm run build`
- [ ] Cache Laravel config: `php artisan config:cache`
- [ ] Set up backup system
- [ ] Configure monitoring

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Open a pull request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 👥 Authors

- **Development Team** - Initial work

## 🙏 Acknowledgments

- Laravel Framework
- React Team
- Tailwind CSS
- All open-source contributors

## 📞 Support

For support and questions:
- 📧 Email: support@aogiri-security.com
- 📖 Documentation: [SETUP.md](SETUP.md)
- 🐛 Issues: GitHub Issues

## 🗺️ Roadmap

### Version 1.1
- [ ] Email notifications
- [ ] PDF report generation
- [ ] Advanced filtering
- [ ] Export to Excel

### Version 2.0
- [ ] Mobile app (React Native)
- [ ] Real-time notifications
- [ ] Multi-language support
- [ ] Advanced analytics

---

**Made with ❤️ by the Aogiri Security Team**

**Last Updated**: January 2025
