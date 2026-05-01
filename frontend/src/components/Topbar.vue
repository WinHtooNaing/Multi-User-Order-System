<script setup lang="ts">
import { computed, ref } from "vue";
import { RouterLink, useRoute, useRouter } from "vue-router";
import CartDropdown from "./CartDropdown.vue";
import api from "../services/api";
import { clearSession, store } from "../store/store";

const showCart = ref(false);
const route = useRoute();
const router = useRouter();

const cartCount = computed(() =>
  store.cart.reduce((sum, item) => sum + item.quantity, 0),
);

const userName = computed(() => store.user?.name ?? "User");

const isActive = (path: string) => route.path === path;

const logout = async () => {
  try {
    await api.post("/logout");
  } catch {
    // Keep local logout resilient even if the token is already invalid.
  }

  clearSession();
  await router.push("/login");
};
</script>

<template>
  <header class="sticky top-0 z-10 border-b border-slate-200 bg-white/90 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
      <div class="flex items-center gap-8">
        <RouterLink to="/dashboard" class="text-lg font-semibold text-slate-950">
          Mini SaaS
        </RouterLink>

        <nav class="hidden items-center gap-3 md:flex">
          <RouterLink
            to="/dashboard"
            class="rounded-full px-4 py-2 text-sm transition"
            :class="isActive('/dashboard') ? 'bg-slate-950 text-white' : 'text-slate-600 hover:bg-slate-100'"
          >
            Dashboard
          </RouterLink>
          <RouterLink
            to="/orders"
            class="rounded-full px-4 py-2 text-sm transition"
            :class="isActive('/orders') ? 'bg-slate-950 text-white' : 'text-slate-600 hover:bg-slate-100'"
          >
            Orders
          </RouterLink>
        </nav>
      </div>

      <div class="flex items-center gap-4">
        <div class="text-right">
          <p class="text-sm font-medium text-slate-900">{{ userName }}</p>
          <p class="text-xs text-slate-500">{{ store.user?.email }}</p>
        </div>

        <div class="relative">
          <button
            class="rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700 transition hover:bg-slate-50"
            @click="showCart = !showCart"
          >
            Cart ({{ cartCount }})
          </button>

          <CartDropdown v-if="showCart" />
        </div>

        <button class="text-sm font-medium text-red-500 cursor-pointer" @click="logout">Logout</button>
      </div>
    </div>
  </header>
</template>
