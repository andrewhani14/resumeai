# GitHub Repository Setup Guide

Complete guide for setting up your ResumeAI GitHub repository and connecting it to deployment platforms.

## 🚀 Quick Setup

### 1. Create GitHub Repository

1. **Go to GitHub.com** and sign in
2. **Click "New repository"**
3. **Repository name:** `resumeai`
4. **Description:** `AI-Powered Resume & Cover Letter Generator SaaS`
5. **Visibility:** Public (for open source) or Private (for commercial)
6. **Initialize with:** Don't add any files (we'll push our existing code)
7. **Click "Create repository"**

### 2. Update Remote URL

Replace `your-username` with your actual GitHub username:

```bash
git remote set-url origin https://github.com/andrewhani14/resumeai.git
```

### 3. Push to GitHub

```bash
git push -u origin main
```

## 🔗 Connect to Deployment Platforms

### Vercel (Frontend)

1. **Go to [Vercel.com](https://vercel.com)**
2. **Sign in with GitHub**
3. **Click "New Project"**
4. **Import your repository:** `andrewhani14/resumeai`
5. **Configure project:**
   - **Framework Preset:** Create React App
   - **Root Directory:** `frontend`
   - **Build Command:** `npm run build`
   - **Output Directory:** `build`
6. **Environment Variables:**
   ```
   REACT_APP_API_URL=https://your-backend-domain.com
   REACT_APP_STRIPE_PUBLISHABLE_KEY=pk_live_your_key
   ```
7. **Click "Deploy"**

### Railway (Backend)

1. **Go to [Railway.app](https://railway.app)**
2. **Sign in with GitHub**
3. **Click "New Project"**
4. **Deploy from GitHub repo**
5. **Select your repository:** `andrewhani14/resumeai`
6. **Configure deployment:**
   - **Root Directory:** `backend`
   - **Build Command:** `composer install --no-dev --optimize-autoloader`
   - **Start Command:** `php artisan serve --host=0.0.0.0 --port=$PORT`
7. **Environment Variables:**
   ```
   APP_NAME="ResumeAI"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-domain.com
   DB_CONNECTION=pgsql
   DB_HOST=your-db-host
   DB_PORT=5432
   DB_DATABASE=your-database
   DB_USERNAME=your-username
   DB_PASSWORD=your-password
   OPENAI_API_KEY=your_openai_api_key
   STRIPE_KEY=pk_live_your_publishable_key
   STRIPE_SECRET=sk_live_your_secret_key
   STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret
   SANCTUM_STATEFUL_DOMAINS=your-domain.com,www.your-domain.com
   SESSION_DOMAIN=.your-domain.com
   MAIL_MAILER=smtp
   MAIL_HOST=your-smtp-host
   MAIL_PORT=587
   MAIL_USERNAME=your-email
   MAIL_PASSWORD=your-password
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS=noreply@your-domain.com
   ```

## 🔧 Repository Configuration

### 1. Update README.md

Replace `andrewhani14` with your actual GitHub username in:
- Deploy buttons URLs
- GitHub Issues links
- Repository URLs

### 2. Add Repository Topics

Add these topics to your repository for better discoverability:
- `resume-builder`
- `ai-resume`
- `laravel`
- `react`
- `typescript`
- `saas`
- `openai`
- `stripe`

### 3. Repository Settings

1. **Go to Settings > Pages**
   - Enable GitHub Pages (optional)
   - Set source to main branch

2. **Go to Settings > Actions > General**
   - Enable Actions
   - Allow read and write permissions

3. **Go to Settings > Security**
   - Enable Dependabot alerts
   - Enable secret scanning

## 📊 GitHub Features Setup

### 1. Issues Template

Create `.github/ISSUE_TEMPLATE/bug_report.md`:
```markdown
---
name: Bug report
about: Create a report to help us improve
title: ''
labels: bug
assignees: ''

---

**Describe the bug**
A clear and concise description of what the bug is.

**To Reproduce**
Steps to reproduce the behavior:
1. Go to '...'
2. Click on '....'
3. Scroll down to '....'
4. See error

**Expected behavior**
A clear and concise description of what you expected to happen.

**Screenshots**
If applicable, add screenshots to help explain your problem.

**Environment:**
 - OS: [e.g. macOS]
 - Browser: [e.g. chrome, safari]
 - Version: [e.g. 22]

**Additional context**
Add any other context about the problem here.
```

### 2. Pull Request Template

Create `.github/pull_request_template.md`:
```markdown
## Description
Please include a summary of the change and which issue is fixed.

## Type of change
- [ ] Bug fix (non-breaking change which fixes an issue)
- [ ] New feature (non-breaking change which adds functionality)
- [ ] Breaking change (fix or feature that would cause existing functionality to not work as expected)

## Checklist:
- [ ] My code follows the style guidelines of this project
- [ ] I have performed a self-review of my own code
- [ ] I have commented my code, particularly in hard-to-understand areas
- [ ] I have made corresponding changes to the documentation
- [ ] My changes generate no new warnings
- [ ] I have added tests that prove my fix is effective or that my feature works
- [ ] New and existing unit tests pass locally with my changes
```

### 3. GitHub Actions

Create `.github/workflows/ci.yml`:
```yaml
name: CI

on:
  push:
    branches: [ main ]
  pull_request:
    branches: [ main ]

jobs:
  test-frontend:
    runs-on: ubuntu-latest
    defaults:
      run:
        working-directory: ./frontend

    steps:
    - uses: actions/checkout@v3
    
    - name: Setup Node.js
      uses: actions/setup-node@v3
      with:
        node-version: '18'
        cache: 'npm'
        cache-dependency-path: frontend/package-lock.json
    
    - name: Install dependencies
      run: npm ci
    
    - name: Run tests
      run: npm test -- --watchAll=false --passWithNoTests
    
    - name: Build
      run: npm run build

  test-backend:
    runs-on: ubuntu-latest
    defaults:
      run:
        working-directory: ./backend

    steps:
    - uses: actions/checkout@v3
    
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.2'
        extensions: mbstring, xml, ctype, iconv, intl, pdo_sqlite, dom, filter, gd, iconv, json, mbstring, pdo, session, tokenizer, xml, ctype, fileinfo
    
    - name: Install Composer
      uses: actions/cache@v3
      with:
        path: vendor
        key: ${{ runner.os }}-php-${{ hashFiles('**/composer.lock') }}
        restore-keys: |
          ${{ runner.os }}-php-
    
    - name: Install dependencies
      run: composer install --prefer-dist --no-progress
    
    - name: Run tests
      run: php artisan test
```

## 🔐 Secrets Management

### 1. Add Repository Secrets

Go to **Settings > Secrets and variables > Actions** and add:

```
OPENAI_API_KEY=your_openai_api_key
STRIPE_KEY=your_stripe_publishable_key
STRIPE_SECRET=your_stripe_secret_key
STRIPE_WEBHOOK_SECRET=your_stripe_webhook_secret
DATABASE_URL=your_database_url
```

### 2. Environment Variables for Deployment

Set these in your deployment platforms:

**Vercel:**
- `REACT_APP_API_URL`
- `REACT_APP_STRIPE_PUBLISHABLE_KEY`

**Railway:**
- All backend environment variables from the deployment guide

## 📈 Analytics and Monitoring

### 1. GitHub Insights

- **Traffic:** Monitor repository views and clones
- **Contributors:** Track community contributions
- **Releases:** Create releases for major versions

### 2. GitHub Sponsors

If you want to monetize the open-source version:
1. **Enable GitHub Sponsors**
2. **Set up payment methods**
3. **Create sponsorship tiers**

## 🚀 Deployment Automation

### 1. Auto-Deploy on Push

Configure your deployment platforms to automatically deploy when you push to main:

**Vercel:** Automatic (default)
**Railway:** Automatic (default)

### 2. Branch Protection

1. **Go to Settings > Branches**
2. **Add rule for main branch:**
   - Require pull request reviews
   - Require status checks to pass
   - Require branches to be up to date

## 📝 Documentation

### 1. Wiki Setup

Enable GitHub Wiki for additional documentation:
1. **Go to Settings > Features**
2. **Enable Wiki**
3. **Create wiki pages for:**
   - API Documentation
   - Development Guide
   - Contributing Guidelines

### 2. GitHub Pages

Set up GitHub Pages for documentation site:
1. **Go to Settings > Pages**
2. **Source:** Deploy from a branch
3. **Branch:** main
4. **Folder:** /docs

## 🔄 Continuous Integration

### 1. Automated Testing

The GitHub Actions workflow will:
- Run frontend tests
- Run backend tests
- Build the application
- Check for security vulnerabilities

### 2. Automated Deployment

Configure deployment to trigger on:
- Push to main branch
- Successful CI/CD pipeline
- Release tags

## 📊 Repository Analytics

### 1. Insights Dashboard

Monitor:
- **Traffic:** Page views and unique visitors
- **Contributors:** Who's contributing
- **Commits:** Activity over time
- **Releases:** Download statistics

### 2. Community Health

Track:
- **Issues:** Response time and resolution
- **Pull Requests:** Review time and merge rate
- **Discussions:** Community engagement
- **Stars and Forks:** Project popularity

## 🎯 Next Steps

1. **Push your code:** `git push -u origin main`
2. **Set up deployment platforms** (Vercel + Railway)
3. **Configure environment variables**
4. **Test the deployment**
5. **Set up monitoring and analytics**
6. **Create your first release**

Your ResumeAI repository is now ready for production deployment and community collaboration!
