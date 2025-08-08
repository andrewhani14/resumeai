#!/bin/bash

echo "🚀 Setting up ResumeAI - AI-Powered Resume & Cover Letter Generator"
echo "================================================================"

# Check if Node.js is installed
if ! command -v node &> /dev/null; then
    echo "❌ Node.js is not installed. Please install Node.js 18+ first."
    exit 1
fi

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed. Please install PHP 8.2+ first."
    exit 1
fi

# Check if Composer is installed
if ! command -v composer &> /dev/null; then
    echo "❌ Composer is not installed. Please install Composer first."
    exit 1
fi

echo "✅ Prerequisites check passed!"

# Frontend Setup
echo ""
echo "📱 Setting up Frontend..."
cd frontend

echo "Installing npm dependencies..."
npm install

if [ $? -eq 0 ]; then
    echo "✅ Frontend dependencies installed successfully!"
else
    echo "❌ Failed to install frontend dependencies"
    exit 1
fi

cd ..

# Backend Setup
echo ""
echo "🔧 Setting up Backend..."
cd backend

echo "Installing Composer dependencies..."
composer install

if [ $? -eq 0 ]; then
    echo "✅ Backend dependencies installed successfully!"
else
    echo "❌ Failed to install backend dependencies"
    exit 1
fi

# Create .env file if it doesn't exist
if [ ! -f .env ]; then
    echo "Creating .env file..."
    cp .env.example .env
    echo "✅ .env file created!"
else
    echo "ℹ️  .env file already exists"
fi

# Generate application key
echo "Generating application key..."
php artisan key:generate

# Create database
echo "Creating SQLite database..."
touch database/database.sqlite

# Run migrations
echo "Running database migrations..."
php artisan migrate

if [ $? -eq 0 ]; then
    echo "✅ Database setup completed!"
else
    echo "❌ Failed to run migrations"
    exit 1
fi

cd ..

echo ""
echo "🎉 Setup completed successfully!"
echo ""
echo "📋 Next steps:"
echo "1. Configure your .env file in the backend directory with:"
echo "   - OPENAI_API_KEY"
echo "   - STRIPE_KEY and STRIPE_SECRET (for payments)"
echo ""
echo "2. Start the backend server:"
echo "   cd backend && php artisan serve"
echo ""
echo "3. Start the frontend server:"
echo "   cd frontend && npm start"
echo ""
echo "4. Open http://localhost:3000 in your browser"
echo ""
echo "📚 For more information, see the README.md file"
echo ""
echo "Happy coding! 🚀" 