(() => {
  const apiUrl = new URL("api/cart.php", window.location.href);

  async function request(method, body) {
    const options = {
      method,
      headers: { Accept: "application/json" },
      cache: "no-store"
    };

    if (body !== undefined) {
      options.headers["Content-Type"] = "application/json";
      options.body = JSON.stringify(body);
    }

    const response = await fetch(apiUrl, options);
    const contentType = response.headers.get("content-type") || "";
    if (!contentType.includes("application/json")) {
      throw new Error(`購物車 API 沒有回傳 JSON（HTTP ${response.status}）。`);
    }

    const result = await response.json();
    if (!response.ok) {
      throw new Error(result.error || "無法更新購物車。");
    }

    return result;
  }

  function setCount(count) {
    document.querySelectorAll("[data-cart-count]").forEach((element) => {
      element.textContent = count;
      element.removeAttribute("title");
    });
  }

  async function get() {
    const result = await request("GET");
    setCount(result.count);
    return result;
  }

  async function add(productId, quantity) {
    const result = await request("POST", {
      product_id: Number(productId),
      quantity: Number(quantity)
    });
    setCount(result.count);
    return result;
  }

  async function clear() {
    const result = await request("DELETE");
    setCount(result.count);
    return result;
  }

  window.shoppingCart = { get, add, clear };

  get().catch((error) => {
    document.querySelectorAll("[data-cart-count]").forEach((element) => {
      element.textContent = "!";
      element.title = error.message;
    });
  });
})();
