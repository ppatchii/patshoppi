<script setup>
import Layout from '@/Layouts/patshoppi.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
  <Layout>
    <Head title="Contact Us" />

    <h2 class="text-3xl font-bold mb-4">Contact Us</h2>

    <div class="card">
      <form action="/" method="POST">
        <div class="mb-3">
          <label class="block text-sm">Your name</label>
          <input class="w-full rounded-md p-2 mt-1" type="text" name="name" />
        </div>

        <div class="mb-3">
          <label class="block text-sm">Email</label>
          <input class="w-full rounded-md p-2 mt-1" type="email" name="email" />
        </div>

        <div class="mb-3">
          <label class="block text-sm">Message</label>
          <textarea class="w-full rounded-md p-2 mt-1" name="message" rows="5"></textarea>
        </div>

        <div>
          <button type="submit" class="btn-primary">Send Message</button>
        </div>
      </form>
    </div>
  </Layout>
</template>
