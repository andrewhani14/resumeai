# ResumeAI Deployment Guide

This guide covers the complete deployment process for the ResumeAI SaaS application, including frontend, backend, database, and SEO optimization.

## 🚀 Quick Start Deployment

### Prerequisites
- Node.js 18+ and npm
- PHP 8.2+ and Composer
- Git repository access
- Domain name (recommended: resumeai.com, resumebuilder.pro, etc.)
- OpenAI API key
- Stripe account for payments

### 1. Automated Deployment

Run the deployment script:
```bash
./deploy.sh
```

This will:
- ✅ Check all requirements
- ✅ Run tests
- ✅ Build frontend and backend
- ✅ Deploy to Vercel (frontend) and Railway (backend)
- ✅ Set up environment variables

## 📋 Manual Deployment Steps

### Frontend Deployment (Vercel)

1. **Install Vercel CLI:**
```bash
npm install -g vercel
```

2. **Navigate to frontend directory:**
```bash
cd frontend
```

3. **Build for production:**
```bash
npm run build
```

4. **Deploy to Vercel:**
```bash
vercel --prod
```

5. **Set environment variables in Vercel dashboard:**
```env
REACT_APP_API_URL=https://your-backend-domain.com
REACT_APP_STRIPE_PUBLISHABLE_KEY=pk_live_your_key
```

### Backend Deployment (Railway)

1. **Install Railway CLI:**
```bash
npm install -g @railway/cli
```

2. **Navigate to backend directory:**
```bash
cd backend
```

3. **Deploy to Railway:**
```bash
railway up
```

4. **Set environment variables in Railway dashboard:**
```env
APP_NAME="ResumeAI"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_CONNECTION=pgsql
DB_HOST=your-db-host
DB_PORT=5432
DB_DATABASE=your-database
DB_USERNAME=your-username
DB_PASSWORD=your-password

# OpenAI
OPENAI_API_KEY=your_openai_api_key

# Stripe
STRIPE_KEY=pk_live_your_publishable_key
STRIPE_SECRET=sk_live_your_secret_key
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret

# Sanctum
SANCTUM_STATEFUL_DOMAINS=your-domain.com,www.your-domain.com
SESSION_DOMAIN=.your-domain.com

# Mail
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@your-domain.com
```

## 🔧 Environment Configuration

### Production Environment Variables

Create `.env.production` files for both frontend and backend:

**Frontend (.env.production):**
```env
REACT_APP_API_URL=https://your-backend-domain.com
REACT_APP_STRIPE_PUBLISHABLE_KEY=pk_live_your_key
REACT_APP_GA_TRACKING_ID=G-XXXXXXXXXX
```

**Backend (.env.production):**
```env
APP_NAME="ResumeAI"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database (PostgreSQL recommended for production)
DB_CONNECTION=pgsql
DB_HOST=your-db-host
DB_PORT=5432
DB_DATABASE=your-database
DB_USERNAME=your-username
DB_PASSWORD=your-password

# OpenAI Configuration
OPENAI_API_KEY=your_openai_api_key

# Stripe Configuration (Production keys)
STRIPE_KEY=pk_live_your_publishable_key
STRIPE_SECRET=sk_live_your_secret_key
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret

# Sanctum Configuration
SANCTUM_STATEFUL_DOMAINS=your-domain.com,www.your-domain.com
SESSION_DOMAIN=.your-domain.com

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@your-domain.com

# Cache and Queue
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

## 🗄️ Database Setup

### PostgreSQL (Recommended for Production)

1. **Create database on Railway/Heroku/AWS RDS**
2. **Update database configuration:**
```env
DB_CONNECTION=pgsql
DB_HOST=your-db-host
DB_PORT=5432
DB_DATABASE=your-database
DB_USERNAME=your-username
DB_PASSWORD=your-password
```

3. **Run migrations:**
```bash
php artisan migrate --force
```

### MySQL Alternative

If using MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=your-mysql-host
DB_PORT=3306
DB_DATABASE=your-database
DB_USERNAME=your-username
DB_PASSWORD=your-password
```

## 🔐 SSL and Domain Setup

### 1. Domain Configuration

1. **Purchase domain** (e.g., resumeai.com)
2. **Configure DNS:**
   - A record: Point to your hosting IP
   - CNAME: www → your-domain.com

### 2. SSL Certificate

**Vercel:** Automatic SSL
**Railway:** Automatic SSL
**Custom domain:** Use Let's Encrypt

### 3. Force HTTPS

Update your `.htaccess` or hosting configuration to redirect HTTP to HTTPS.

## 📊 Monitoring and Analytics

### 1. Google Analytics

Add to your React app:
```javascript
// In index.html
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-XXXXXXXXXX');
</script>
```

### 2. Error Tracking

**Sentry Setup:**
```bash
npm install @sentry/react @sentry/tracing
```

### 3. Uptime Monitoring

- **Uptime Robot:** Free uptime monitoring
- **Pingdom:** Advanced monitoring
- **StatusCake:** Comprehensive monitoring

## 🔍 SEO Optimization

### 1. Meta Tags

Already configured in `frontend/public/index.html` with:
- Open Graph tags
- Twitter Card tags
- Structured data
- Canonical URLs

### 2. Sitemap

Automatically generated at `/sitemap.xml`

### 3. Robots.txt

Configured at `/robots.txt`

### 4. Performance Optimization

**Frontend:**
- Code splitting
- Lazy loading
- Image optimization
- Gzip compression

**Backend:**
- Route caching
- Config caching
- Database query optimization

## 💳 Payment Integration

### Stripe Setup

1. **Create Stripe account**
2. **Get API keys:**
   - Publishable key (frontend)
   - Secret key (backend)
   - Webhook secret

3. **Configure webhooks:**
   - URL: `https://your-backend.com/api/stripe/webhook`
   - Events: `customer.subscription.created`, `customer.subscription.updated`, `customer.subscription.deleted`

4. **Test payment flow:**
   - Use Stripe test cards
   - Verify webhook handling
   - Test subscription management

## 📧 Email Configuration

### SMTP Setup

**Recommended providers:**
- SendGrid
- Mailgun
- Amazon SES

**Configuration:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=your_sendgrid_api_key
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@your-domain.com
```

## 🚀 Performance Optimization

### Frontend

1. **Build optimization:**
```bash
npm run build
```

2. **Bundle analysis:**
```bash
npm run analyze
```

3. **Lighthouse audit:**
```bash
npm run lighthouse
```

### Backend

1. **Cache optimization:**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

2. **Database optimization:**
- Add indexes
- Optimize queries
- Use database connection pooling

## 🔒 Security Measures

### 1. Environment Variables
- Never commit `.env` files
- Use different keys for development/production
- Rotate keys regularly

### 2. HTTPS
- Force HTTPS everywhere
- Use HSTS headers
- Configure secure cookies

### 3. Input Validation
- Validate all user inputs
- Use CSRF protection
- Implement rate limiting

### 4. Database Security
- Use parameterized queries
- Implement proper authentication
- Regular security updates

## 📈 Post-Deployment Checklist

- [ ] Test all features in production
- [ ] Verify payment processing
- [ ] Check email delivery
- [ ] Monitor error logs
- [ ] Set up backup procedures
- [ ] Configure monitoring alerts
- [ ] Test SSL certificates
- [ ] Verify SEO meta tags
- [ ] Check mobile responsiveness
- [ ] Test performance metrics

## 🆘 Troubleshooting

### Common Issues

1. **Build failures:**
   - Check Node.js version
   - Clear npm cache
   - Update dependencies

2. **Database connection:**
   - Verify credentials
   - Check firewall settings
   - Test connection manually

3. **CORS errors:**
   - Update Sanctum configuration
   - Check domain settings
   - Verify API URL

4. **Payment issues:**
   - Verify Stripe keys
   - Check webhook configuration
   - Test with Stripe test mode

### Support Resources

- [Laravel Documentation](https://laravel.com/docs)
- [React Documentation](https://reactjs.org/docs)
- [Vercel Documentation](https://vercel.com/docs)
- [Railway Documentation](https://docs.railway.app)
- [Stripe Documentation](https://stripe.com/docs)

## 📞 Support

For deployment support:
- Email: support@resumeai.com
- Documentation: https://docs.resumeai.com
- GitHub Issues: https://github.com/your-repo/issues
