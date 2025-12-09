<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const year = new Date().getFullYear();
const mobileOpen = ref(false);
</script>

<template>
  <Head />
  <div class="pastel-bg text-gray-800 selection:bg-pink-200 selection:text-white">
    <header class="container mx-auto p-6 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-full bg-white/60 flex items-center justify-center">
          <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2C8 2 5 5 5 9c0 5.25 7 11 7 11s7-5.75 7-11c0-4-3-7-7-7z" fill="#fff" opacity="0.3"/>
            <path d="M12 4.5c2.485 0 4.5 2.015 4.5 4.5 0 3.375-4.5 6.937-4.5 6.937S7.5 12.375 7.5 9c0-2.485 2.015-4.5 4.5-4.5z" fill="#7fc9ff"/>
          </svg>
        </div>
        <h1 class="text-2xl brand">PatShoppi</h1>
      </div>

      <nav class="hidden md:flex items-center gap-3">
        <Link href="/" class="nav-link">Home</Link>
        <Link href="/products" class="nav-link">Products</Link>
        <Link href="/about" class="nav-link">About</Link>
        <Link href="/contact" class="nav-link">Contact</Link>
      </nav>

      <button class="md:hidden nav-link" @click="mobileOpen = !mobileOpen">Menu</button>
    </header>

    <div v-if="mobileOpen" class="container mx-auto px-6 pb-4 md:hidden flex flex-col gap-2">
      <Link href="/" class="nav-link">Home</Link>
      <Link href="/products" class="nav-link">Products</Link>
      <Link href="/about" class="nav-link">About</Link>
      <Link href="/contact" class="nav-link">Contact</Link>
    </div>

    <main class="container mx-auto p-6">
      <slot />
    </main>

    <footer class="text-center py-8 text-sm text-gray-700">
      © {{ year }} PatShoppi — Handmade plushies & cuddly friends
    </footer>
  </div>
</template>

<style scoped>
.container{ max-width:1100px }
</style>
