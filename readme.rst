# Hospital Management Information System (HMIS)

## Overview
Hospital Management Information System (HMIS) is a comprehensive web application built using CodeIgniter PHP framework. The system is designed to streamline hospital operations, manage patient records, and improve healthcare service delivery.

## Features
- Patient Management
  - Registration & Appointments
  - Medical History
  - Treatment Records
  - Billing Information

- Doctor Management
  - Doctor Profiles
  - Schedules & Appointments
  - Patient Assignment
  - Performance Tracking

- Administrative Functions
  - User Management
  - Department Management
  - Inventory Control
  - Financial Reports

- Pharmacy Management
  - Drug Inventory
  - Prescription Management
  - Stock Alerts

## Technical Requirements
- PHP version 5.4 or newer (recommended)
- MySQL 5.6 or newer
- Apache/Nginx web server
- Modern web browser

## Installation
1. Clone the repository:
```bash
git clone https://github.com/yourusername/hospital-mis.git
```

2. Configure your database in `application/config/database.php`:
```php
$db['default'] = array(
    'hostname' => 'your_hostname',
    'username' => 'your_username',
    'password' => 'your_password',
    'database' => 'hmis_db'
);
```

3. Import the database schema:
```bash
mysql -u username -p database_name < database/hmis_db.sql
```

4. Configure base URL in `application/config/config.php`:
```php
$config['base_url'] = 'http://your-domain.com/';
```

## Directory Structure
```
hospital-mis/
├── application/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   └── config/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
└── system/
```

## Usage
- Default Admin Login:
  - Username: admin
  - Password: admin123
  
- Default Doctor Login:
  - Username: doctor
  - Password: doctor123

## Security
- Change default passwords immediately after installation
- Regular security updates recommended
- Enable HTTPS for secure data transmission
- Implement proper access controls

## Contributing
1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## Support
For technical support, please email: support@hmis.com

## License
This project is licensed under the MIT License - see the LICENSE.md file for details

## Acknowledgments
- CodeIgniter Framework
- Bootstrap UI Framework
- jQuery and associated plugins
- Contributors and testers

## Version
Current Version: 1.0.0
