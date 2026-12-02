(() => {
  const storageKey = "shoppingCart";

  function readItems() {
    const storedItems = localStorage.getItem(storageKey);

    if (storedItems === null) {
      return {};
    }

    const items = JSON.parse(storedItems);
    if (items === null || typeof items !== "object" || Array.isArray(items)) {
      throw new TypeError("購物車資料格式錯誤。");
    }

    for (const [productId, quantity] of Object.entries(items)) {
      if (!/^[1-9]\d*$/.test(productId) || !Number.isSafeInteger(quantity) || quantity < 1) {
        throw new TypeError("購物車商品資料格式錯誤。");
      }
    }

    return items;
  }

  function getCount(items = readItems()) {
    return Object.values(items).reduce((total, quantity) => total + quantity, 0);
  }

  function updateCount() {
    const count = getCount();
    document.querySelectorAll("[data-cart-count]").forEach((element) => {
      element.textContent = count;
    });
  }

  function add(productId) {
    const id = String(Number(productId));
    if (!Number.isSafeInteger(Number(id)) || Number(id) < 1) {
      throw new TypeError("商品編號無效。");
    }

    const items = readItems();
    items[id] = (items[id] || 0) + 1;
    localStorage.setItem(storageKey, JSON.stringify(items));
    updateCount();
    return items[id];
  }

  window.shoppingCart = { readItems, getCount, updateCount, add };
  updateCount();
})();
