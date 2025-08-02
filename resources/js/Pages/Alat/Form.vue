<template>
  <AdminLayout>
    <Head :title="form.id ? 'Edit Alat' : 'Tambah Alat'" />

    <div class="py-10">
      <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow-md">
          <h1 class="text-2xl font-bold text-gray-800 mb-6">{{ form.id ? 'Edit Alat' : 'Tambah Alat' }}</h1>

          <form @submit.prevent="submitForm">
            <!-- Nama Alat -->
            <div class="mb-4">
              <label for="nama" class="block text-sm font-medium text-gray-700">Nama Alat</label>
              <input v-model="form.nama" type="text" id="nama" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
              <div v-if="form.errors.nama" class="text-red-500 text-xs mt-1">{{ form.errors.nama }}</div>
            </div>

            <!-- Jenis Alat -->
            <div class="mb-4">
              <label for="jenis" class="block text-sm font-medium text-gray-700">Jenis Alat</label>
              <input v-model="form.jenis" type="text" id="jenis" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
              <div v-if="form.errors.jenis" class="text-red-500 text-xs mt-1">{{ form.errors.jenis }}</div>
            </div>

            <!-- Jumlah Alat -->
            <div class="mb-4">
              <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah</label>
              <input v-model="form.jumlah" type="number" id="jumlah" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
              <div v-if="form.errors.jumlah" class="text-red-500 text-xs mt-1">{{ form.errors.jumlah }}</div>
            </div>

            <!-- Deskripsi Alat -->
            <div class="mb-4">
              <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
              <textarea v-model="form.deskripsi" id="deskripsi" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
              <div v-if="form.errors.deskripsi" class="text-red-500 text-xs mt-1">{{ form.errors.deskripsi }}</div>
            </div>

            <!-- Gambar Alat -->
            <div class="mb-4">
              <label for="gambar" class="block text-sm font-medium text-gray-700">Gambar Alat (Opsional)</label>
              <div class="flex items-center mt-1">
                <input
                  ref="gambarInput"
                  @change="handleFileUpload"
                  type="file"
                  id="gambar"
                  class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100"
                />
                <button
                  v-if="form.gambar || (alat && alat.gambar_url)"
                  @click="clearGambar"
                  type="button"
                  class="ml-2 p-2 rounded-full text-red-600 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                  title="Hapus Gambar"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
              </div>
              <div v-if="form.errors.gambar" class="text-red-500 text-xs mt-1">{{ form.errors.gambar }}</div>
              <div v-if="alat && alat.gambar_url && !form.gambar" class="mt-2">
                <p class="text-sm text-gray-600">Gambar saat ini:</p>
                <img :src="alat.gambar_url" class="h-24 w-24 object-cover rounded-md">
              </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
              <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ form.id ? 'Update Alat' : 'Simpan Alat' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue'
import { useForm, Head } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

const props = defineProps({
  alat: Object, // Will be null for create, object for edit
})

const form = useForm({
  id: props.alat ? props.alat.id : null,
  nama: props.alat ? props.alat.nama : '',
  jenis: props.alat ? props.alat.jenis : '',
  jumlah: props.alat ? props.alat.jumlah : '',
  deskripsi: props.alat ? props.alat.deskripsi : '',
  gambar: null, // For new file upload
})

const gambarInput = ref(null)

const handleFileUpload = (event) => {
  form.gambar = event.target.files[0]
}

const clearGambar = () => {
  form.gambar = null
  if (gambarInput.value) {
    gambarInput.value.value = '' // Clear the file input element
  }
}

const submitForm = () => {
  if (form.id) {
    // Update existing alat
    form
      .transform((data) => ({
        ...data,
        _method: 'put',
      }))
      .post(route('alat.update', form.id), {
        forceFormData: true,
        onSuccess: () => {
          // Handle success (e.g., show notification, redirect)
        },
      })
  } else {
    // Create new alat
    form.post(route('alat.store'), {
      onSuccess: () => {
        // Handle success (e.g., show notification, redirect)
      },
    })
  }
}
</script>