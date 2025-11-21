# RPLMart - Login Application

A simple web application for managing a product inventory system with user authentication and authorization. This application provides a login system, user registration, and product management features.

## Features

- **User Authentication**: Secure login and registration system with password hashing
- **User Management**: View list of registered users
- **Product Management**: Create, read, update, and delete products
- **Dashboard**: Admin dashboard with basic statistics
- **Responsive Design**: Clean and user-friendly interface

## Technologies Used

- **Backend**: PHP
- **Database**: MySQL
- **Frontend**: HTML, CSS
- **Server**: Apache (XAMPP)

## Database Setup

The application uses a MySQL database named `login_db` with the following tables:

### Users Table
- `id`: Auto-incrementing primary key
- `username`: User's login name
- `password`: Hashed password

### Products Table
- `id`: Auto-incrementing primary key
- `name`: Product name
- `price`: Product price (decimal)

## Installation

1. Make sure you have XAMPP installed on your system
2. Place the application files in your XAMPP `htdocs` directory
3. Start Apache and MySQL services in XAMPP Control Panel
4. Create a MySQL database named `login_db`
5. Execute the `setup_database.sql` file to create required tables and sample data
6. Access the application via `http://localhost/login-app`

## Usage

1. Register a new account by visiting `register.php`
2. Login with your credentials at `login.php`
3. Once logged in, you can:
   - View dashboard at `index.php`
   - Manage products at `products.php`
   - View users at `users.php`
   - Logout using the logout button

## File Structure

```
login-app/
├── index.php          # Dashboard page
├── login.php          # Login page
├── register.php       # Registration page
├── logout.php         # Logout functionality
├── config.php         # Database configuration
├── products.php       # Product listing page
├── users.php          # User listing page
├── add_product.php    # Add new product page
├── edit_product.php   # Edit product page
├── delete_product.php # Delete product functionality
├── proses_add_product.php # Process product addition
├── setup_database.sql # Database schema and sample data
├── style.css          # Main stylesheet
└── style-login.css    # Login page stylesheet
```

## Security Features

- Passwords are hashed using PHP's `password_hash()` function
- Session management for user authentication
- Input validation and sanitization
- SQL injection prevention using `mysqli_real_escape_string()`

## Screenshots

*Note: Actual screenshots would be included in a production environment*

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is open source and available under the [MIT License](LICENSE).