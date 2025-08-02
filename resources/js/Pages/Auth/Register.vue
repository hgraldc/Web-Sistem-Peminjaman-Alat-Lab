<template>
  <GuestLayout>
    <Head title="Register" />

    <div class="flex-col sm:justify-center items-center bg-gray-100">
      <div class="w-full sm:max-w-md px-6 py-2 bg-white shadow-xl rounded-xl">
        <h2 class="text-3xl font-extrabold text-center text-gray-900">Daftar Akun</h2>
        <p class="text-xl font-semibold text-center text-indigo-600 mb-6">Sistem Peminjaman Lab</p>

        <form @submit.prevent="submit">
          <div class="mb-3">
            <InputLabel for="name" value="Nama Lengkap" class="text-gray-700" />
            <TextInput
              id="name"
              type="text"
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              v-model="form.name"
              required
              autofocus
              autocomplete="name"
            />
            <InputError class="mt-1" :message="form.errors.name" />
          </div>

          <div class="mb-3">
            <InputLabel for="email" value="Email" class="text-gray-700" />
            <TextInput
              id="email"
              type="email"
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              v-model="form.email"
              required
              autocomplete="username"
            />
            <InputError class="mt-1" :message="form.errors.email" />
          </div>

          <div class="mb-3">
            <InputLabel for="nim" value="NIM" class="text-gray-700" />
            <TextInput
              id="nim"
              type="text"
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              v-model="form.nim"
              required
              autocomplete="nim"
            />
            <InputError class="mt-1" :message="form.errors.nim" />
          </div>

          <div class="mb-3">
            <InputLabel for="kelas" value="Kelas" class="text-gray-700" />
            <TextInput
              id="kelas"
              type="text"
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              v-model="form.kelas"
              required
              autocomplete="kelas"
            />
            <InputError class="mt-1" :message="form.errors.kelas" />
          </div>

          <div class="mb-3">
            <InputLabel for="password" value="Password" class="text-gray-700" />
            <TextInput
              id="password"
              type="password"
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              v-model="form.password"
              required
              autocomplete="new-password"
            />
            <InputError class="mt-1" :message="form.errors.password" />
          </div>

          <div class="mb-4">
            <InputLabel for="password_confirmation" value="Konfirmasi Password" class="text-gray-700" />
            <TextInput
              id="password_confirmation"
              type="password"
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              v-model="form.password_confirmation"
              required
              autocomplete="new-password"
            />
            <InputError class="mt-1" :message="form.errors.password_confirmation" />
          </div>

          <div class="mb-4">
            <InputLabel for="foto" value="Foto (Opsional)" class="text-gray-700" />
            <div class="flex items-center mt-1">
              <input
                ref="fotoInput"
                id="foto"
                type="file"
                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100"
                @change="handleFileUpload"
              />
              <button
                v-if="form.foto"
                @click="clearFoto"
                type="button"
                class="ml-2 p-2 rounded-full text-red-600 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                title="Hapus Foto"
              >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
              </button>
            </div>
            <InputError class="mt-1" :message="form.errors.foto" />
          </div>

          <PrimaryButton class="w-full py-2 text-lg flex justify-center items-center" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
            Daftar
          </PrimaryButton>

          <div class="mt-5 text-center">
            <Link
              :href="route('login')"
              class="text-sm text-indigo-600 hover:text-indigo-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Sudah punya akun? Login di sini.
            </Link>
          </div>
        </form>
      </div>
    </div>
  </GuestLayout>
</template>

<script setup>
import { ref } from 'vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
  name: '',
  email: '',
  nim: '',
  kelas: '',
  password: '',
  password_confirmation: '',
  foto: null,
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

const submit = () => {
  form.post(route('register'), {
    onFinish: () => form.reset('password', 'password_confirmation'),
    forceFormData: true, // Ensure file uploads work correctly
  })
}
</script>