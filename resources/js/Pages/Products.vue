<script setup>
import Layout from '@/Layouts/patshoppi.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
  <Layout>
    <Head title="Products" />

    <h2 class="text-3xl font-bold mb-4">Products & Services</h2>

    <div class="product-grid">
      <div class="product card">
        <img src="/img/bunnu.jpg" alt="Bunnu" />
        <div class="mt-2 font-semibold">Bunnu</div>
        <div class="text-sm text-muted">Hand-stitched plush, 20cm</div>
      </div>
      <div class="product card">
        <img src="/img/bearberry.jpg" alt="Bearberry" />
        <div class="mt-2 font-semibold">Bearberry</div>
        <div class="text-sm text-muted">Velvet fur, 30cm</div>
      </div>
      <div class="product card">
        <img src="/img/sharuu.jpg" alt="Sharuu" />
        <div class="mt-2 font-semibold">Sharuu</div>
        <div class="text-sm text-muted">Glow-in-the-dark accents</div>
      </div>
    </div>

    <section class="mt-8 card">
      <h3 class="text-xl font-semibold mb-2">Custom Orders</h3>
      <p class="text-sm text-muted">We accept custom color and size requests. Contact us using the contact page for quotes.</p>
    </section>
  </Layout>
</template>
