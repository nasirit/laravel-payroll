# BanglaHR & Payroll

A complete **HR and Payroll Management System** built with **Laravel 12**, tailored for **Bangladeshi companies** in compliance with the **Bangladesh Labour Act** and **NBR Income Tax Act 2023**.

## Key Features

### 1. Organization & Employee Management
- **Departments, Designations, Branches & Shifts**: Multi-branch support (e.g., Dhaka HQ, Chattogram) and configurable shifts with grace minutes and Bangladesh weekend schedules (`Friday` / `Friday–Saturday`).
- **Employee Directory**: Employee codes (`EMP-0001`), NID, e-TIN, NBR tax category (`general`, `female_senior`, `disabled`, `freedom_fighter`), employment types (`permanent`, `probation`, `contractual`), and reporting managers.
- **Bangladeshi Payout Modes**: Bank transfer (BEFTN/NPSB with routing number) and Mobile Financial Services (**bKash**, **Nagad**, **Rocket**).

### 2. Attendance, Holidays & Leave Management
- **Daily Attendance**: Bulk attendance marking, self-service Check-In / Check-Out, automatic late-minute calculation against shift grace periods, and overtime tracking.
- **Bangladesh Public & Festival Holidays**: Pre-seeded with national and festival holidays (21 Feb, 26 Mar, Pohela Boishakh, May Day, Victory Day, etc.).
- **Leave Workflow**: Pre-configured with BD Labour Act leave types (`CL` 10 days, `SL` 14 days, `EL` 18 days, `ML` 112 days, `LWP`) and HR/Admin approval that automatically updates attendance records.

### 3. Bangladesh Payroll & NBR Tax Engine
- **Salary Breakdown**: Gross-to-component breakdown (Basic, House Rent, Medical, Conveyance, Other Allowances).
- **NBR Income Tax (TDS)**: Implements the Income Tax Act 2023 rule (exempts the lower of `1/3rd` of annual gross or `৳4,50,000`) and applies progressive slabs (`0%`, `5%`, `10%`, `15%`, `20%`, `25%`) based on the employee's tax category.
- **Overtime & Festival Bonus**:
  - **Overtime**: `2×` basic hourly rate (`Basic / 208 * 2 * Overtime Hours`).
  - **Festival Bonus**: Configurable percentage of Basic Salary for permanent employees (e.g., Eid-ul-Fitr / Eid-ul-Adha / Boishakh bonus).
- **Provident Fund & Loans**: Employee & Employer PF contributions, plus Loans / Salary Advances with automatic monthly EMI deduction and completion tracking when payroll is marked paid.
- **Payslips & Bank/MFS Advice**: Printable BDT (`৳`) payslips and downloadable CSV **Bank / MFS Advice** sheets.

### 4. Role-Based Access Control
- `admin` — Full system access
- `hr` — Employees, organization, attendance, leaves, and payroll
- `accounts` — Loans/advances and payroll processing
- `employee` — Self-service check-in/out, leave applications, and personal payslips

---

## Tech Stack
- **Backend**: PHP 8.2+, Laravel 12
- **Database**: SQLite (zero-config default) or MySQL / PostgreSQL
- **Frontend**: Blade + Tailwind CSS
- **Testing**: PHPUnit (`9` tests, `33` assertions)

---

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/<your-username>/laravel-payroll.git
   cd laravel-payroll
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Optional)* To use **MySQL** instead of SQLite, update `DB_CONNECTION=mysql` and your database credentials in `.env`.
   For SQLite, create the database file if it does not exist:
   ```bash
   touch database/database.sqlite
   ```

4. **Run migrations & seed demo data**
   ```bash
   php artisan migrate --seed
   ```

5. **Start the development server**
   ```bash
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000`.

---

## Demo Accounts
All seeded accounts use the password: `password123`

| Role | Email |
| :--- | :--- |
| **Admin** | `admin@banglahr.com` |
| **HR Manager** | `hr@banglahr.com` |
| **Employee** | `rahim@banglahr.com` |

---

## Running Tests

```bash
php artisan test
```

## License
This project is open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT).
