<template>
  <GuestLayout>
    <Head title="Log in" />

    <div class="flex-col sm:justify-center items-center bg-gray-100">
      <div class="w-full sm:max-w-md px-6 py-6 bg-white shadow-xl rounded-xl">
        <h2 class="text-3xl font-extrabold text-center text-gray-900">Login</h2>
        <p class="text-xl font-semibold text-center text-indigo-600 mb-6">Sistem Peminjaman Lab</p>

        <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
          {{ status }}
        </div>

        <form @submit.prevent="submit">
          <div class="mb-3">
            <InputLabel for="email" value="Email" class="text-gray-700" />
            <TextInput
              id="email"
              type="email"
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              v-model="form.email"
              required
              autofocus
              autocomplete="username"
            />
            <InputError class="mt-1" :message="form.errors.email" />
          </div>

          <div class="mb-4">
            <InputLabel for="password" value="Password" class="text-gray-700" />
            <TextInput
              id="password"
              type="password"
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              v-model="form.password"
              required
              autocomplete="current-password"
            />
            <InputError class="mt-1" :message="form.errors.password" />
          </div>

          <div class="flex items-center justify-between mb-5">
            <label class="flex items-center">
              <Checkbox name="remember" v-model:checked="form.remember" />
              <span class="ms-2 text-sm text-gray-600">Ingat Saya</span>
            </label>

            <Link
              v-if="canResetPassword"
              :href="route('password.request')"
              class="text-sm text-indigo-600 hover:text-indigo-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Lupa Password?
            </Link>
          </div>

          <PrimaryButton class="w-full py-2 text-lg flex justify-center items-center" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
            Log in
          </PrimaryButton>

          <div class="mt-5 text-center">
            <Link
              :href="route('register')"
              class="text-sm text-indigo-600 hover:text-indigo-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Belum punya akun? Daftar di sini.
            </Link>
          </div>
        </form>
      </div>
    </div>
  </GuestLayout>
</template>

<script setup>
import Checkbox from '@/Components/Checkbox.vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

defineProps({
  canResetPassword: {
    type: Boolean,
  },
  status: {
    type: String,
  },
})

const form = useForm({
  email: '',
  password: '',
  remember: false,
})

const submit = () => {
  form.post(route('login'), {
    onFinish: () => form.reset('password'),
  })
}
</script>