ALTER TABLE products
  ADD COLUMN IF NOT EXISTS category varchar(100) NOT NULL DEFAULT 'category1';

ALTER TABLE products
  ADD COLUMN IF NOT EXISTS description text NULL;

INSERT INTO products (name, category, price, description)
SELECT 'item1', 'category1', 0.00, ''
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'item1');

INSERT INTO products (name, category, price, description)
SELECT 'item2', 'category2', 0.00, ''
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'item2');

INSERT INTO products (name, category, price, description)
SELECT 'item3', 'category3', 0.00, ''
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'item3');
