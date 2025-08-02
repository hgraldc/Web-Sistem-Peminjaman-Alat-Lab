<template>
  <AdminLayout>
    <Head title="Manajemen Peminjaman" />

    <div class="py-10">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Manajemen Peminjaman</h1>

        <!-- Filters -->
        <div class="flex justify-between items-center mb-6 bg-white p-4 rounded-lg shadow-sm">
          <div class="flex items-center space-x-4">
            <input
              v-model="searchQuery"
              @keyup.enter="applyFilters"
              type="text"
              placeholder="Cari mahasiswa atau alat..."
              class="border-gray-300 rounded-md shadow-sm"
            />
            <select v-model="statusFilter" class="border-gray-300 rounded-md shadow-sm">
              <option value="">Semua Status</option>
              <option value="menunggu">Menunggu</option>
              <option value="disetujui">Disetujui</option>
              <option value="ditolak">Ditolak</option>
              <option value="selesai">Selesai</option>
            </select>
            <button @click="applyFilters" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Filter</button>
          </div>
           <a :href="route('peminjaman.export.pdf')" target="_blank" class="bg-gray-700 text-white px-4 py-2 rounded-md hover:bg-gray-800">Export PDF</a>
        </div>

        <!-- Peminjaman Table -->
        <div class="bg-white shadow-md rounded-lg overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mahasiswa</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Alat</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Pinjam</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="item in peminjaman.data" :key="item.id">
                <td class="px-6 py-4 whitespace-nowrap">{{ item.mahasiswa.name }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ item.alat.nama }}</td>
                <td class="px-6 py-4 whitespace-nowrap">{{ item.tgl_pinjam }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="statusClass(item.status)" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                    {{ item.status }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                  <button v-if="item.status === 'menunggu'" @click="verifyPeminjaman(item.id, 'disetujui')" class="text-green-600 hover:text-green-900">Setujui</button>
                  <button v-if="item.status === 'menunggu'" @click="verifyPeminjaman(item.id, 'ditolak')" class="text-red-600 hover:text-red-900">Tolak</button>
                  <button v-if="item.status === 'disetujui'" @click="updateStatus(item.id, 'selesai')" class="text-blue-600 hover:text-blue-900">Tandai Selesai</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <!-- Pagination -->
        <div class="mt-6">
            <Pagination :links="peminjaman.links" />
        </div>

      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue'
import { router, Head } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Pagination from '@/Components/Pagination.vue'

const props = defineProps({
  peminjaman: Object,
  filters: Object,
})

const searchQuery = ref(props.filters.search || '')
const statusFilter = ref(props.filters.status || '')

const applyFilters = () => {
  router.get(route('peminjaman.index'), {
    search: searchQuery.value,
    status: statusFilter.value,
  }, { preserveState: true, replace: true })
}

const verifyPeminjaman = (id, status) => {
    if(confirm(`Yakin ingin ${status} peminjaman ini?`)){
        router.post(route('peminjaman.verifikasi', { id }), { status }, { preserveScroll: true })
    }
}

const updateStatus = (id, status) => {
    if(confirm(`Yakin ingin mengubah status menjadi ${status}?`)){
        router.patch(route('peminjaman.update', { peminjaman: id }), { status }, { preserveScroll: true })
    }
}

const statusClass = (status) => {
  const classes = {
    menunggu: 'bg-yellow-100 text-yellow-800',
    disetujui: 'bg-green-100 text-green-800',
    ditolak: 'bg-red-100 text-red-800',
    selesai: 'bg-blue-100 text-blue-800',
  }
  return classes[status] || 'bg-gray-100 text-gray-800'
}
</script>