<script setup lang="ts">
import { ref } from "vue";
import { useRouter } from "vue-router";
import api, { getErrorMessage } from "../services/api";
import { setSession, showToast } from "../store/store";
import type { AuthUser } from "../types";

const email = ref("winhtoonaing2003@gmail.com");
const password = ref("phamana252313");
const loading = ref(false);
const error = ref("");
const router = useRouter();

const login = async () => {
  loading.value = true;
  error.value = "";

  try {
    const response = await api.post<{ token: string; user: AuthUser }>("/login", {
      email: email.value,
      password: password.value,
    });

    setSession(response.data.token, response.data.user);
    showToast("Login successful.");
    await router.push("/dashboard");
  } catch (err: unknown) {
    error.value = getErrorMessage(err, "Login failed.");
    showToast(error.value, "error");
  } finally {
    loading.value = false;
  }
};
</script>

<template>
  <div class="min-h-screen bg-slate-950 text-white">
    <div class="mx-auto flex min-h-screen max-w-6xl items-center px-6 py-12">
      <div class="grid w-full gap-10 lg:grid-cols-[1.2fr_0.8fr]">
        <section class="rounded-3xl border border-white/10 bg-white/5 p-8 backdrop-blur">
          <p class="text-sm uppercase tracking-[0.35em] text-cyan-300">Mini SaaS</p>
          <h1 class="mt-4 max-w-xl text-4xl font-semibold leading-tight">
            Multi-user ordering and inventory System
          </h1>
          
          <div class="mt-8 grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-white/10 bg-slate-900/70 p-4">
              <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Auth</p>
              <p class="mt-2 text-lg font-medium">Sanctum token flow</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-slate-900/70 p-4">
              <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Orders</p>
              <p class="mt-2 text-lg font-medium">Auto total calculation</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-slate-900/70 p-4">
              <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Inventory</p>
              <p class="mt-2 text-lg font-medium">Stock-safe checkout</p>
            </div>
          </div>
        </section>

        <section class="rounded-3xl bg-white p-8 text-slate-900 shadow-2xl shadow-slate-950/30">
          <p class="text-sm font-medium text-slate-500">Login</p>
          <h2 class="mt-2 text-3xl font-semibold">Welcome back</h2>
          <p class="mt-2 text-sm text-slate-500">
            Demo account is prefilled so you can test the full order flow quickly.
          </p>

          <div class="mt-8 space-y-4">
            <label class="block">
              <span class="mb-2 block text-sm font-medium">Email</span>
              <input
                v-model="email"
                type="email"
                class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none transition focus:border-cyan-500"
                placeholder="you@example.com"
              />
            </label>

            <label class="block">
              <span class="mb-2 block text-sm font-medium">Password</span>
              <input
                v-model="password"
                type="password"
                class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none transition focus:border-cyan-500"
                placeholder="Enter your password"
                @keyup.enter="login"
              />
            </label>

            <p v-if="error" class="rounded-2xl bg-red-50 px-4 py-3 text-sm text-red-600">
              {{ error }}
            </p>

            <button
              class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-medium text-white transition hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-70 cursor-pointer"
              :disabled="loading"
              @click="login"
            >
              {{ loading ? "Signing in..." : "Login" }}
            </button>
          </div>
        </section>
      </div>
    </div>
  </div>
</template>
