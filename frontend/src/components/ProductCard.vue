<script setup lang="ts">
import { addToCart } from "../store/store";
import type { Product } from "../types";

defineProps<{
  product: Product;
}>();
</script>

<template>
  <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
    <div class="flex items-start justify-between gap-4">
      <div>
        <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Product</p>
        <h2 class="mt-2 text-xl font-semibold text-slate-900">{{ product.name }}</h2>
      </div>
      <span class="rounded-full bg-cyan-50 px-3 py-1 text-xs font-medium text-cyan-700">
        {{ product.stock }} in stock
      </span>
    </div>

    <p class="mt-6 text-3xl font-semibold text-slate-950">${{ product.price }}</p>

    <button
      class="mt-6 w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-medium text-white transition hover:bg-slate-800 cursor-pointer"
      @click="addToCart(product)"
    >
      Add to order
    </button>
  </article>
</template>
