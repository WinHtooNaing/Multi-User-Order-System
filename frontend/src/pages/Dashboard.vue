<script setup lang="ts">
import { onMounted, ref, watch } from "vue";
import { useRouter } from "vue-router";
import Loader from "../components/Loader.vue";
import ProductCard from "../components/ProductCard.vue";
import Topbar from "../components/Topbar.vue";
import api, { getErrorMessage } from "../services/api";
import { clearSession, showToast, store } from "../store/store";
import type { Product } from "../types";

const router = useRouter();
const products = ref<Product[]>([]);
const loading = ref(true);
const error = ref("");

const fetchProducts = async () => {
  loading.value = true;
  error.value = "";

  try {
    const response = await api.get<Product[]>("/products");
    products.value = response.data;
  } catch (err: unknown) {
    error.value = getErrorMessage(err, "Could not load products.");
    showToast(error.value, "error");

    if (error.value.toLowerCase().includes("unauthenticated")) {
      clearSession();
      await router.push("/login");
    }
  } finally {
    loading.value = false;
  }
};

onMounted(fetchProducts);
watch(() => store.inventoryVersion, fetchProducts);
</script>

<template>
  <Topbar />

  <div class="mx-auto max-w-7xl px-6 py-8">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Dashboard</p>
        <h1 class="mt-2 text-3xl font-semibold text-slate-900">Available products</h1>
      </div>
      <p class="max-w-xl text-sm text-slate-500">
        Build an order from the live inventory below. Total price is calculated by the API on
        checkout.
      </p>
    </div>

    <div class="mt-8">
      <Loader v-if="loading" />

      <p v-else-if="error" class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600">
        {{ error }}
      </p>

      <div v-else-if="products.length" class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        <ProductCard v-for="product in products" :key="product.id" :product="product" />
      </div>

      <div
        v-else
        class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center text-slate-500"
      >
        No products are currently in stock.
      </div>
    </div>
  </div>
</template>
