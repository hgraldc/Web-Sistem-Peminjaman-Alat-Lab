<template>
  <AppLayout>
    <Head title="Dashboard Mahasiswa" />

    <div class="min-h-screen bg-gray-50">
      <!-- Header -->
      <header class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
          <h1 class="text-2xl font-bold text-gray-800">
            Selamat Datang, {{ user.name }}
          </h1>
          <div class="flex items-center space-x-4">
            <Link :href="route('mahasiswa.peminjaman.riwayat')" class="text-gray-600 hover:text-indigo-600 transition">
              Riwayat Peminjaman
            </Link>
            <button @click="logout" class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 transition text-sm font-medium">
              Logout
            </button>
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <!-- Search Bar -->
          <div class="mb-8">
            <form @submit.prevent="searchAlat">
              <div class="relative">
                <input
                  v-model="searchQuery"
                  type="text"
                  placeholder="Cari alat berdasarkan nama atau jenis..."
                  class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                />
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                  </svg>
                </div>
              </div>
            </form>
          </div>

          <!-- Alat Grid -->
          <div v-if="alat.data.length" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <div v-for="item in alat.data" :key="item.id" class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:-translate-y-1 transition-transform duration-300">
              <div class="h-48 bg-gray-200 flex items-center justify-center">
                <span class="text-gray-500">Gambar Alat</span>
              </div>
              <div class="p-6">
                <h3 class="text-xl font-semibold text-gray-900 truncate">{{ item.nama }}</h3>
                <p class="text-gray-500 text-sm mt-1">Jenis: {{ item.jenis }}</p>
                <p class="text-gray-700 mt-2">Stok: <span class="font-bold">{{ item.jumlah }}</span></p>
                <div class="mt-6">
                  <Link :href="route('mahasiswa.peminjaman.create_with_alat', { alat_id: item.id })" class="w-full text-center bg-indigo-600 text-white py-2 rounded-lg font-semibold hover:bg-indigo-700 transition-colors duration-300 block">
                    Pinjam
                  </Link>
                </div>
              </div>
            </div>
          </div>
          <div v-else class="text-center py-16">
              <p class="text-gray-500 text-lg">Alat yang Anda cari tidak ditemukan.</p>
          </div>

          <!-- Pagination -->
          <div class="mt-10 flex justify-center">
             <Pagination :links="alat.links" />
          </div>
        </div>
      </main>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue'
import { router, usePage, Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import Pagination from '@/Components/Pagination.vue' // Assuming you have a Pagination component

const props = defineProps({
  user: Object,
  alat: Object,
  filters: Object,
})

const searchQuery = ref(props.filters.search || '')

const searchAlat = () => {
  router.get(route('dashboard'), { search: searchQuery.value }, { preserveState: true, replace: true })
}

const logout = () => {
  router.post(route('logout'))
}
</script>