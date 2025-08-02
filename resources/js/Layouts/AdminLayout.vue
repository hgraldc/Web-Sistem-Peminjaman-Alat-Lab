<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex">
            <div class="flex-shrink-0 flex items-center">
              <Link :href="route('dashboard')" class="text-xl font-bold text-gray-800">Admin Panel</Link>
            </div>
            <div class="hidden sm:-my-px sm:ml-6 sm:flex sm:space-x-8">
              <NavLink :href="route('dashboard')" :active="route().current('dashboard')">
                Dashboard
              </NavLink>
              <NavLink :href="route('peminjaman.index')" :active="route().current('peminjaman.index')">
                Peminjaman
              </NavLink>
              <NavLink :href="route('alat.index')" :active="route().current('alat.index')">
                Alat
              </NavLink>
              <NavLink :href="route('mahasiswa.index')" :active="route().current('mahasiswa.index')">
                Mahasiswa
              </NavLink>
            </div>
          </div>

          <!-- Logout -->
          <div class="hidden sm:flex sm:items-center sm:ml-6">
            <button @click="logout" type="button" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
              Logout
            </button>
          </div>
        </div>
      </div>
    </nav>

    <Notification :notification="notification" />

    <Notification :notification="notification" />

    <!-- Page Content -->
    <main>
      <slot />
    </main>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import NavLink from '@/Components/NavLink.vue'

const page = usePage()

onMounted(() => {
  if (page.props.flash && page.props.flash.success) {
    alert(page.props.flash.success)
  }
})

const logout = () => {
  router.post(route('logout'))
}
</script>