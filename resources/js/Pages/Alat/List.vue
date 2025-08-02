<template>
  <AppLayout>
    <Head title="Daftar Alat" />

    <div class="max-w-7xl mx-auto p-6">
      <h1 class="text-2xl font-bold text-gray-800 mb-4">Daftar Alat Laboratorium</h1>

      <!-- Form Search -->
      <form @submit.prevent="searchData" class="mb-4 flex gap-3">
        <input
          v-model="search"
          type="text"
          placeholder="Cari nama atau jenis alat..."
          class="w-full border px-4 py-2 rounded shadow-sm"
        />
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Cari</button>
      </form>

      <div class="grid md:grid-cols-3 gap-6">
        <div v-for="item in alat.data" :key="item.id" class="bg-white shadow rounded-lg p-4">
          <h2 class="text-lg font-semibold text-gray-800">{{ item.nama }}</h2>
          <p class="text-sm text-gray-600">Jenis: {{ item.jenis }}</p>
          <p class="text-sm text-gray-600">Jumlah: {{ item.jumlah }}</p>
          <p class="text-sm text-gray-600">{{ item.deskripsi }}</p>
          <div class="mt-4">
            <a :href="route('mahasiswa.peminjaman.create_with_alat', { alat_id: item.id })" class="inline-block bg-green-500 text-white px-3 py-1 rounded-md text-sm font-semibold hover:bg-green-600">Pinjam</a>
          </div>
        </div>
      </div>

      <!-- Pagination (optional) -->
      <div class="mt-6 flex justify-end">
        <button
          v-if="alat.prev_page_url"
          @click="changePage(alat.current_page - 1)"
          class="mr-2 px-4 py-2 bg-gray-300 rounded hover:bg-gray-400"
        >Sebelumnya</button>
        <button
          v-if="alat.next_page_url"
          @click="changePage(alat.current_page + 1)"
          class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400"
        >Selanjutnya</button>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { router, usePage, Head } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  alat: Object,
  filters: Object,
})

let search = props.filters.search ?? ''

const searchData = () => {
  router.get(route('mahasiswa.alat'), { search }, { preserveScroll: true, preserveState: true })
}

const changePage = (page) => {
  router.get(route('mahasiswa.alat'), { search, page }, { preserveScroll: true })
}
</script>
