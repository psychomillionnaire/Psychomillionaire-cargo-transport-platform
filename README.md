# Psychomillionaire Cargo Transport Platform

A PHP-based Laravel application for air cargo transportation from China to Tanzania.

## Features

✅ **User Registration & Authentication**
- Shipper registration with company details
- Secure login system
- User profile management

✅ **Route Management**
- Display all available routes
- China to Tanzania route listings
- Route pricing and delivery estimates

✅ **Dynamic Pricing System**
- Cargo type-based pricing
- Weight-based calculations
- Surcharge management
- Insurance options

✅ **Shipment Tracking**
- Real-time tracking numbers
- Shipment status updates
- Pickup and delivery dates
- Special handling notes

## Technology Stack

- **Backend**: Laravel 10.x
- **Database**: MongoDB
- **ODM**: jenssegers/laravel-mongodb
- **Language**: PHP 8.1+

## Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- MongoDB Community Server
- Git

### Setup Steps

1. **Clone the repository**
```bash
git clone https://github.com/psychomillionnaire/Psychomillionaire-cargo-transport-platform.git
cd Psychomillionaire-cargo-transport-platform
```

2. **Install dependencies**
```bash
composer install
```

3. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure MongoDB in .env**
```
DB_CONNECTION=mongodb
DB_HOST=127.0.0.1
DB_PORT=27017
DB_DATABASE=cargo_transport
DB_USERNAME=
DB_PASSWORD=
```

5. **Start MongoDB**
```bash
# On Windows
mongod

# On macOS (if installed via Homebrew)
brew services start mongodb-community

# On Linux
sudo systemctl start mongod
```

6. **Run the development server**
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## API Endpoints

### Authentication
- `POST /api/register` - Register a new shipper
- `POST /api/login` - Login shipper

### Routes
- `GET /api/routes` - List all active routes
- `GET /api/routes/china-tanzania` - List China to Tanzania routes
- `GET /api/routes/{id}` - Get specific route
- `POST /api/routes` - Create new route (admin)
- `PUT /api/routes/{id}` - Update route (admin)
- `DELETE /api/routes/{id}` - Delete route (admin)

### Pricing
- `GET /api/pricing` - List all pricing tiers
- `POST /api/pricing/calculate` - Calculate shipping cost
- `POST /api/pricing` - Create pricing tier (admin)

### Shipments
- `POST /api/shipments` - Create new shipment
- `GET /api/shipments/track/{trackingNumber}` - Track shipment
- `GET /api/shipments/user/{userId}` - Get user shipments
- `PUT /api/shipments/{id}/status` - Update shipment status

## Sample API Requests

### Register User
```json
POST /api/register
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "phone": "+255123456789",
  "company_name": "Ace Logistics",
  "address": "123 Main Street",
  "city": "Dar es Salaam",
  "country": "Tanzania"
}
```

### Calculate Shipping Price
```json
POST /api/pricing/calculate
{
  "weight_kg": 100,
  "cargo_type": "Electronics",
  "route_id": "route_id_here",
  "insurance": true
}
```

### Create Shipment
```json
POST /api/shipments
{
  "user_id": "user_id_here",
  "route_id": "route_id_here",
  "cargo_type": "Electronics",
  "weight_kg": 50,
  "description": "Computer equipment",
  "quantity": 10,
  "total_price": 5000,
  "insurance_required": true,
  "insurance_cost": 250,
  "pickup_date": "2026-05-20",
  "special_handling": "Fragile - Handle with care"
}
```

## Project Structure

```
app/
├── Http/
│   └── Controllers/
│       ├── RegisteredUserController.php
│       ├── RouteController.php
│       ├── PricingController.php
│       └── ShipmentController.php
├── Models/
│   ├── User.php
│   ├── Route.php
│   ├── Pricing.php
│   └── Shipment.php
routes/
├── api.php
.env.example
composer.json
```

## Future Enhancements

- [ ] Payment integration (Stripe, PayPal)
- [ ] Email notifications
- [ ] Admin dashboard
- [ ] Advanced reporting
- [ ] Mobile app
- [ ] Real-time notifications via WebSockets
- [ ] Multi-language support

## Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License.

## Support

For support, email support@psychomillionaire.com or open an issue on GitHub.
