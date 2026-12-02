<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>購物車｜模型公仔小舖</title>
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

    .home-link,
    .cart-link {
      color: #843a2b;
      font-weight: 700;
      text-decoration: none;
    }

    .cart-link {
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
      padding: 0.65rem 0.85rem;
      border: 1px solid #e8e5e0;
      border-radius: 7px;
      background: #fff;
    }

    .cart-link:hover {
      background: #f7f7f5;
    }

    .cart-link:focus-visible {
      outline: 3px solid #252525;
      outline-offset: 3px;
    }

    .brand {
      margin: 0;
      color: #a64b37;
      font-size: 1.25rem;
    }

    main {
      width: min(1000px, calc(100% - 3rem));
      margin: 0 auto;
      padding: 3rem 0;
    }

    h2 {
      margin: 0 0 1.5rem;
      font-size: clamp(1.75rem, 4vw, 2.5rem);
    }

    #cart-status {
      min-height: 1.5em;
      color: #68645f;
    }

    .cart-items {
      display: grid;
      gap: 1rem;
    }

    .cart-item {
      display: grid;
      grid-template-columns: 120px minmax(0, 1fr) auto;
      gap: 1.25rem;
      align-items: center;
      padding: 1rem;
      border: 1px solid #e8e5e0;
      border-radius: 12px;
      background: #fff;
    }

    .cart-item img {
      display: block;
      width: 120px;
      height: 100px;
      border-radius: 8px;
      background: #f1e8df;
      object-fit: cover;
    }

    .cart-item h3 {
      margin: 0 0 0.4rem;
    }

    .category,
    .quantity {
      margin: 0.35rem 0;
      color: #77716a;
    }

    .unit-price,
    .subtotal {
      margin: 0.35rem 0;
      color: #a64b37;
      font-weight: 700;
    }

    .subtotal {
      white-space: nowrap;
    }

    .cart-summary {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      margin-top: 2rem;
      padding: 1.25rem 1.5rem;
      border: 1px solid #e8e5e0;
      border-radius: 12px;
      background: #fff;
    }

    .total {
      margin: 0;
      font-size: 1.25rem;
      font-weight: 700;
    }

    .checkout {
      padding: 0.8rem 1.25rem;
      border: 0;
      border-radius: 7px;
      background: #a64b37;
      color: #fff;
      font: inherit;
      font-weight: 700;
    }

    @media (max-width: 600px) {
      header {
        padding: 1rem;
      }

      main {
        width: min(100% - 2rem, 500px);
        padding: 2rem 0;
      }

      .cart-item {
        grid-template-columns: 88px minmax(0, 1fr);
        gap: 0.85rem;
      }

      .cart-item img {
        width: 88px;
        height: 88px;
      }

      .subtotal {
        grid-column: 2;
      }

      .cart-summary {
        padding: 1rem;
      }
    }
  </style>
</head>
<body>
  <header>
    <a class="home-link" href="shop.php">← 回到商店</a>
    <h1 class="brand">模型公仔小舖</h1>
    <a class="cart-link" href="cart.php">購物車：<span data-cart-count>0</span> 件</a>
  </header>
  <main>
    <h2>購物車</h2>
    <p id="cart-status" role="status" aria-live="polite"></p>
    <section class="cart-items" id="cart-items" aria-label="購物車商品"></section>
    <footer class="cart-summary">
      <p class="total" id="cart-total">總金額：NT$ 0</p>
      <button class="checkout" type="button">去付款</button>
    </footer>
  </main>
  <script src="cart.js"></script>
  <script>
    const cartStatus = document.querySelector("#cart-status");
    const cartItemsContainer = document.querySelector("#cart-items");
    const cartTotal = document.querySelector("#cart-total");
    const numberFormat = new Intl.NumberFormat("zh-TW");

    function formatPrice(price) {
      return `NT$ ${numberFormat.format(price)}`;
    }

    function createCartItem(product, quantity) {
      const item = document.createElement("article");
      item.className = "cart-item";

      const image = document.createElement("img");
      image.src = `images/item${product.product_id}.jpg`;
      image.alt = product.name;
      image.loading = "lazy";

      const details = document.createElement("div");
      const name = document.createElement("h3");
      name.textContent = product.name;

      const category = document.createElement("p");
      category.className = "category";
      category.textContent = product.category;

      const unitPrice = document.createElement("p");
      unitPrice.className = "unit-price";
      unitPrice.textContent = formatPrice(Number(product.price));

      const quantityText = document.createElement("p");
      quantityText.className = "quantity";
      quantityText.textContent = `數量：${quantity}`;

      const subtotal = document.createElement("p");
      subtotal.className = "subtotal";
      subtotal.textContent = `小計：${formatPrice(Number(product.price) * quantity)}`;

      details.append(name, category, unitPrice, quantityText);
      item.append(image, details, subtotal);
      return item;
    }

    async function loadCart() {
      let cartItems;
      try {
        cartItems = window.shoppingCart.readItems();
      } catch (error) {
        cartStatus.textContent = `購物車讀取失敗：${error.message}`;
        return;
      }

      const productIds = Object.keys(cartItems);
      if (productIds.length === 0) {
        cartStatus.textContent = "購物車目前沒有商品。";
        return;
      }

      cartStatus.textContent = "正在載入購物車商品…";

      try {
        const apiUrl = new URL("api/products.php", window.location.href);
        const response = await fetch(apiUrl, {
          headers: { Accept: "application/json" }
        });
        const contentType = response.headers.get("content-type") || "";

        if (!contentType.includes("application/json")) {
          throw new Error(
            `API 沒有回傳 JSON（HTTP ${response.status}）。請確認 api 資料夾與 cart.php 放在同一個專案資料夾中。`
          );
        }

        const result = await response.json();

        if (!response.ok) {
          throw new Error(result.error || "無法載入商品");
        }

        const productsById = new Map(
          result.products.map((product) => [String(product.product_id), product])
        );
        const cartRows = [];
        let total = 0;
        let missingItems = 0;

        for (const [productId, quantity] of Object.entries(cartItems)) {
          const product = productsById.get(productId);
          if (!product) {
            missingItems += 1;
            continue;
          }

          total += Number(product.price) * quantity;
          cartRows.push(createCartItem(product, quantity));
        }

        cartItemsContainer.replaceChildren(...cartRows);
        cartTotal.textContent = `總金額：${formatPrice(total)}`;
        cartStatus.textContent = missingItems > 0
          ? `${missingItems} 項商品已無法找到，未列入總金額。`
          : cartRows.length === 0
            ? "購物車目前沒有可顯示的商品。"
            : "";
      } catch (error) {
        cartStatus.textContent = `購物車載入失敗：${error.message}`;
      }
    }

    loadCart();
  </script>
</body>
</html>
