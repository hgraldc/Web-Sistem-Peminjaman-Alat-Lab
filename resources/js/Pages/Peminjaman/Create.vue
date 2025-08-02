
<template>
  <AppLayout>
    <Head title="Ajukan Peminjaman" />

    <div class="py-10">
      <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 bg-white border-b border-gray-200">
            <h1 class="text-2xl font-bold mb-6">Form Peminjaman Alat</h1>

            <form @submit.prevent="submit">
              <!-- Alat -->
              <div class="mb-4">
                <label for="alat" class="block text-sm font-medium text-gray-700">Alat yang Dipinjam</label>
                <input type="text" id="alat" :value="selectedAlatName" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" readonly>
                <input type="hidden" v-model="form.alat_id">
                <div v-if="form.errors.alat_id" class="text-red-500 text-sm mt-1">{{ form.errors.alat_id }}</div>
              </div>

              <!-- Jumlah -->
              <div class="mb-4">
                <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah</label>
                <input type="number" id="jumlah" v-model="form.jumlah" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" min="1">
                <div v-if="form.errors.jumlah" class="text-red-500 text-sm mt-1">{{ form.errors.jumlah }}</div>
              </div>

              <!-- Tanggal Pinjam -->
              <div class="mb-4">
                <label for="tgl_pinjam" class="block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                <input type="date" id="tgl_pinjam" v-model="form.tgl_pinjam" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <div v-if="form.errors.tgl_pinjam" class="text-red-500 text-sm mt-1">{{ form.errors.tgl_pinjam }}</div>
              </div>

              <!-- Tanggal Kembali -->
              <div class="mb-4">
                <label for="tgl_kembali" class="block text-sm font-medium text-gray-700">Tanggal Kembali</label>
                <input type="date" id="tgl_kembali" v-model="form.tgl_kembali" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <div v-if="form.errors.tgl_kembali" class="text-red-500 text-sm mt-1">{{ form.errors.tgl_kembali }}</div>
              </div>

              <!-- Keperluan -->
              <div class="mb-4">
                <label for="keperluan" class="block text-sm font-medium text-gray-700">Keperluan</label>
                <textarea id="keperluan" v-model="form.keperluan" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                <div v-if="form.errors.keperluan" class="text-red-500 text-sm mt-1">{{ form.errors.keperluan }}</div>
              </div>

              <!-- Lampiran -->
              <div class="mb-4">
                <label for="lampiran" class="block text-sm font-medium text-gray-700">Lampiran (Opsional)</label>
                <input type="file" id="lampiran" @change="form.lampiran = $event.target.files[0]" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <div v-if="form.errors.lampiran" class="text-red-500 text-sm mt-1">{{ form.errors.lampiran }}</div>
              </div>

              <div class="flex items-center justify-end mt-6">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Ajukan Peminjaman</button>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { useForm, Head } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { computed } from 'vue'

const props = defineProps({
  alats: Array,
  selected_alat_id: [Number, String, null],
})

console.log('Props alats:', props.alats);
console.log('Props selected_alat_id:', props.selected_alat_id);

const selectedAlatName = computed(() => {
  const currentAlatId = form.alat_id;
  if (currentAlatId === null) {
    return ''; // No alat selected or available
  }
  const selectedAlat = props.alats.find(alat => parseInt(alat.id) === parseInt(currentAlatId));
  console.log('Selected Alat:', selectedAlat);
  return selectedAlat ? selectedAlat.nama : '';
})

const form = useForm({
  alat_id: props.selected_alat_id !== null ? parseInt(props.selected_alat_id) : (props.alats.length > 0 ? props.alats[0].id : null),
  jumlah: 1,
  tgl_pinjam: '',
  tgl_kembali: '',
  keperluan: '',
  lampiran: null,
})

const submit = async () => {
  console.log('Submit function called');
  console.log('Form data:', form.data());
  try {
    await form.post(route('mahasiswa.peminjaman.store'), {
      onSuccess: () => {
        console.log('Form submitted successfully!');
        form.reset(); // Reset the form on success
      },
      onError: (errors) => {
        console.error('Form submission errors:', errors);
      },
    });
  } catch (error) {
    console.error('An unexpected error occurred during form submission:', error);
  }
};
</script>
