#!/bin/bash
# Quick Setup Script for Airbrush Ordering System
# Run this after extracting the project

echo "🚀 Airbrush Ordering System - Quick Setup"
echo "==========================================="
echo ""

# Step 1: Install dependencies
echo "📦 Installing dependencies..."
composer install

# Step 2: Generate app key
echo "🔑 Generating application key..."
php artisan key:generate

# Step 3: Publish Spatie Permission
echo "📋 Publishing Spatie Permission..."
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# Step 4: Database migrations
echo "🗄️  Running database migrations..."
php artisan migrate

# Step 5: Seed demo data
echo "🌱 Seeding demo data..."
php artisan db:seed

# Step 6: Create storage link
echo "📁 Creating storage link for images..."
php artisan storage:link

echo ""
echo "✅ Setup Complete!"
echo ""
echo "📝 Next steps:"
echo "1. Configure .env file with your database credentials"
echo "2. Run: php artisan serve"
echo "3. Visit: http://localhost:8000/admin/dashboard"
echo ""
echo "🔑 Test Credentials:"
echo "   Admin:      admin@airbrush.test / password"
echo "   Manager:    manager@airbrush.test / password"
echo "   Staff:      staff@airbrush.test / password"
echo ""
