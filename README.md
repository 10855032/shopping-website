<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>模型公仔交易平台</title>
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

    .welcome {
      display: grid;
      min-height: 100vh;
      min-height: 100svh;
      place-items: center;
      padding: 2rem;
      background: linear-gradient(135deg, #f1e8df, #f4edcf 55%, #e7eee8);
      text-align: center;
    }

    .welcome-content {
      max-width: 640px;
    }

    .welcome h1 {
      margin: 0 0 1rem;
      color: #a64b37;
      font-size: clamp(2.5rem, 9vw, 5rem);
    }

    .welcome p {
      margin: 0 0 2rem;
      color: #514a43;
      font-size: 1.15rem;
    }

    .enter-shop {
      padding: 0.9rem 1.5rem;
      border: 0;
      border-radius: 8px;
      background: #a64b37;
      color: #fff;
      font: inherit;
      font-size: 1.1rem;
      font-weight: 700;
      cursor: pointer;
    }

    .enter-shop:hover {
      background: #843a2b;
    }

    .enter-shop:focus-visible {
      outline: 3px solid #252525;
      outline-offset: 3px;
    }

    #store[hidden] {
      display: none;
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

    .cart {
      font-weight: 700;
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
  <section class="welcome" id="welcome" aria-labelledby="welcome-title">
    <div class="welcome-content">
      <h1 id="welcome-title">模型公仔小舖</h1>
      <p>探索你喜歡的收藏，找到下一個心頭好。</p>
      <button class="enter-shop" id="enter-shop" type="button">進入商店</button>
    </div>
  </section>
  <div id="store" hidden>
    <header>
      <h1 class="brand">模型公仔小舖</h1>
      <div class="cart" aria-live="polite">購物車：<span id="cart-count">0</span> 件</div>
    </header>
    <main>
      <section class="intro" aria-labelledby="page-title">
        <h2 id="page-title" tabindex="-1">人氣模型公仔</h2>
        <p>挑選你最喜歡的收藏，讓每個角落都充滿樂趣。</p>
      </section>
      <section class="products" aria-label="商品列表">
      <article class="product">
        <div class="product-art"><img src="images/item1.jpg" alt="復古機器人"></div>
        <div class="product-info">
          <h3>復古機器人</h3>
          <p class="category">經典系列</p>
          <p class="price">NT$ 680</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item2.jpg" alt="慵懶貓咪"></div>
        <div class="product-info">
          <h3>慵懶貓咪</h3>
          <p class="category">動物系列</p>
          <p class="price">NT$ 420</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item3.jpg" alt="星月魔法師"></div>
        <div class="product-info">
          <h3>星月魔法師</h3>
          <p class="category">奇幻系列</p>
          <p class="price">NT$ 790</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item4.jpg" alt="雨天青蛙"></div>
        <div class="product-info">
          <h3>雨天青蛙</h3>
          <p class="category">動物系列</p>
          <p class="price">NT$ 350</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item5.jpg" alt="太空探險家"></div>
        <div class="product-info">
          <h3>太空探險家</h3>
          <p class="category">科幻系列</p>
          <p class="price">NT$ 920</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item6.jpg" alt="竹林熊貓"></div>
        <div class="product-info">
          <h3>竹林熊貓</h3>
          <p class="category">動物系列</p>
          <p class="price">NT$ 480</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item7.jpg" alt="花園小精靈"></div>
        <div class="product-info">
          <h3>花園小精靈</h3>
          <p class="category">奇幻系列</p>
          <p class="price">NT$ 720</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item8.jpg" alt="冰原企鵝"></div>
        <div class="product-info">
          <h3>冰原企鵝</h3>
          <p class="category">動物系列</p>
          <p class="price">NT$ 390</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item9.jpg" alt="城市守護者"></div>
        <div class="product-info">
          <h3>城市守護者</h3>
          <p class="category">英雄系列</p>
          <p class="price">NT$ 850</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item10.jpg" alt="胡蘿蔔兔兔"></div>
        <div class="product-info">
          <h3>胡蘿蔔兔兔</h3>
          <p class="category">動物系列</p>
          <p class="price">NT$ 360</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item11.jpg" alt="海洋人魚"></div>
        <div class="product-info">
          <h3>海洋人魚</h3>
          <p class="category">奇幻系列</p>
          <p class="price">NT$ 760</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item12.jpg" alt="森林小狐狸"></div>
        <div class="product-info">
          <h3>森林小狐狸</h3>
          <p class="category">動物系列</p>
          <p class="price">NT$ 440</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item13.jpg" alt="迷你飛碟"></div>
        <div class="product-info">
          <h3>迷你飛碟</h3>
          <p class="category">科幻系列</p>
          <p class="price">NT$ 550</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item14.jpg" alt="野餐小熊"></div>
        <div class="product-info">
          <h3>野餐小熊</h3>
          <p class="category">動物系列</p>
          <p class="price">NT$ 460</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item15.jpg" alt="古堡吸血鬼"></div>
        <div class="product-info">
          <h3>古堡吸血鬼</h3>
          <p class="category">奇幻系列</p>
          <p class="price">NT$ 810</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item16.jpg" alt="慢步小烏龜"></div>
        <div class="product-info">
          <h3>慢步小烏龜</h3>
          <p class="category">動物系列</p>
          <p class="price">NT$ 320</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item17.jpg" alt="月球漫步者"></div>
        <div class="product-info">
          <h3>月球漫步者</h3>
          <p class="category">科幻系列</p>
          <p class="price">NT$ 880</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item18.jpg" alt="元氣柴犬"></div>
        <div class="product-info">
          <h3>元氣柴犬</h3>
          <p class="category">動物系列</p>
          <p class="price">NT$ 430</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item19.jpg" alt="森林精靈弓手"></div>
        <div class="product-info">
          <h3>森林精靈弓手</h3>
          <p class="category">奇幻系列</p>
          <p class="price">NT$ 740</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      <article class="product">
        <div class="product-art"><img src="images/item20.jpg" alt="雲朵小鯨魚"></div>
        <div class="product-info">
          <h3>雲朵小鯨魚</h3>
          <p class="category">動物系列</p>
          <p class="price">NT$ 510</p>
          <button class="add-to-cart" type="button">加入購物車</button>
        </div>
      </article>
      </section>
    </main>
  </div>
  <script>
    const cartCount = document.querySelector("#cart-count");
    const welcome = document.querySelector("#welcome");
    const store = document.querySelector("#store");
    let itemCount = 0;

    document.querySelector("#enter-shop").addEventListener("click", () => {
      welcome.hidden = true;
      store.hidden = false;
      document.querySelector("#page-title").focus();
    });

    document.querySelectorAll(".add-to-cart").forEach((button) => {
      button.addEventListener("click", () => {
        itemCount += 1;
        cartCount.textContent = itemCount;
      });
    });
  </script>
</body>
</html>
