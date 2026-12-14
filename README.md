# AutoHub — Car Purchasing, Smart PKR Search & Manufacturing Web App

> **Live Deployment (Railway):** [`car-purchasing-and-manufacturing-web-app-production.up.railway.app`](https://car-purchasing-and-manufacturing-web-app-production.up.railway.app/) · **ADMS Admin Console:** [`/adms/admin/login.php`](https://car-purchasing-and-manufacturing-web-app-production.up.railway.app/adms/admin/login.php)

A full-stack **PHP 8+ & MySQL** dealership, manufacturing lifecycle, and vehicle maintenance platform built with **Bootstrap 5** and **Motion (`motion.dev`)** for Pakistani automotive retail. Features transparent **PKR (Pakistani Rupee)** pricing, an intelligent exact + related budget matching engine, multi-angle vehicle galleries, printable ADMS sales receipts, and integrated workshop booking.

---

## Live Previews

### Showroom Landing & Motion Hero Showcase (`cars/index.php`)
![Showroom Landing Page](screenshots/landing-page.png)

### Bootstrap 5 Inventory Grid & Multi-Angle Switcher (`Ext` / `Int` / `Side`)
![Live Showroom Inventory](screenshots/inventory-grid.png)

### Smart PKR Budget Search (`Exact Match` + `Related Cars in Budget Range`)
![Smart PKR Price Search](screenshots/smart-price-search.png)

### Multi-Photo Vehicle Quick-View Modal & Dealer Inquiry
![Vehicle Details Modal](screenshots/vehicle-search-details.png)

### AutoCare Maintenance Portal (`cars/car_maintenance_portal.php`)
![Car Maintenance Portal](screenshots/maintenance-portal.png)

### ADMS Admin Console (`cars/adms/`)
| Admin Login | Dashboard (`PKR`) |
| --- | --- |
| ![ADMS Login](screenshots/adms-login.png) | ![ADMS Dashboard](screenshots/adms-dashboard.png) |

| Available Vehicles Inventory | Monthly Sales Report (`PKR`) |
| --- | --- |
| ![ADMS Inventory](screenshots/adms-inventory.png) | ![ADMS Sales Report](screenshots/adms-sales-report.png) |

---

## Key Features

- **Smart PKR Price Search & Related Cars Engine (`cars/index.php`)**:
  - Enter a target PKR budget (supports raw numbers like `7500000` or shorthand like `75 Lac` / `1.45 Crore`) alongside Brand, Body Type, Transmission, and Keyword filters.
  - Queries `adms_db` (`vehicle_list` + `model_list` + `brand_list` + `car_type_list` where `status = 0`) to present **Best Matches** and **Related Cars in Budget Range (±25%)**, sorted by closest price difference with `Exact Match`, `Within Budget`, and `Slightly Above Budget` badges.
- **Bootstrap 5 Responsive Grid & Multi-Angle Car Galleries**:
  - Responsive Bootstrap 5 layout (`container`, `row`, `col-lg-4 col-md-6`, collapsible mobile navbar, and quick-budget presets).
  - Each vehicle card includes an interactive **Exterior / Interior / Side Profile** photo switcher and opens a **Bootstrap 5 Quick-View Modal** with thumbnails, full specifications, 25% down-payment estimate in PKR, and direct Call / WhatsApp inquiry links.
- **Smooth Car Motion & Hero Showcase (`Motion` + Bootstrap 5)**:
  - High-resolution 3D-styled studio performance sedan hero showcase (`cars/assets/images/hero-car.jpg`) with **Motion (`motion.dev`)** horizontal drive-in entrance, hover elevation, scroll-linked car movement along the manufacturing track, staggered card + PKR price-badge entrances, and modal body transitions.
- **Car Maintenance Portal (`cars/car_maintenance_portal.php`)**:
  - Interactive service packages (`Oil Change`, `Battery Check`, `Brake Inspection`, `Engine Tune-up`) with PKR starting estimates, online appointment scheduling, live email/phone status tracker, and workshop admin status management.
- **Auto Dealer Management System (`cars/adms/`)**:
  - AdminLTE operations console for Brands, Car Types, Car Models, serialized Vehicles, Vehicle Sales Transactions with printable PKR receipts, Monthly Sales Reports, Users, and System Settings.

---

## Tech Stack

- **Backend:** PHP 8+ (`mysqli` prepared statements, session auth)
- **Databases:** MySQL / MariaDB (`adms_db` & `car_maintenance`)
- **Frontend:** Bootstrap 5.3, Motion (`motion.dev` via `cdn.jsdelivr.net`), Font Awesome, AdminLTE 3 (ADMS), DataTables, Select2, SweetAlert2
- **Local Server:** XAMPP (Apache + MySQL)

---

## Database Structure

### 1. `adms_db` (`cars/adms/database/new/adms_db.sql`)
- `brand_list`, `car_type_list`, `model_list` (with `model_year` & `image_path`), `vehicle_list` (PKR pricing & `status`: `0 = Available`, `1 = Sold`), `transaction_list`, `users`, `system_info`.

### 2. `car_maintenance` (`cars/car_maintenance.sql`)
- `inquiries` (customer contact, vehicle info, service type, `preferred_date`, `preferred_time`, `status`), `users`.

---

## XAMPP Setup Instructions

1. Place `cars/` inside `C:\xampp\htdocs\cars\` (or create a directory junction to `cars/`).
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Import `cars/adms/database/new/adms_db.sql` and `cars/car_maintenance.sql` via phpMyAdmin or MySQL CLI.
4. Verify `cars/adms/initialize.php`:
   - `base_url`: `http://localhost/cars/adms/`
   - `DB_SERVER`: `localhost`, `DB_USERNAME`: `root`, `DB_PASSWORD`: `""`, `DB_NAME`: `adms_db`
5. Open in your browser:
   - **Showroom:** `http://localhost/cars/index.php`
   - **Maintenance Portal:** `http://localhost/cars/car_maintenance_portal.php`
   - **ADMS Admin:** `http://localhost/cars/adms/admin/login.php` (`admin` / `admin123`)

---

## Owner & Dealer Contact

- **Name:** Kamran Akhtar
- **Phone / WhatsApp:** [+923246206023](tel:+923246206023) · [WhatsApp Chat](https://wa.me/923246206023)
- **Email:** [kamranakhtarsial@gmail.com](mailto:kamranakhtarsial@gmail.com)
- **Location:** Lahore, Pakistan
