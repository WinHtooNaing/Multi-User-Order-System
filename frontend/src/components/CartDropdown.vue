<script setup lang="ts">
import { computed, ref } from "vue";
import { useRouter } from "vue-router";
import api, { getErrorMessage } from "../services/api";
import {
  clearCart,
  clearSession,
  removeFromCart,
  showToast,
  store,
  touchInventory,
  touchOrders,
} from "../store/store";

const router = useRouter();
const loading = ref(false);

const total = computed(() =>
  store.cart.reduce((sum, item) => sum + item.price * item.quantity, 0),
);

const checkout = async () => {
  if (!store.cart.length) {
    return;
  }

  loading.value = true;

  try {
    const response = await api.post<{ message: string }>("/orders", {
      items: store.cart.map((item) => ({
        product_id: item.id,
        quantity: item.quantity,
      })),
    });

    clearCart();
    touchInventory();
    touchOrders();
    showToast(response.data.message, "success");
    await router.push("/orders");
  } catch (err: unknown) {
    const message = getErrorMessage(err, "Order failed.");
    showToast(message, "error");

    if (message.toLowerCase().includes("unauthenticated")) {
      clearSession();
      await router.push("/login");
    }
  } finally {
    loading.value = false;
  }
};
</script>

<template>
  <div class="absolute right-0 z-20 mt-3 w-80 rounded-3xl border border-slate-200 bg-white p-4 shadow-2xl">
    <div v-if="store.cart.length" class="space-y-3">
      <div
        v-for="item in store.cart"
        :key="item.id"
        class="rounded-2xl bg-slate-50 px-4 py-3"
      >
        <div class="flex items-center justify-between gap-3">
          <div>
            <p class="font-medium text-slate-900">{{ item.name }}</p>
            <p class="text-sm text-slate-500">{{ item.quantity }} x ${{ item.price }}</p>
          </div>
          <button class="text-sm text-red-500" @click="removeFromCart(item.id)">Remove</button>
        </div>
      </div>

      <div class="border-t border-slate-200 pt-4">
        <div class="flex items-center justify-between text-sm text-slate-500">
          <span>Total</span>
          <span class="text-lg font-semibold text-slate-950">${{ total }}</span>
        </div>

        <button
          class="mt-4 w-full rounded-2xl bg-cyan-500 px-4 py-3 text-sm font-medium text-slate-950 transition hover:bg-cyan-400 disabled:cursor-not-allowed disabled:opacity-70"
          :disabled="loading"
          @click="checkout"
        >
          {{ loading ? "Placing order..." : "Place order" }}
        </button>
      </div>
    </div>

    <div v-else class="py-6 text-center text-sm text-slate-500">Your cart is empty.</div>
  </div>
</template>
