<script setup lang="ts">
import { onMounted, ref, watch } from "vue";
import { useRouter } from "vue-router";
import Loader from "../components/Loader.vue";
import Topbar from "../components/Topbar.vue";
import api, { getErrorMessage } from "../services/api";
import { clearSession, showToast, store } from "../store/store";
import type { Order } from "../types";

const router = useRouter();
const orders = ref<Order[]>([]);
const loading = ref(true);
const error = ref("");

const fetchOrders = async () => {
  loading.value = true;
  error.value = "";

  try {
    const response = await api.get<Order[]>("/orders");
    orders.value = response.data;
  } catch (err: unknown) {
    error.value = getErrorMessage(err, "Could not load orders.");
    showToast(error.value, "error");

    if (error.value.toLowerCase().includes("unauthenticated")) {
      clearSession();
      await router.push("/login");
    }
  } finally {
    loading.value = false;
  }
};

onMounted(fetchOrders);
watch(() => store.ordersVersion, fetchOrders);
</script>

<template>
  <Topbar />

  <div class="mx-auto max-w-6xl px-6 py-8">
    <div class="flex items-end justify-between">
      <div>
        <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Orders</p>
        <h1 class="mt-2 text-3xl font-semibold text-slate-900">Order history</h1>
      </div>
    </div>

    <div class="mt-8">
      <Loader v-if="loading" />

      <p v-else-if="error" class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600">
        {{ error }}
      </p>

      <div v-else-if="orders.length" class="space-y-4">
        <article
          v-for="order in orders"
          :key="order.id"
          class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"
        >
          <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <h2 class="text-lg font-semibold text-slate-900">Order #{{ order.id }}</h2>
              <p class="text-sm text-slate-500">
                {{ new Date(order.created_at).toLocaleString() }}
              </p>
            </div>
            <p class="text-base font-semibold text-slate-900">${{ order.total_price }}</p>
          </div>

          <div class="mt-4 space-y-2">
            <div
              v-for="item in order.items"
              :key="item.id"
              class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3 text-sm"
            >
              <span>{{ item.product.name }} x {{ item.quantity }}</span>
              <span class="font-medium">${{ item.price }}</span>
            </div>
          </div>
        </article>
      </div>

      <div
        v-else
        class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center text-slate-500"
      >
        No orders yet. Create your first order from the dashboard.
      </div>
    </div>
  </div>
</template>
