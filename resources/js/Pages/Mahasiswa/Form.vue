<template>
  <AdminLayout>
    <Head :title="form.id ? 'Edit Mahasiswa' : 'Tambah Mahasiswa'" />

    <div class="py-10">
      <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow-md">
          <h1 class="text-2xl font-bold text-gray-800 mb-6">{{ form.id ? 'Edit Mahasiswa' : 'Tambah Mahasiswa' }}</h1>

          <form @submit.prevent="submitForm">
            <!-- Nama Mahasiswa -->
            <div class="mb-4">
              <label for="name" class="block text-sm font-medium text-gray-700">Nama Mahasiswa</label>
              <input v-model="form.name" type="text" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
              <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
            </div>

            <!-- Email -->
            <div class="mb-4">
              <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
              <input v-model="form.email" type="email" id="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
              <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</div>
            </div>

            <!-- Password (only required for create, optional for edit) -->
            <div class="mb-4">
              <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
              <input v-model="form.password" type="password" id="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" :required="!form.id">
              <div v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</div>
            </div>

            <!-- NIM -->
            <div class="mb-4">
              <label for="nim" class="block text-sm font-medium text-gray-700">NIM</label>
              <input v-model="form.nim" type="text" id="nim" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
              <div v-if="form.errors.nim" class="text-red-500 text-xs mt-1">{{ form.errors.nim }}</div>
            </div>

            <!-- Kelas -->
            <div class="mb-4">
              <label for="kelas" class="block text-sm font-medium text-gray-700">Kelas</label>
              <input v-model="form.kelas" type="text" id="kelas" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
              <div v-if="form.errors.kelas" class="text-red-500 text-xs mt-1">{{ form.errors.kelas }}</div>
            </div>

            <!-- Foto Mahasiswa -->
            <div class="mb-4">
              <label for="foto" class="block text-sm font-medium text-gray-700">Foto Mahasiswa (Opsional)</label>
              <div class="flex items-center mt-1">
                <input
                  ref="fotoInput"
                  @change="handleFileUpload"
                  type="file"
                  id="foto"
                  class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100"
                />
                <button
                  v-if="form.foto || (mahasiswa && mahasiswa.foto_url)"
                  @click="clearFoto"
                  type="button"
                  class="ml-2 p-2 rounded-full text-red-600 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                  title="Hapus Foto"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
              </div>
              <div v-if="form.errors.foto" class="text-red-500 text-xs mt-1">{{ form.errors.foto }}</div>
              <div v-if="mahasiswa && mahasiswa.foto_url && !form.foto" class="mt-2">
                <p class="text-sm text-gray-600">Foto saat ini:</p>
                <img :src="mahasiswa.foto_url" class="h-24 w-24 object-cover rounded-md">
              </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
              <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ form.id ? 'Update Mahasiswa' : 'Simpan Mahasiswa' }}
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
  mahasiswa: Object, // Will be null for create, object for edit
})

const form = useForm({
  id: props.mahasiswa ? props.mahasiswa.id : null,
  name: props.mahasiswa ? props.mahasiswa.name : '',
  email: props.mahasiswa ? props.mahasiswa.email : '',
  password: '',
  nim: props.mahasiswa ? props.mahasiswa.nim : '',
  kelas: props.mahasiswa ? props.mahasiswa.kelas : '',
  foto: null, // For new file upload
})

const fotoInput = ref(null)

const handleFileUpload = (event) => {
  form.foto = event.target.files[0]
}

const clearFoto = () => {
  form.foto = null
  if (fotoInput.value) {
    fotoInput.value.value = '' // Clear the file input element
  }
}

const submitForm = () => {
  if (form.id) {
    // Update existing mahasiswa
    form.post(route('mahasiswa.update', form.id), {
      _method: 'put',
      forceFormData: true,
      onSuccess: () => {
        // Handle success (e.g., show notification, redirect)
      },
    })
  } else {
    // Create new mahasiswa
    form.post(route('mahasiswa.store'), {
      onSuccess: () => {
        // Handle success (e.g., show notification, redirect)
      },
    })
  }
}
</script>