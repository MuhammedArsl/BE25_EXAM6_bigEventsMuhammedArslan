# Global Events Manager - Symfony Web Application

A complete Symfony-based web application for managing global events with full CRUD operations, filtering capabilities, and responsive design.

## Features

- **Event Management**: Create, read, update, and delete events
- **Event Filtering**: Filter events by type (Music, Sport, Movie, Theater)
- **Responsive Design**: Bootstrap-powered responsive UI that works on all devices
- **Event Details**: Comprehensive event information including:
  - Event name, date, and start time
  - Event description and type
  - Capacity management
  - Location details (street, ZIP, city)
  - Contact information (email, phone)
  - Event website URL
  - Event image support

## Requirements

- PHP 8.2 or higher
- MySQL database
- Composer
- Web server (Apache/Nginx) or PHP built-in server

## Installation

1. **Clone or download the project**
   ```bash
   # If using git
   git clone <repository-url>
   cd BE25_EXAM6_MuhammedArslan
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure the database**
   - Copy `.env` to `.env.local` if you need custom configuration
   - Update the `DATABASE_URL` in `.env` with your MySQL credentials:
   ```
   DATABASE_URL="mysql://username:password@127.0.0.1:3306/BE25_EXAM6_bigEventsMuhammedArslan"
   ```

4. **Create the database and run migrations**
   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```

5. **Start the development server**
   ```bash
   # Using PHP built-in server
   php -S localhost:8000 -t public
   
   # Or using Symfony CLI (if installed)
   symfony server:start
   ```

6. **Access the application**
   Open your browser and navigate to `http://localhost:8000`

## Usage

### Main Features

1. **View Events**: The homepage displays all events in a card-based layout
2. **Filter Events**: Use the filter buttons to show events by type
3. **Create Event**: Click "Add New Event" to create a new event
4. **View Event Details**: Click on any event card to see full details
5. **Edit Event**: Use the "Edit" button on the event detail page
6. **Delete Event**: Use the "Delete" button with confirmation modal

### Event Types

The application supports four event types:
- **Music**: Concerts, festivals, performances
- **Sport**: Games, tournaments, competitions
- **Movie**: Film screenings, premieres
- **Theater**: Plays, musicals, performances

## Project Structure

```
BE25_EXAM6_MuhammedArslan/
├── config/                 # Configuration files
│   ├── packages/          # Package configurations
│   └── routes.yaml        # Route definitions
├── migrations/            # Database migrations
├── public/               # Web root directory
├── src/
│   ├── Controller/       # Controllers
│   │   └── EventController.php
│   └── Entity/          # Doctrine entities
│       └── Event.php
├── templates/           # Twig templates
│   ├── base.html.twig  # Base template
│   └── event/          # Event-specific templates
│       ├── index.html.twig
│       ├── show.html.twig
│       ├── new.html.twig
│       └── edit.html.twig
└── var/                # Cache and logs
```

## Database Schema

The `events` table contains the following fields:

| Field | Type | Description |
|-------|------|-------------|
| id | INT (Primary Key) | Auto-incrementing ID |
| name | VARCHAR(255) | Event name |
| date | DATE | Event date |
| start_time | TIME | Event start time |
| description | TEXT | Event description |
| image_url | VARCHAR(500) | Optional event image URL |
| capacity | INT | Maximum attendees |
| contact_email | VARCHAR(255) | Contact email |
| contact_phone | VARCHAR(50) | Optional contact phone |
| address_street | VARCHAR(255) | Street address |
| address_zip | VARCHAR(20) | ZIP/postal code |
| address_city | VARCHAR(100) | City |
| url | VARCHAR(500) | Optional event website |
| type | VARCHAR(50) | Event type (music/sport/movie/theater) |

## Technologies Used

- **Backend**: Symfony 7.3
- **Database**: MySQL with Doctrine ORM
- **Frontend**: Twig templating engine
- **Styling**: Bootstrap 5.3
- **Icons**: Bootstrap Icons
- **Validation**: Symfony Validator component
- **Forms**: Custom HTML forms (no Twig form themes)

## Development Notes

- The application follows Symfony best practices
- All forms are built with custom HTML and Bootstrap styling
- Responsive design ensures compatibility across devices
- Input validation is handled both client-side and server-side
- The application includes proper error handling and flash messages

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify MySQL is running
   - Check database credentials in `.env`
   - Ensure the database exists

2. **Permission Errors**
   - Ensure `var/` directory is writable
   - Check file permissions on the project directory

3. **Missing Dependencies**
   - Run `composer install` to install all required packages
   - Clear cache with `php bin/console cache:clear`

### Useful Commands

```bash
# Clear cache
php bin/console cache:clear

# Check routes
php bin/console debug:router

# Validate database schema
php bin/console doctrine:schema:validate

# Create new migration
php bin/console make:migration
```

## License

This project is proprietary and created for educational purposes.
