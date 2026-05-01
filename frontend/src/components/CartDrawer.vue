<script setup>
import { computed } from 'vue'
import { store } from '../store/store'

const total = computed(() =>
  store.cart.reduce((sum, i) => sum + i.price * i.quantity, 0)
)

const remove = (id) => {
  store.cart = store.cart.filter(i => i.id !== id)
}
</script>

<template>
  <div class="fixed right-0 top-0 w-96 h-full bg-white border-l shadow-lg flex flex-col">

    <!-- Header -->
    <div class="p-4 border-b font-semibold">
      Your Cart
    </div>

    <!-- Items -->
    <div class="flex-1 overflow-y-auto p-4 space-y-3">
      <div v-for="item in store.cart" :key="item.id"
           class="flex justify-between items-center">

        <div>
          <p class="text-sm font-medium">{{ item.name }}</p>
          <p class="text-xs text-gray-500">
            {{ item.quantity }} x ${{ item.price }}
          </p>
        </div>

        <button @click="remove(item.id)" class="text-red-400 text-sm">
          Remove
        </button>
      </div>
    </div>

    <!-- Footer -->
    <div class="p-4 border-t">
      <p class="font-bold mb-2">Total: ${{ total }}</p>

      <button
        class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700"
      >
        Checkout
      </button>
    </div>

  </div>
</template>