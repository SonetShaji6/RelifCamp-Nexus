# Disaster Relief Management System (DSTR-M)

## 📌 Project Overview

The **Disaster Relief Management System (DSTR-M)** is a web-based application designed to manage disaster relief operations efficiently. It integrates victims, officers, donations, requests, medicines, FAQs, and reports into one platform. The system ensures smooth coordination between **administrators, camp officers, co-camp officers, and donors** while maintaining transparency and accountability.

## ✨ Features

* **Admin Dashboard**

  * Manage officers and co-officers
  * View and track donations
  * Monitor camp and victim activities
  * Manage FAQs and system content

* **Camp Officer Dashboard**

  * Add, update, and allocate victims
  * Manage medicines and resources
  * Assign co-officers for assistance
  * Handle and approve requests

* **Co-Camp Officer Dashboard**

  * Assist camp officer in managing victims and requests
  * Support resource and donation distribution

* **Victim Management**

  * Register new victims
  * Update victim records
  * Allocate victims to camps

* **Donation Management**

  * Add donations (cash, food, medicine, resources)
  * Track donations and allocation
  * Generate donation reports

* **Request Handling**

  * Add requests for medicine, food, or services
  * Update and track status of requests

* **Medicine Management**

  * Add/update medicines
  * Allocate medicines to victims

* **FAQ Management**

  * Add questions and answers
  * Provide information for common queries

* **Authentication**

  * Secure login for Admin, Camp Officers, and Co-Officers

* **Reporting**

  * Generate victim, donation, and medicine allocation reports

## 🛠️ Tech Stack

* **Frontend**: HTML, CSS, JavaScript
* **Backend**: PHP
* **Database**: MySQL (SQL schema provided)
* **Other Tools**: Node.js (`package.json` included)

## ⚙️ Installation & Setup

### Prerequisites

* [XAMPP/WAMP/MAMP](https://www.apachefriends.org/) (PHP, MySQL)
* [Node.js](https://nodejs.org/) (for dependencies)

### Steps

1. Clone the repository:

   ```bash
   git clone https://github.com/your-username/dstr-m.git
   cd dstr-m
   ```

2. Move the project folder to your server directory:

   * For **XAMPP**: `htdocs`
   * For **WAMP**: `www`

3. Import the database:

   * Open **phpMyAdmin**
   * Create a database (e.g., `dstr`)
   * Import the file: `dstr (1).sql`

4. Configure database connection in `db_config.php`:

   ```php
   $servername = "localhost";
   $username = "root";
   $password = "";
   $dbname = "dstr";
   ```

5. Start Apache and MySQL in XAMPP/WAMP.

6. Open in browser:

   ```
   http://localhost/dstr-m/
   ```

## 📂 Folder Structure

```
DSTR-M/
│── index.php                 # Entry point
│── login_page.html           # Login page
│── successPage.php           # Action success page
│── admin_dashboard.php       # Admin panel
│── c_officer_dashboard.php   # Camp officer panel
│── co-c_officer_dashboard.php # Co-camp officer panel
│── add_victim.php            # Victim registration
│── victim_allocated.php      # Allocated victim list
│── patient_allocated.php     # Patient allocation
│── add_donation.php          # Add donations
│── donation.html             # Donation form
│── add_request.php           # Victim/camp requests
│── add_ans.php               # Add FAQ answers
│── add_faq.php               # FAQ management
│── add_officer.php           # Officer management
│── add_coworker.php          # Assign co-officers
│── update_item.php           # Update resource items
│── update_medicine.php       # Update medicine allocations
│── dstr (1).sql              # Database schema
│── package.json              # Dependencies
```

## 🚀 Usage

* **Admin**: Manage officers, FAQs, donations, reports.
* **Camp Officer**: Manage victims, resources, donations, requests.
* **Co-Camp Officer**: Assist officer with victims and requests.
* **Victims**: Receive allocations and support.
* **Donors**: Contribute via donation form.

## 🔑 Default Roles & Access

* **Admin**: Full access to all modules.
* **Camp Officer**: Manage victims, medicines, donations.
* **Co-Camp Officer**: Support officer in operations.

*(Update `users` table in DB with your initial admin credentials.)*

## 📊 Database Schema

Key tables included in `dstr (1).sql`:

* **users** – Stores login credentials and roles
* **victims** – Victim records
* **donations** – Donation details
* **requests** – Requests for resources
* **officers** – Officer and co-officer details
* **faq** – FAQs and answers
* **medicines** – Medicine stock and allocation

## 🤝 Contribution

1. Fork the repo
2. Create a feature branch (`git checkout -b feature-name`)
3. Commit changes (`git commit -m 'Added feature XYZ'`)
4. Push branch (`git push origin feature-name`)
5. Open Pull Request

## 📜 License

Licensed under the **MIT License**.

---

💡 *DSTR-M provides a centralized solution for managing disaster relief operations effectively, improving coordination, transparency, and response time.*
