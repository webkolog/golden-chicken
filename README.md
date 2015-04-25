# Golden Chicken (PHP Framework)

**Version:** 1.0.0

**Created Date:** 2015-04-25

**Last Updated:** 2015-04-25

**Created By:** Ali Mantar (Ali Candan) ([@webkolog](https://github.com/webkolog))

**Website:** [http://webkolog.net](http://webkolog.net)

**Copyright:** (c) 2015 Ali Mantar (Ali Candan)

**License:** MIT License ([http://mit-license.org](http://mit-license.org))

---

**Golden Chicken** is a lightweight, modular PHP MVC framework designed for modern web applications. Featuring robust PDO database management, secure helper utilities, file and image upload tools, and seamless PHPMailer integration, it simplifies and accelerates backend development while maintaining peak performance.

## Features

* 🏗️ **Clean MVC Architecture:** Strict separation of concerns, organizing code neatly into application and system tiers.
* 🚀 **Dynamic Routing Engine:** Intuitive URL parsing (`Controller/Method/Parameter1/Parameter2`) via `Bootstrap`.
* 🗄️ **Smart PDO Database Wrapper:** Advanced built-in query handling, multi-filter support, and automated parameter binding for `SELECT`, `INSERT`, `UPDATE`, `DELETE`, and `rowCount`.
* 📁 **Modular File & Image Uploaders:** Dedicated classes with extension/type validation, size restrictions, and automatic dimension checks.
* 📧 **Integrated Mailer:** Built-in mail handling wrapper powered by PHPMailer with automated signature management.
* 🔢 **Custom Pagination:** Dynamic link generation with customizable ranges, first/last, and previous/next navigation.
* 🔒 **Security & Helpers:** Random string/token generation with multiple character sets and legacy security hashing utilities.

## Directory Structure

```text
app/
├── classes/
│   ├── ImageUploader.php
│   ├── MailSender.php
│   ├── Pagination.php
│   ├── RandomName.php
│   ├── Security.php
│   └── Uploader.php
├── config/
│   ├── config.php
│   └── database.php
├── controllers/
│   ├── example.php
│   └── index.php
├── models/
│   └── index_model.php
└── views/
    ├── 404_view.php
    └── homepage_view.php
system/
└── libs/
    ├── Bootstrap.php
    ├── Controller.php
    ├── Database.php
    ├── Load.php
    └── Model.php
index.php

```

## Installation & Setup

1. Clone or download the repository into your local or remote web server root (e.g., Apache/Nginx with PHP support).
2. Configure your database settings inside `app/config/database.php`:

```php
<?php
define("DBTYPE", "mysql");
define("DBHOST", "localhost");
define("DBNAME", "your_database_name");
define("DBUSER", "your_database_user");
define("DBPASSWORD", "your_database_password");

```

3. Update your site configurations inside `app/config/config.php` (such as `SITE_URL` and mail server parameters).
4. Ensure your web server routes all requests through `index.php` (e.g., via Apache `.htaccess` rewrite rules matching the `?url=` GET parameter expected by `Bootstrap.php`).

---

## Usage Overview

### Routing

Requests are automatically parsed based on the URL structure:

```text
http://localhost/ControllerName/MethodName/Parameter1/Parameter2

```

If no controller is specified, it defaults to the `index` controller's `homepage` method. If a method is omitted, it invokes the `main` method by default.

### Loading Resources in Controllers

Controllers extend the base `Controller` class, providing a `Load` instance to effortlessly incorporate views, models, and classes:

```php
class example extends Controller {

    public function __construct() {
        parent::__construct();
    }

    public function main() {
        $this->load->cls("RandomName");
        $this->load->view('example');
        
        $index_model = $this->load->model('index');
        $db = $index_model->getDB();
    }
}

```

### Database Operations

The extended PDO `Database` class supports fluent and safe execution patterns:

```php
// Select records
$users = $db->select("SELECT * FROM users WHERE status = :status", array(":status" => 1));

// Insert records
$db->insert("users", array("username" => "johndoe", "email" => "john@example.com"));

// Update records with filters
$db->update("users", array("status" => 2), array("id", "=", 5));

// Count rows
$total = $db->rowCount("users", array("status", "=", 1));

```

---

## Improvements to be Made

* Theme engine
* Form validator
* Pagination enhancements
* Uploader extensions
* Cookies and session operations
* Redirects handler
* Base URL, Path tracking and similar configuration constants
* XSS security layer

---

## Contributing

Contributions are welcome! If you find bugs, security improvements, or want to suggest enhancements to this legacy/custom framework structure, feel free to open an issue or submit a pull request.

## Support

For questions, troubleshooting, or general inquiries regarding Golden Chicken, please visit the GitHub issues page or contact the author via [http://webkolog.net](http://webkolog.net).

## License

This project is open-source software licensed under the [MIT license](http://mit-license.org/).
