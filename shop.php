<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>商店｜模型公仔小舖</title>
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
      padding: 1rem max(1.5rem, calc((100% - 1200px) / 2));
      background: #fff;
      border-bottom: 1px solid #e8e5e0;
    }

    .brand {
      margin: 0;
      color: #a64b37;
      font-size: 1.25rem;
    }

    .home-link {
      color: #843a2b;
      font-weight: 700;
    }

    .cart-link {
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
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

    #checkout-notice {
      position: fixed;
      z-index: 1;
      top: 1rem;
      left: 50%;
      margin: 0;
      padding: 1rem 1.5rem;
      transform: translateX(-50%);
      border: 1px solid #b8d7bd;
      border-radius: 8px;
      background: #edf7ee;
      color: #245c2e;
      box-shadow: 0 4px 16px rgb(34 25 18 / 12%);
      font-weight: 700;
      text-align: center;
    }

    #checkout-notice[hidden] {
      display: none;
    }

    main {
      width: min(1200px, calc(100% - 3rem));
      margin: 0 auto;
      padding: 3rem 0;
    }

    .intro {
      margin-bottom: 2rem;
      text-align: center;
    }

    .intro h2 {
      margin: 0 0 0.5rem;
      font-size: clamp(1.75rem, 4vw, 2.5rem);
    }

    .intro p {
      margin: 0;
      color: #68645f;
    }

    .products {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 1.25rem;
    }

    .product {
      overflow: hidden;
      border: 1px solid #e8e5e0;
      border-radius: 12px;
      background: #fff;
      box-shadow: 0 3px 12px rgb(34 25 18 / 5%);
    }

    .product-link {
      display: block;
      color: inherit;
      text-decoration: none;
    }

    .product-link:hover h3 {
      text-decoration: underline;
    }

    .product-link:focus-visible {
      outline: 3px solid #252525;
      outline-offset: -3px;
    }

    .product-art {
      display: grid;
      min-height: 150px;
      place-items: center;
      background: #f1e8df;
    }

    .product-art img {
      display: block;
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .product:nth-child(4n + 2) .product-art {
      background: #e7eee8;
    }

    .product:nth-child(4n + 3) .product-art {
      background: #f4edcf;
    }

    .product:nth-child(4n) .product-art {
      background: #e8e8f2;
    }

    .product-info {
      padding: 1rem;
    }

    .product-info h3 {
      margin: 0 0 0.4rem;
      font-size: 1rem;
    }

    .category {
      margin: 0 0 0.75rem;
      color: #77716a;
      font-size: 0.875rem;
    }

    .description {
      display: -webkit-box;
      overflow: hidden;
      margin: 0 0 1rem;
      color: #514a43;
      line-height: 1.5;
      -webkit-box-orient: vertical;
      -webkit-line-clamp: 4;
    }

    .price {
      margin: 0 0 1rem;
      color: #a64b37;
      font-size: 1.1rem;
      font-weight: 700;
    }

    .add-to-cart {
      width: 100%;
      padding: 0.7rem 0.8rem;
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

    .add-to-cart:focus-visible {
      outline: 3px solid #252525;
      outline-offset: 3px;
    }

    @media (max-width: 900px) {
      .products {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 520px) {
      header {
        padding: 1rem;
      }

      main {
        width: min(100% - 2rem, 400px);
        padding: 2rem 0;
      }

      .products {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <p id="checkout-notice" role="status" aria-live="polite" hidden>付款成功，感謝購買！</p>
  <header>
    <a class="home-link" href="index.php">← 回首頁</a>
    <h1 class="brand">模型公仔小舖</h1>
    <a class="cart-link" href="cart.php">購物車：<span data-cart-count>0</span> 件</a>
  </header>
  <main>
    <section class="intro" aria-labelledby="page-title">
      <h2 id="page-title">人氣模型公仔</h2>
      <p>挑選你最喜歡的收藏，讓每個角落都充滿樂趣。</p>
    </section>
    <p id="products-status" role="status" aria-live="polite"></p>
    <section class="products" id="products" aria-label="商品列表"></section>
  </main>
  <script>
    const productsContainer = document.querySelector("#products");
    const productsStatus = document.querySelector("#products-status");
    const checkoutNotice = document.querySelector("#checkout-notice");

    if (new URLSearchParams(window.location.search).get("checkout") === "success") {
      checkoutNotice.hidden = false;
      window.history.replaceState({}, "", window.location.pathname);
      window.setTimeout(() => {
        checkoutNotice.hidden = true;
      }, 5000);
    }

    function createProductCard(product) {
      const card = document.createElement("article");
      card.className = "product";

      const link = document.createElement("a");
      link.className = "product-link";
      link.href = `product.php?id=${encodeURIComponent(product.product_id)}`;

      const art = document.createElement("div");
      art.className = "product-art";

      const image = document.createElement("img");
      image.src = `images/item${product.product_id}.jpg`;
      image.alt = "";
      image.loading = "lazy";
      art.append(image);

      const info = document.createElement("div");
      info.className = "product-info";

      const name = document.createElement("h3");
      name.textContent = product.name;

      const category = document.createElement("p");
      category.className = "category";
      category.textContent = product.category;

      const description = document.createElement("p");
      description.className = "description";
      description.textContent = product.description || "此商品的詳細介紹尚未新增。";

      const price = document.createElement("p");
      price.className = "price";
      price.textContent = `NT$ ${Number(product.price).toLocaleString("zh-TW")}`;

      info.append(name, category, description, price);
      link.append(art, info);
      card.append(link);
      return card;
    }

    async function loadProducts() {
      productsStatus.textContent = "正在載入商品…";

      try {
        const apiUrl = new URL("api/products.php", window.location.href);
        const response = await fetch(apiUrl, {
          headers: { Accept: "application/json" }
        });
        const contentType = response.headers.get("content-type") || "";

        if (!contentType.includes("application/json")) {
          throw new Error(
            `API 沒有回傳 JSON（HTTP ${response.status}）。請確認 api 資料夾與 shop.php 放在同一個專案資料夾中。`
          );
        }

        const result = await response.json();

        if (!response.ok) {
          throw new Error(result.error || "無法載入商品");
        }

        if (result.products.length === 0) {
          productsStatus.textContent = "目前沒有商品，請先在 product 資料表新增商品。";
          return;
        }

        productsContainer.replaceChildren(
          ...result.products.map(createProductCard)
        );
        productsStatus.textContent = "";
      } catch (error) {
        productsStatus.textContent = `商品載入失敗：${error.message}`;
      }
    }

    loadProducts();
  </script>
  <script src="cart.js"></script>
</body>
</html>
