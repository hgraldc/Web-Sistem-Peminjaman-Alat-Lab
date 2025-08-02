<template>
  <AppLayout>
    <Head title="Dashboard" />

    <div class="py-8 px-6 max-w-7xl mx-auto">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
        <form @submit.prevent="logout">
          <button
            class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition"
          >
            Logout
          </button>
        </form>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
          <h2 class="text-gray-500 text-lg mb-2">Total Alat</h2>
          <p class="text-3xl font-bold text-gray-800">{{ total.alat }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
          <h2 class="text-gray-500 text-lg mb-2">Total Mahasiswa</h2>
          <p class="text-3xl font-bold text-gray-800">{{ total.mahasiswa }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
          <h2 class="text-gray-500 text-lg mb-2">Total Peminjaman</h2>
          <p class="text-3xl font-bold text-gray-800">{{ total.peminjaman }}</p>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, router } from '@inertiajs/vue3'

defineProps({
  total: Object,
})

// Fungsi logout (POST)
const logout = () => {
  router.post(route('logout'), {}, {
    onSuccess: () => {
      // Redirect ke login setelah logout berhasil
      router.visit('/login')
    },
  })
}
</script>
