<template>
  <AppLayout>
    <Head title="Riwayat Peminjaman" />

    <div class="max-w-7xl mx-auto p-6">
      <h1 class="text-2xl font-bold text-gray-800 mb-4">Riwayat Peminjaman Alat</h1>

      <div class="bg-white shadow-md rounded-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alat</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Pinjam</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Kembali</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="item in peminjaman" :key="item.id">
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ item.alat.nama }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ item.tgl_pinjam }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ item.tgl_kembali }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <span :class="statusClass(item.status)" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                  {{ item.status }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button v-if="item.status === 'menunggu'" @click="cancelPeminjaman(item.id)" class="text-red-600 hover:text-red-900">Batalkan</button>
                <a v-if="item.status === 'disetujui'" :href="route('peminjaman.export.pdf', { id: item.id })" target="_blank" class="text-indigo-600 hover:text-indigo-900">Unduh Bukti</a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { router, Head } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  peminjaman: Array,
})

const statusClass = (status) => {
  switch (status) {
    case 'menunggu':
      return 'bg-yellow-100 text-yellow-800'
    case 'disetujui':
      return 'bg-green-100 text-green-800'
    case 'ditolak':
      return 'bg-red-100 text-red-800'
    case 'selesai':
      return 'bg-blue-100 text-blue-800'
    default:
      return 'bg-gray-100 text-gray-800'
  }
}

const cancelPeminjaman = (id) => {
  if (confirm('Apakah Anda yakin ingin membatalkan peminjaman ini?')) {
    router.delete(route('peminjaman.destroy', { peminjaman: id }), {
      preserveScroll: true,
    })
  }
}
</script>