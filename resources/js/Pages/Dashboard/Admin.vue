<template>
  <AdminLayout>
    <Head title="Dashboard Admin" />

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Dashboard Admin</h1>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
          <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-medium text-gray-600">Total Alat</h3>
            <p class="text-3xl font-bold text-gray-800">{{ stats.total_alat }}</p>
          </div>
          <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-medium text-gray-600">Total Mahasiswa</h3>
            <p class="text-3xl font-bold text-gray-800">{{ stats.total_mahasiswa }}</p>
          </div>
          <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-medium text-gray-600">Peminjaman Aktif</h3>
            <p class="text-3xl font-bold text-gray-800">{{ stats.peminjaman_aktif }}</p>
          </div>
          <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-medium text-gray-600">Peminjaman Selesai</h3>
            <p class="text-3xl font-bold text-gray-800">{{ stats.peminjaman_selesai }}</p>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
            <div class="flex space-x-4">
                <Link :href="route('peminjaman.index')" class="bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 transition font-semibold">
                    Kelola Peminjaman
                </Link>
                <Link :href="route('alat.index')" class="bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 transition font-semibold">
                    Kelola Alat
                </Link>
                 <Link :href="route('mahasiswa.index')" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition font-semibold">
                    Kelola Mahasiswa
                </Link>
            </div>
        </div>

      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineProps({
  user: Object,
  stats: Object,
})
</script>