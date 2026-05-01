import { reactive } from "vue";
import type { AuthUser, CartItem, Product, ToastType } from "../types";

const readJson = <T>(key: string, fallback: T): T => {
  const value = localStorage.getItem(key);

  if (!value) {
    return fallback;
  }

  try {
    return JSON.parse(value) as T;
  } catch {
    return fallback;
  }
};

const persistCart = () => {
  localStorage.setItem("cart", JSON.stringify(store.cart));
};

export const store = reactive({
  token: localStorage.getItem("token"),
  user: readJson<AuthUser | null>("user", null),
  cart: readJson<CartItem[]>("cart", []),
  toast: { show: false, message: "", type: "success" as ToastType },
  inventoryVersion: 0,
  ordersVersion: 0,
});

export const setSession = (token: string, user: AuthUser) => {
  store.token = token;
  store.user = user;
  localStorage.setItem("token", token);
  localStorage.setItem("user", JSON.stringify(user));
};

export const clearSession = () => {
  store.token = null;
  store.user = null;
  store.cart = [];
  localStorage.removeItem("token");
  localStorage.removeItem("user");
  localStorage.removeItem("cart");
};

export const showToast = (message: string, type: ToastType = "success") => {
  store.toast = { show: true, message, type };
  setTimeout(() => {
    store.toast.show = false;
  }, 2500);
};

export const addToCart = (product: Product) => {
  const existing = store.cart.find((item) => item.id === product.id);

  if (existing) {
    if (existing.quantity >= product.stock) {
      showToast("No more stock available for this product.", "error");
      return;
    }

    existing.quantity += 1;
    persistCart();
    return;
  }

  store.cart.push({ ...product, quantity: 1 });
  persistCart();
};

export const removeFromCart = (productId: number) => {
  store.cart = store.cart.filter((item) => item.id !== productId);
  persistCart();
};

export const clearCart = () => {
  store.cart = [];
  persistCart();
};

export const touchInventory = () => {
  store.inventoryVersion += 1;
};

export const touchOrders = () => {
  store.ordersVersion += 1;
};
