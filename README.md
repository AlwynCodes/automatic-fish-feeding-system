# FeedSense — Smart Fishpond Management System

An ESP32-powered fish feeding system and web-based fishpond management platform designed for small-scale fish farmers.

## Project Overview

FeedSense aims to improve fishpond management through automated feeding, feeding schedules, feeding records, and centralized monitoring.

## Current Software Features

- User authentication and role-based access (Administrator and Farmer)
- Fishpond registration and management
- Sensor monitoring with simulated readings
- Water-quality thresholds and alert management
- Feeding schedules and feeding records
- Feeding reports and analytics
- Notifications and audit logs
- Automatic feeding schedule detection
- Feeding execution tracking

## Technology Stack

- **Backend:** Laravel 12
- **Language:** PHP 8.2+
- **Database:** MySQL
- **Frontend:** Blade, JavaScript, CSS
- **Hardware platform:** ESP32
- **Servo:** SG90 for the automatic feeder prototype

## Development Status

The Laravel application includes feeding schedule detection and pending feeding execution tracking.

Physical ESP32 integration and dispensing confirmation are still under development.

## Local Setup

1. Clone the repository.
2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Install frontend dependencies:

   ```bash
   npm install
   ```

4. Create your environment file:

   ```bash
   copy .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your MySQL database in `.env`.
7. Run migrations:

   ```bash
   php artisan migrate
   ```

8. Build frontend assets:

   ```bash
   npm run build
   ```

9. Start the application:

   ```bash
   php artisan serve
   ```

## Team Project

**Repository:** [automatic-fish-feeding-system](https://github.com/AlwynCodes/automatic-fish-feeding-system)

Developed as a smart fishpond management and automatic feeding system for small-scale fish farmers.