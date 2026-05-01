<script setup>
import { store } from '../store/store'
</script>

<template>
  <div v-if="store.toast.show"
       class="fixed top-5 right-5 px-4 py-2 rounded shadow text-white"
       :class="store.toast.type === 'success' ? 'bg-green-500' : 'bg-red-500'">

    {{ store.toast.message }}
  </div>
</template>