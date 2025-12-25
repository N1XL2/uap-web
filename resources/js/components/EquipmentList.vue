<template>
  <div class="bg-white p-4 rounded shadow">
    <h2 class="text-lg font-semibold mb-2">Peralatan</h2>
    <form @submit.prevent="save" class="space-y-2 mb-3">
      <input v-model="form.name" type="text" placeholder="Nama" class="w-full border p-2 rounded" />
      <textarea v-model="form.description" placeholder="Deskripsi" class="w-full border p-2 rounded"></textarea>
      <input v-model.number="form.stock" type="number" min="0" placeholder="Stok" class="w-full border p-2 rounded" />
      <button class="bg-green-600 text-white px-3 py-1 rounded">{{ form.uuid ? 'Update' : 'Tambah' }}</button>
      <button v-if="form.uuid" type="button" class="bg-gray-300 px-3 py-1 rounded" @click="resetForm">Batal</button>
    </form>
    <table class="w-full text-sm">
      <thead>
        <tr class="text-left">
          <th class="py-2">Nama</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="item in items.data" :key="item.uuid" class="border-t">
          <td class="py-2">{{ item.name }}</td>
          <td>{{ item.stock }}</td>
          <td class="space-x-1">
            <button class="bg-blue-600 text-white px-2 py-1 rounded" @click="edit(item)">Edit</button>
            <button class="bg-red-600 text-white px-2 py-1 rounded" @click="del(item)">Hapus</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import axios from 'axios'
import { reactive, onMounted } from 'vue'

const items = reactive({ data: [] })
const form = reactive({ uuid: '', name: '', description: '', stock: 0 })

const load = async () => {
  const { data } = await axios.get('/equipment')
  items.data = data.data || data
}

const resetForm = () => {
  form.uuid = ''
  form.name = ''
  form.description = ''
  form.stock = 0
}

const save = async () => {
  if (!form.uuid) {
    await axios.post('/equipment', { name: form.name, description: form.description, stock: form.stock })
  } else {
    await axios.put(`/equipment/${form.uuid}`, { name: form.name, description: form.description, stock: form.stock })
  }
  resetForm()
  await load()
}

const edit = (item) => {
  form.uuid = item.uuid
  form.name = item.name
  form.description = item.description
  form.stock = item.stock
}

const del = async (item) => {
  await axios.delete(`/equipment/${item.uuid}`)
  await load()
}

onMounted(load)
</script>
