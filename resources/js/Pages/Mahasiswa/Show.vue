<template>
  <AppLayout>
    <Head title="Detail Mahasiswa" />

    <div class="max-w-3xl mx-auto py-8 px-4">
      <h1 class="text-2xl font-bold mb-4">Detail Mahasiswa</h1>

      <div class="bg-white rounded shadow p-6">
        <p><strong>Nama:</strong> {{ mahasiswa.nama }}</p>
        <p><strong>NIM:</strong> {{ mahasiswa.nim }}</p>
        <p><strong>Kelas:</strong> {{ mahasiswa.kelas }}</p>
        <p v-if="mahasiswa.foto"><strong>Foto:</strong><br />
          <img :src="`/storage/${mahasiswa.foto}`" alt="Foto Mahasiswa" class="w-32 mt-2" />
        </p>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'

defineProps({
  mahasiswa: Object
})
</script>
