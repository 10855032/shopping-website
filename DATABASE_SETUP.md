# MariaDB setup

This project reads products from the `products` table in the `shopping_db`
database. The supplied SQL dump creates the tables but does not insert products
or include the category and description fields.

## 1. Import the SQL dump

In phpMyAdmin, create/select the `shopping_db` database, then use **Import** to
load `shopping_db.sql`. Alternatively, from a terminal:

```sh
mariadb -u YOUR_DB_USER -p shopping_db < /path/to/shopping_db.sql
```

After importing the dump, run [`database/setup-placeholder-products.sql`](./database/setup-placeholder-products.sql)
to add the `category` and `description` fields and three starter products
(`item1` through `item3`, with prices set to `0`). The script avoids adding the
columns or starter products again if you rerun it.

Enter each product's description in the `description` field in phpMyAdmin. For
example, update the `product_id` below to the ID of the product you want to edit:

```sql
UPDATE products
SET description = 'Write the product details here.'
WHERE product_id = 1;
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
   import `shopping_db.sql` into `shopping_db`, then run
   [`database/setup-placeholder-products.sql`](./database/setup-placeholder-products.sql).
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
