# 🛍️ E-commerce Website UI (HTML & CSS)

## 🌟 Overview
This project is a static, fully responsive user interface (UI) for a modern e-commerce platform, built primarily using **HTML5** and **CSS3**. It showcases a comprehensive design, including multiple pages and dynamic elements that emulate a complete online shopping experience.

While the focus is on the front-end design and structural integrity, a basic PHP file (`connect.php`) and a registration form (`Registration Form.html`) are included to demonstrate the integration points for future **database connection** and **user authentication**.

## ✨ Key Features

* **Home Page (`index.html`)**: Features hero banners, featured products, new arrivals, and promotional banners.
* **Shop Page (`shop.html`)**: Displays a full catalog of products.
* **Single Product Page**: (Implied/to be added) Detailed view of an individual product.
* **Blog Page (`blog.html`)**: Provides engaging content sections for customer engagement.
* **About Page (`about.html`)**: Details the company identity, features, and an integrated promotional video.
* **Contact Page (`contact.html`)**: Contains office location, contact details, and a "Meet Our Team" section.
* **Cart Page (`cart.html`)**: A functional cart UI with dynamic subtotal calculations (JavaScript-driven).
* **User Authentication**: Includes a dedicated **Login Page (`login_form.html`)** and a **Registration Form (`Registration Form.html`)** with client-side JavaScript validation.
* **Consistent Navigation**: A sticky header and comprehensive footer are present across all pages.
* **Responsive Design**: The UI is designed to be mobile-friendly for various screen sizes.

## 🛠️ Tech Stack

| Component | Technology | Description |
| :---: | :---: | :--- |
| **Structure** | HTML5 | Provides the foundational markup and semantic structure. |
| **Styling** | CSS3 | Ensures modern, responsive, and appealing design elements. |
| **Interactivity** | JavaScript | Used for minor front-end interactions (e.g., cart subtotal, mobile navigation toggle, form validation). |
| **Backend Demo** | PHP (MySQLi) | The `connect.php` file demonstrates a prepared statement approach for secure user registration and database connection. |

## 🚀 Getting Started

Follow these steps to get a copy of the project running on your local machine.

### Prerequisites

* A web browser (Chrome, Firefox, Edge, etc.)
* (Optional, for PHP functionality) A local web server environment like **XAMPP** or **MAMP**.

### Installation

1.  **Clone the Repository**
    ```bash
    git clone [https://github.com/YOUR_USERNAME/e-commerce-website-ui.git](https://github.com/YOUR_USERNAME/e-commerce-website-ui.git)
    ```
2.  **Navigate to the Project Directory**
    ```bash
    cd e-commerce-website-ui
    ```
3.  **Run the Application**
    Open the `index.html` file in your preferred web browser to view the website.

    *Note: Since the PHP and form submissions require a server, you can only test the UI and client-side validations by directly opening the HTML files.*

## 🔒 Backend Integration Note

The **`connect.php`** file is configured to connect to a local MySQL database for user registration. To make this functional, you must:

1.  **Set up the Database**: Create a database named `ecommerce_db`.
2.  **Create the Users Table**:
    ```sql
    CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        gender ENUM('male', 'female', 'other') NOT NULL,
        dob DATE NOT NULL,
        registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
    ```
3.  **Configure PHP**: Ensure your local web server is running and the credentials in `connect.php` match your environment.

## 🤝 Contributions

Contributions, issues, and feature requests are welcome! Feel free to check the [issues page](https://github.com/YOUR_USERNAME/e-commerce-website-ui/issues).

1.  Fork the Project.
2.  Create your Feature Branch (`git checkout -b feature/AmazingFeature`).
3.  Commit your Changes (`git commit -m 'Add some AmazingFeature'`).
4.  Push to the Branch (`git push origin feature/AmazingFeature`).
5.  Open a Pull Request.

## 📄 License

This project is not licensed.

## 📧 Contact

**Project Creator**: Ganesh (or the name you prefer to use)
* **GitHub**: [Your GitHub Profile Link]
* **Email**: udheepganeshag@gmail.com (as found in `contact.html`)

---
<p align="center">Created by Ganesh | All Rights Reserved | © 2025</p>