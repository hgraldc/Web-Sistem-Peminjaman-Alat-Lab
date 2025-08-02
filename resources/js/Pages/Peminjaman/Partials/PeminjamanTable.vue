<template>
  <div>
    <div class="mb-3 d-flex justify-content-between">
      <input v-model="search" type="text" class="form-control w-50" placeholder="Cari mahasiswa atau alat...">
      <select v-model="sortBy" class="form-control w-25">
        <option value="tanggal_pinjam">Tanggal Pinjam</option>
        <option value="tanggal_kembali">Tanggal Kembali</option>
      </select>
    </div>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Mahasiswa</th>
          <th>Alat</th>
          <th>Tanggal Pinjam</th>
          <th>Tanggal Kembali</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="p in filteredAndSorted" :key="p.id">
          <td>{{ p.mahasiswa.nama }}</td>
          <td>{{ p.alat.nama }}</td>
          <td>{{ p.tanggal_pinjam }}</td>
          <td>{{ p.tanggal_kembali || '-' }}</td>
          <td>{{ p.status }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
export default {
  props: {
    peminjaman: Array
  },
  data() {
    return {
      search: '',
      sortBy: 'tanggal_pinjam'
    }
  },
  computed: {
    filteredAndSorted() {
      return this.peminjaman
        .filter(p => {
          const namaMahasiswa = p.mahasiswa.nama.toLowerCase()
          const namaAlat = p.alat.nama.toLowerCase()
          return namaMahasiswa.includes(this.search.toLowerCase()) || namaAlat.includes(this.search.toLowerCase())
        })
        .sort((a, b) => {
          return a[this.sortBy].localeCompare(b[this.sortBy])
        })
    }
  }
}
</script>
