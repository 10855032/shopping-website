<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

function escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$productId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);
$product = null;
$pageMessage = null;

if ($productId === false || $productId === null) {
    http_response_code(404);
    $pageMessage = '找不到這項商品。';
} else {
    try {
        $statement = database_connection()->prepare(
            'SELECT product_id, name, category, price, description FROM product WHERE product_id = :id'
        );
        $statement->execute(['id' => $productId]);
        $result = $statement->fetch();

        if ($result === false) {
            http_response_code(404);
            $pageMessage = '找不到這項商品。';
        } else {
            $product = $result;
        }
    } catch (PDOException | RuntimeException $error) {
        error_log($error->getMessage());
        http_response_code(500);
        $pageMessage = '商品載入失敗，請檢查伺服器的資料庫設定。';
    }
}

$description = trim((string) ($product['description'] ?? ''));
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $product ? escape_html((string) $product['name']) . '｜模型公仔小舖' : '商品｜模型公仔小舖' ?></title>
  <style>
    :root {
      color-scheme: light;
      font-family: Arial, "Noto Sans TC", sans-serif;
      color: #252525;
      background: #f7f7f5;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
    }

    header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      padding: 1rem max(1.5rem, calc((100% - 1000px) / 2));
      background: #fff;
      border-bottom: 1px solid #e8e5e0;
    }

    .home-link {
      color: #843a2b;
      font-weight: 700;
    }

    .brand {
      margin: 0;
      color: #a64b37;
      font-size: 1.25rem;
    }

    .cart-link {
      display: inline-flex;
      align-items: center;
      padding: 0.65rem 0.85rem;
      border: 1px solid #e8e5e0;
      border-radius: 7px;
      background: #fff;
      color: #843a2b;
      font-weight: 700;
      text-decoration: none;
    }

    .cart-link:hover {
      background: #f7f7f5;
    }

    .cart-link:focus-visible {
      outline: 3px solid #252525;
      outline-offset: 3px;
    }

    main {
      width: min(1000px, calc(100% - 3rem));
      margin: 0 auto;
      padding: 3rem 0;
    }

    .product-detail {
      display: grid;
      grid-template-columns: minmax(0, 1fr) minmax(0, 0.9fr);
      gap: 2rem;
      align-items: start;
    }

    .product-image {
      display: block;
      width: 100%;
      min-height: 360px;
      border-radius: 12px;
      background: #f1e8df;
      object-fit: cover;
    }

    .product-info h2 {
      margin: 0 0 0.75rem;
      font-size: clamp(1.75rem, 4vw, 2.5rem);
    }

    .category {
      margin: 0 0 1rem;
      color: #77716a;
    }

    .price {
      margin: 0 0 1.5rem;
      color: #a64b37;
      font-size: 1.4rem;
      font-weight: 700;
    }

    .description {
      min-height: 5rem;
      margin: 0 0 1.5rem;
      line-height: 1.7;
      white-space: pre-line;
    }

    .quantity-control {
      display: inline-flex;
      align-items: center;
      gap: 0.75rem;
      margin-bottom: 1rem;
    }

    .quantity-button {
      width: 2.75rem;
      height: 2.75rem;
      border: 1px solid #e8e5e0;
      border-radius: 7px;
      background: #fff;
      color: #843a2b;
      font: inherit;
      font-size: 1.25rem;
      cursor: pointer;
    }

    .quantity-input {
      width: 5rem;
      height: 2.75rem;
      border: 1px solid #e8e5e0;
      border-radius: 7px;
      font: inherit;
      text-align: center;
    }

    .add-to-cart {
      width: 100%;
      padding: 0.9rem 1rem;
      border: 0;
      border-radius: 7px;
      background: #a64b37;
      color: #fff;
      font: inherit;
      font-weight: 700;
      cursor: pointer;
    }

    .add-to-cart:hover {
      background: #843a2b;
    }

    .add-to-cart:disabled {
      cursor: wait;
      opacity: 0.7;
    }

    .add-to-cart:focus-visible {
      outline: 3px solid #252525;
      outline-offset: 3px;
    }

    #cart-status {
      min-height: 1.5em;
      color: #426348;
    }

    @media (max-width: 700px) {
      header {
        padding: 1rem;
      }

      main {
        width: min(100% - 2rem, 500px);
        padding: 2rem 0;
      }

      .product-detail {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }

      .product-image {
        min-height: 280px;
        max-height: 420px;
      }
    }
  </style>
</head>
<body>
  <header>
    <a class="home-link" href="index.php">← 回首頁</a>
    <h1 class="brand">模型公仔小舖</h1>
    <a class="cart-link" href="cart.php">購物車</a>
  </header>
  <main>
    <?php if ($product === null): ?>
      <p role="status"><?= escape_html($pageMessage ?? '找不到這項商品。') ?></p>
    <?php else: ?>
      <article class="product-detail">
        <img
          class="product-image"
          src="images/item<?= escape_html((string) $product['product_id']) ?>.jpg"
          alt="<?= escape_html((string) $product['name']) ?>"
        >
        <section class="product-info" aria-labelledby="product-name">
          <h2 id="product-name"><?= escape_html((string) $product['name']) ?></h2>
          <p class="category"><?= escape_html((string) $product['category']) ?></p>
          <p class="price">NT$ <?= number_format((float) $product['price']) ?></p>
          <p class="description"><?= $description !== '' ? escape_html($description) : '此商品的詳細介紹尚未新增。' ?></p>
          <div class="quantity-control" aria-label="選擇購買數量">
            <button class="quantity-button" id="quantity-decrease" type="button" aria-label="減少數量">−</button>
            <input
              class="quantity-input"
              id="quantity"
              type="number"
              min="1"
              max="4294967295"
              step="1"
              value="1"
              inputmode="numeric"
              aria-label="商品數量"
            >
            <button class="quantity-button" id="quantity-increase" type="button" aria-label="增加數量">+</button>
          </div>
          <button
            class="add-to-cart"
            id="add-to-cart"
            data-product-id="<?= escape_html((string) $product['product_id']) ?>"
            type="button"
          >加入購物車</button>
          <p id="cart-status" role="status" aria-live="polite"></p>
        </section>
      </article>
    <?php endif; ?>
  </main>
  <script src="cart.js"></script>
  <script>
    const cartStatus = document.querySelector("#cart-status");
    const quantityInput = document.querySelector("#quantity");
    const decreaseButton = document.querySelector("#quantity-decrease");
    const increaseButton = document.querySelector("#quantity-increase");

    decreaseButton?.addEventListener("click", () => {
      const quantity = Number(quantityInput.value);
      quantityInput.value = String(Number.isInteger(quantity) ? Math.max(1, quantity - 1) : 1);
    });

    increaseButton?.addEventListener("click", () => {
      const quantity = Number(quantityInput.value);
      const nextQuantity = Number.isInteger(quantity) && quantity >= 1 ? quantity + 1 : 1;
      if (nextQuantity <= Number(quantityInput.max)) {
        quantityInput.value = String(nextQuantity);
      }
    });

    document.querySelector("#add-to-cart")?.addEventListener("click", async (event) => {
      const button = event.currentTarget;
      const quantity = Number(quantityInput.value);

      if (!Number.isSafeInteger(quantity) || quantity < 1 || quantity > Number(quantityInput.max)) {
        cartStatus.textContent = "請輸入有效的購買數量。";
        return;
      }

      button.disabled = true;
      cartStatus.textContent = "正在加入購物車…";

      try {
        const cartItem = await window.shoppingCart.add(button.dataset.productId, quantity);
        cartStatus.textContent = `已加入 ${quantity} 件，目前此商品共 ${cartItem.quantity} 件。`;
      } catch (error) {
        cartStatus.textContent = `加入購物車失敗：${error.message}`;
      } finally {
        button.disabled = false;
      }
    });
  </script>
</body>
</html>