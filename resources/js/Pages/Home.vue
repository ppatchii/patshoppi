<script setup>
import Layout from '@/Layouts/patshoppi.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
  <Layout>
    <Head title="Home" />

    <section class="grid md:grid-cols-2 gap-6 items-center">
      <div>
        <h2 class="text-4xl font-extrabold mb-4">Softest plushies, made with love</h2>
        <p class="text-lg text-muted mb-6">Discover our handmade collection of pastel cuddly friends — perfect gifts for every age.</p>
        <Link href="/products" class="btn-primary">Shop Plushies</Link>
      </div>

      <div class="card">
        <img src="/img/bunnu.jpg" alt="plushies" style="width:100%; height:320px; object-fit:cover; border-radius:12px"/>
      </div>
    </section>

    <section class="mt-10">
      <h3 class="text-2xl font-semibold mb-4">Featured plushies</h3>
      <div class="product-grid">
        <div class="product card">
          <img src="/img/bunnu.jpg" alt="Bunnu" />
          <div class="mt-2">Bunnu — $24</div>
        </div>
        <div class="product card">
          <img src="/img/bearberry.jpg" alt="Bearberry" />
          <div class="mt-2">Bearberry — $28</div>
        </div>
        <div class="product card">
          <img src="/img/sharuu.jpg" alt="Sharuu" />
          <div class="mt-2">Sharuu — $22</div>
        </div>
      </div>
    </section>
  </Layout>
</template>
