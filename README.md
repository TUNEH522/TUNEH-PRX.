# TUNEH PRX – Proxy Order Request Website

## About the project
TUNEH PRX is a student web development project. It is a simple proxy order request prototype. A visitor can choose a proxy type, location, quantity, duration, and explain the intended use. The request is saved in a MariaDB/MySQL database.

**Important:** This is a learning prototype. It does not process payments, provide live proxy connections, or deliver subscriptions. The prices are sample prices only.

## Tools used
- HTML
- CSS
- JavaScript
- PHP
- MariaDB / MySQL
- XAMPP and phpMyAdmin

## Project files
- `index.php` – website page and order form processing
- `config.php` – database connection
- `database.sql` – creates the database and orders table
- `style.css` – page design
- `script.js` – small browser-side form check

## How to run it with XAMPP
1. Install and open XAMPP.
2. Start **Apache** and **MySQL** (MariaDB may be shown).
3. Copy the `TUNEH_PRX` folder into `C:\\xampp\\htdocs`.
4. Open `http://localhost/phpmyadmin`.
5. Choose **Import**.
6. Select the `database.sql` file from this folder and click **Go**.
7. Open `config.php`. The default local settings use host `127.0.0.1`, database `tuneh_prx_db`, username `root`, and a blank password. Change these if your local setup is different.
8. Open `http://localhost/TUNEH_PRX/` in Chrome.

## How to test an order
1. Open the website.
2. Fill in all fields with test information.
3. Click **Send order request**.
4. Open phpMyAdmin.
5. Select `tuneh_prx_db`, then `proxy_orders`, then **Browse**.
6. Check that the new row appears with status `Pending`.

## Sample proxy plan prices
- Residential: $8.00
- Datacenter: $4.00
- Mobile: $15.00

These prices are examples for the project demonstration.

## Current limitations
- No user login or customer dashboard.
- No online payment integration.
- No proxy supplier connection or automatic delivery.
- No administrator dashboard yet.

## Future improvements
- Add an administrator page to view order requests.
- Add user registration and login.
- Add payment integration in a later version.
- Connect to a legitimate proxy supplier API if the project is developed further.

## GitHub
Repository: https://github.com/TUNEH522/ProxyHub
