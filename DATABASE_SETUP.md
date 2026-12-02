# MariaDB setup

The shop reads products from the `product` table in the `shopping_db`
database. Run [`database/fixed-products.sql`](./database/fixed-products.sql)
to create the database and table and seed or update all 20 products, including
their names, categories, prices, and descriptions. Rerunning the script updates
the seeded product IDs with the values in the SQL file.

In phpMyAdmin, import `database/fixed-products.sql`. Alternatively, from the
project directory, run:

```sh
mariadb -u YOUR_DB_USER -p < database/fixed-products.sql
```

Product cards open `product.php` for that product. Put its image in the
project's `images/` folder and name it `item<product_id>.jpg` (for example,
`images/item1.jpg` for product ID 1). The listing and detail page use the same
image.

## 2. Configure database access

Set these environment variables in the terminal where you will run PHP. Do not
put database credentials in the HTML, JavaScript, or a publicly served file.

```sh
export DB_HOST=127.0.0.1
export DB_PORT=3306
export DB_NAME=shopping_db
export DB_USER=YOUR_DB_USER
export DB_PASSWORD=YOUR_DB_PASSWORD
```

The PHP installation needs the PDO MySQL driver (`pdo_mysql`).

## Run with XAMPP on Windows

1. Copy the entire project folder into `C:\xampp\htdocs\http-website-making`.
   Keep the `api`, `config`, and `database` subfolders and the PHP/JS files in
   their existing locations.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel. In phpMyAdmin,
   import [`database/fixed-products.sql`](./database/fixed-products.sql).
3. Configure `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` as
   Windows environment variables, then restart XAMPP so Apache receives them.
   For a default local XAMPP database, the user is often `root` with an empty
   password; use the credentials configured on your machine.
4. Open <http://localhost/http-website-making/>.

Import SQL files into MariaDB using phpMyAdmin; do not put a database backup
containing real data in the public `htdocs` folder.

## 3. Run the website

From the project directory, start PHP's local development server:

```sh
php -S 127.0.0.1:8000
```

Open <http://127.0.0.1:8000> for the landing page. Its button opens
`shop.php`, which requests products from `api/products.php`. Each product
opens its own detail page with an add-to-cart button. Cart items are stored in
the browser's local storage and are not saved to the server; server-side carts
require a login/session flow.
