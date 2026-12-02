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
      cursor: pointer;
    }

    .checkout:disabled {
      cursor: wait;
      opacity: 0.7;
      cursor: pointer;
    }

    .checkout:disabled {
      cursor: wait;
      opacity: 0.7;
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
      <button class="checkout" id="checkout-button" type="button">去付款</button>
      <button class="checkout" id="checkout-button" type="button">去付款</button>
    </footer>
  </main>
  <script src="cart.js"></script>
  <script>
    const cartStatus = document.querySelector("#cart-status");
    const cartItemsContainer = document.querySelector("#cart-items");
    const cartTotal = document.querySelector("#cart-total");
    const checkoutButton = document.querySelector("#checkout-button");
    const checkoutButton = document.querySelector("#checkout-button");
    const numberFormat = new Intl.NumberFormat("zh-TW");

    function formatPrice(price) {
      return `NT$ ${numberFormat.format(price)}`;
    }

    function createCartItem(product) {
      const item = document.createElement("article");
      item.className = "cart-item";

      const image = document.createElement("img");
      image.src = `images/item${product.product_id}.jpg`;
      image.alt = "";
      image.alt = "";
      image.loading = "lazy";

      const details = document.createElement("div");
      const name = document.createElement("h3");
      name.textContent = `${product.name} × ${product.quantity}`;

      const category = document.createElement("p");
      category.className = "category";
      category.textContent = product.category;

      const unitPrice = document.createElement("p");
      unitPrice.className = "unit-price";
      unitPrice.textContent = `單價：${formatPrice(Number(product.price))}`;

      const subtotal = document.createElement("p");
      subtotal.className = "subtotal";
      subtotal.textContent = formatPrice(Number(product.subtotal));

      details.append(name, category, unitPrice);
      item.append(image, details, subtotal);
      return item;
    }

    async function loadCart() {
      cartStatus.textContent = "正在載入購物車商品…";

      try {
        const cart = await window.shoppingCart.get();
        if (cart.items.length === 0) {
          cartItemsContainer.replaceChildren();
          cartTotal.textContent = `總金額：${formatPrice(0)}`;
          cartStatus.textContent = "購物車目前沒有商品。";
          return;
        }

        cartItemsContainer.replaceChildren(...cart.items.map(createCartItem));
        cartTotal.textContent = `總金額：${formatPrice(Number(cart.total))}`;
        cartStatus.textContent = "";
      } catch (error) {
        cartStatus.textContent = `購物車載入失敗：${error.message}`;
      }
    }

    checkoutButton.addEventListener("click", async () => {
      checkoutButton.disabled = true;

      try {
        const cart = await window.shoppingCart.get();
        if (cart.items.length === 0) {
          cartStatus.textContent = "購物車目前沒有商品，無法付款。";
          return;
        }

        await window.shoppingCart.clear();
        window.location.assign("shop.php?checkout=success");
      } catch (error) {
        cartStatus.textContent = `無法完成結帳：${error.message}`;
      } finally {
        checkoutButton.disabled = false;
      }
    });

    loadCart();
  </script>
</body>
</html>
