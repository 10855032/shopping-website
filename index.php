<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>模型公仔小舖</title>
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
      display: grid;
      min-height: 100vh;
      min-height: 100svh;
      place-items: center;
      margin: 0;
      padding: 2rem;
      background: linear-gradient(135deg, #f1e8df, #f4edcf 55%, #e7eee8);
      text-align: center;
    }

    main {
      max-width: 640px;
    }

    h1 {
      margin: 0 0 1rem;
      color: #a64b37;
      font-size: clamp(2.5rem, 9vw, 5rem);
    }

    p {
      margin: 0 0 2rem;
      color: #514a43;
      font-size: 1.15rem;
    }

    .enter-shop {
      display: inline-block;
      padding: 0.9rem 1.5rem;
      border-radius: 8px;
      background: #a64b37;
      color: #fff;
      font-size: 1.1rem;
      font-weight: 700;
      text-decoration: none;
    }

    .enter-shop:hover {
      background: #843a2b;
    }

    .enter-shop:focus-visible {
      outline: 3px solid #252525;
      outline-offset: 3px;
    }
  </style>
</head>
<body>
  <main>
    <h1>模型公仔小舖</h1>
    <p>探索你喜歡的收藏，找到下一個心頭好。</p>
    <a class="enter-shop" href="shop.php">進入商店</a>
  </main>
</body>
</html>
