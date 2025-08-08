#!/bin/bash

# ResumeAI Deployment Script
# This script automates the deployment process for both frontend and backend

set -e

echo "🚀 Starting ResumeAI Deployment..."

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if required tools are installed
check_requirements() {
    print_status "Checking deployment requirements..."
    
    if ! command -v node &> /dev/null; then
        print_error "Node.js is not installed. Please install Node.js 18+"
        exit 1
    fi
    
    if ! command -v npm &> /dev/null; then
        print_error "npm is not installed"
        exit 1
    fi
    
    if ! command -v php &> /dev/null; then
        print_error "PHP is not installed. Please install PHP 8.2+"
        exit 1
    fi
    
    if ! command -v composer &> /dev/null; then
        print_error "Composer is not installed"
        exit 1
    fi
    
    print_status "All requirements met ✓"
}

# Build frontend for production
build_frontend() {
    print_status "Building frontend for production..."
    
    cd frontend
    
    # Install dependencies
    npm ci --production
    
    # Build for production
    npm run build
    
    # Check if build was successful
    if [ ! -d "build" ]; then
        print_error "Frontend build failed"
        exit 1
    fi
    
    print_status "Frontend build completed ✓"
    cd ..
}

# Build backend for production
build_backend() {
    print_status "Building backend for production..."
    
    cd backend
    
    # Install dependencies
    composer install --no-dev --optimize-autoloader
    
    # Generate application key
    php artisan key:generate --force
    
    # Clear and cache configurations
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    
    print_status "Backend build completed ✓"
    cd ..
}

# Deploy to Vercel (Frontend)
deploy_frontend() {
    print_status "Deploying frontend to Vercel..."
    
    if ! command -v vercel &> /dev/null; then
        print_warning "Vercel CLI not found. Installing..."
        npm install -g vercel
    fi
    
    cd frontend
    
    # Deploy to Vercel
    vercel --prod --yes
    
    print_status "Frontend deployed to Vercel ✓"
    cd ..
}

# Deploy to Railway (Backend)
deploy_backend() {
    print_status "Deploying backend to Railway..."
    
    if ! command -v railway &> /dev/null; then
        print_warning "Railway CLI not found. Installing..."
        npm install -g @railway/cli
    fi
    
    cd backend
    
    # Deploy to Railway
    railway up
    
    print_status "Backend deployed to Railway ✓"
    cd ..
}

# Run tests
run_tests() {
    print_status "Running tests..."
    
    # Frontend tests
    cd frontend
    npm test -- --watchAll=false --passWithNoTests
    cd ..
    
    # Backend tests
    cd backend
    php artisan test
    cd ..
    
    print_status "All tests passed ✓"
}

# Update environment variables
update_env() {
    print_status "Updating environment variables..."
    
    # Frontend environment
    if [ -f "frontend/.env.production" ]; then
        print_status "Frontend environment file found"
    else
        print_warning "Create frontend/.env.production with production variables"
    fi
    
    # Backend environment
    if [ -f "backend/.env.production" ]; then
        print_status "Backend environment file found"
    else
        print_warning "Create backend/.env.production with production variables"
    fi
}

# Main deployment function
main() {
    print_status "Starting ResumeAI deployment process..."
    
    # Check requirements
    check_requirements
    
    # Run tests
    run_tests
    
    # Build applications
    build_frontend
    build_backend
    
    # Update environment
    update_env
    
    # Deploy applications
    deploy_frontend
    deploy_backend
    
    print_status "🎉 Deployment completed successfully!"
    print_status "Frontend: https://your-app.vercel.app"
    print_status "Backend: https://your-app.railway.app"
    print_status "Next steps:"
    print_status "1. Update DNS settings"
    print_status "2. Configure SSL certificates"
    print_status "3. Set up monitoring"
    print_status "4. Test all features"
}

# Run main function
main "$@"
