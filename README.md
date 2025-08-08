# ResumeAI - AI-Powered Resume & Cover Letter Generator

A modern SaaS application that helps job seekers create professional resumes and cover letters using AI. Built with Laravel (API) and React (frontend).

[![Deploy to Vercel](https://vercel.com/button)](https://vercel.com/new/clone?repository-url=https://github.com/your-username/resumeai)
[![Deploy to Railway](https://railway.app/button.svg)](https://railway.app/new/template?template=https://github.com/your-username/resumeai)

## 🚀 Live Demo

- **Frontend:** https://resumeai.vercel.app
- **Backend API:** https://resumeai-api.railway.app
- **Documentation:** https://docs.resumeai.com

## ✨ Features

- 🤖 **AI-Powered Generation**: Advanced AI algorithms create professional resumes and cover letters
- ⚡ **ATS-Optimized**: Resumes designed to pass Applicant Tracking Systems
- 📱 **Modern UI**: Clean, responsive design built with React and Tailwind CSS
- 🔐 **User Authentication**: Secure login/registration with Laravel Sanctum
- 💳 **Subscription System**: Free and Pro plans with Stripe integration
- 📄 **PDF Export**: Download generated documents as PDF (Pro feature)
- 🔗 **Document Sharing**: Share documents via unique links (Pro feature)
- 🎨 **Professional Templates**: Multiple industry-standard templates

## 🛠️ Tech Stack

### Frontend
- React 18 with TypeScript
- Tailwind CSS for styling
- React Router for navigation
- Axios for API communication
- React Toastify for notifications
- Heroicons for icons

### Backend
- Laravel 12 (PHP)
- Laravel Sanctum for API authentication
- OpenAI API for AI generation
- Stripe for payment processing
- DomPDF for PDF generation
- SQLite for database (can be changed to MySQL/PostgreSQL)

## 🚀 Quick Start

### Prerequisites
- Node.js 18+ and npm
- PHP 8.2+ and Composer
- OpenAI API key
- Stripe account (for payments)

### 1. Clone the Repository
```bash
git clone https://github.com/your-username/resumeai.git
cd resumeai
```

### 2. Frontend Setup

```bash
cd frontend
npm install
npm start
```

The frontend will be available at `http://localhost:3000`

### 3. Backend Setup

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Configure your `.env` file:
```env
APP_NAME="ResumeAI"
APP_URL=http://localhost:8000

# Database (SQLite for development)
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

# OpenAI Configuration
OPENAI_API_KEY=your_openai_api_key_here

# Stripe Configuration
STRIPE_KEY=your_stripe_publishable_key_here
STRIPE_SECRET=your_stripe_secret_key_here

# Sanctum Configuration
SANCTUM_STATEFUL_DOMAINS=localhost:3000,127.0.0.1:3000
```

Create the database and run migrations:
```bash
touch database/database.sqlite
php artisan migrate
php artisan serve
```

The API will be available at `http://localhost:8000`

## 🚀 Deployment

### Automated Deployment
```bash
./deploy.sh
```

### Manual Deployment

#### Frontend (Vercel)
```bash
cd frontend
npm run build
vercel --prod
```

#### Backend (Railway)
```bash
cd backend
railway up
```

For detailed deployment instructions, see [DEPLOYMENT.md](./DEPLOYMENT.md)

## 📊 API Endpoints

### Authentication
- `POST /api/register` - Register a new user
- `POST /api/login` - Login user
- `POST /api/logout` - Logout user (requires authentication)

### User Management
- `GET /api/user` - Get authenticated user info
- `PUT /api/user/profile` - Update user profile
- `POST /api/user/subscription` - Update subscription

### Content Generation
- `POST /api/generate-resume` - Generate AI resume
- `POST /api/generate-cover-letter` - Generate AI cover letter

### Pro Features
- `POST /api/export-pdf` - Export document as PDF
- `POST /api/share` - Share document via link

## 💰 Subscription Plans

### Free Plan
- 3 resume generations per month
- 3 cover letter generations per month
- Basic templates
- Email support

### Pro Plan ($9.99/month)
- Unlimited resume generations
- Unlimited cover letter generations
- Premium templates
- PDF download
- Document sharing
- Priority support

## 🔍 SEO Features

- ✅ **Meta Tags**: Complete Open Graph and Twitter Card support
- ✅ **Structured Data**: JSON-LD implementation
- ✅ **Sitemap**: Automatic XML sitemap generation
- ✅ **Robots.txt**: Search engine crawling configuration
- ✅ **Performance**: Optimized for Core Web Vitals
- ✅ **Mobile**: Responsive design with PWA support

## 📈 Analytics & Monitoring

- **Google Analytics**: Traffic and conversion tracking
- **Search Console**: SEO performance monitoring
- **Error Tracking**: Comprehensive error logging
- **Uptime Monitoring**: 99.9% uptime guarantee

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

- **Documentation**: [https://docs.resumeai.com](https://docs.resumeai.com)
- **Email**: support@resumeai.com
- **Issues**: [GitHub Issues](https://github.com/your-username/resumeai/issues)
- **Discord**: [Join our community](https://discord.gg/resumeai)

## 🙏 Acknowledgments

- [OpenAI](https://openai.com) for AI capabilities
- [Stripe](https://stripe.com) for payment processing
- [Laravel](https://laravel.com) for the backend framework
- [React](https://reactjs.org) for the frontend framework
- [Tailwind CSS](https://tailwindcss.com) for styling

## 📊 Project Status

![GitHub stars](https://img.shields.io/github/stars/your-username/resumeai)
![GitHub forks](https://img.shields.io/github/forks/your-username/resumeai)
![GitHub issues](https://img.shields.io/github/issues/your-username/resumeai)
![GitHub pull requests](https://img.shields.io/github/issues-pr/your-username/resumeai)
![GitHub license](https://img.shields.io/github/license/your-username/resumeai)

---

**Made with ❤️ by the ResumeAI Team**

*Transform your career with AI-powered resume building* 