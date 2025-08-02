<template>
  <AdminLayout>
    <Head title="Manajemen Mahasiswa" />

    <div class="py-10">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
          <h1 class="text-3xl font-bold text-gray-800">Manajemen Mahasiswa</h1>
          <Link :href="route('mahasiswa.create')" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">+ Tambah Mahasiswa</Link>
        </div>

        <!-- Search -->
        <div class="mb-6">
            <input v-model="searchQuery" @keyup.enter="applySearch" type="text" placeholder="Cari mahasiswa..." class="w-full border-gray-300 rounded-md shadow-sm">
        </div>

        <!-- Mahasiswa Table -->
        <div class="bg-white shadow-md rounded-lg overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Foto</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIM</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kelas</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="item in mahasiswa.data" :key="item.id">
                <td class="px-6 py-4"><img :src="item.foto_url" class="h-12 w-12 object-cover rounded-md" /></td>
                <td class="px-6 py-4 whitespace-nowrap">{{ item.name }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ item.nim }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ item.kelas }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                  <Link :href="route('mahasiswa.edit', item.id)" class="text-indigo-600 hover:text-indigo-900">Edit</Link>
                  <button @click="deleteMahasiswa(item.id)" class="text-red-600 hover:text-red-900">Hapus</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            <Pagination :links="mahasiswa.links" />
        </div>

      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue'
import { router, Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Pagination from '@/Components/Pagination.vue'

const props = defineProps({
  mahasiswa: Object,
  filters: Object,
})

const searchQuery = ref(props.filters.search || '')

const applySearch = () => {
  router.get(route('mahasiswa.index'), { search: searchQuery.value }, { preserveState: true, replace: true })
}

const deleteMahasiswa = (id) => {
  if (confirm('Apakah Anda yakin ingin menghapus data mahasiswa ini?')) {
    router.delete(route('mahasiswa.destroy', id), { preserveScroll: true })
  }
}
</script>