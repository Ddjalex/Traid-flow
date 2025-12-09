# Trade Flow Globalex - PHP Trading Platform

## Overview
A professional trading platform website built with pure PHP, HTML, CSS, and JavaScript. The design is inspired by modern forex/trading platforms with a dark theme and blue accent colors.

## Project Structure
```
/
├── config.php              # Site configuration and session handling
├── index.php               # Homepage with all main sections
├── login.php               # User login page
├── register.php            # User registration page
├── about.php               # About us page
├── contact.php             # Contact form page
├── favicon.svg             # Site favicon
├── includes/
│   ├── header.php          # Navigation header component
│   └── footer.php          # Footer component
├── assets/
│   ├── css/
│   │   └── style.css       # Full site styling
│   └── js/
│       └── main.js         # JavaScript for interactions
```

## Features
- Responsive dark-themed design
- Hero slider with rotating content
- Real-time style market ticker
- Statistics section (execution speed, leverage, instruments)
- Feature cards highlighting platform benefits
- Live price display for currency pairs
- Trading instruments section
- Testimonial section
- Partner logos section
- Platform section with app download buttons and awards
- Pricing plans (Starter, Basic, Premium, Elite)
- FAQ accordion
- Login/Register forms
- About and Contact pages
- Mobile-responsive navigation

## Running the Project
The site runs on PHP's built-in development server:
```
php -S 0.0.0.0:5000
```

## Technical Details
- **Language**: PHP 8.4
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Server Port**: 5000
- **Database**: PostgreSQL (via DATABASE_URL)

## Environment Variables Required
The following environment variables must be set in Replit Secrets:

| Variable | Description |
|----------|-------------|
| `BREVO_API_KEY` | Brevo (Sendinblue) API key for sending verification emails |
| `DATABASE_URL` | PostgreSQL database connection URL (auto-configured) |

To set these:
1. Click the "Secrets" (lock icon) in the left sidebar
2. Add each variable with its value

## Design Colors
- Primary Blue: #3b82f6
- Dark Background: #0f1419
- Card Background: #1f2937
- Text: #e5e7eb
- Muted Text: #9ca3af
