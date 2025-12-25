<template>
  <div class="bg-white p-4 rounded shadow">
    <h2 class="text-lg font-semibold mb-2">Penerbitan Peralatan (Issue)</h2>
    <form @submit.prevent="save" class="space-y-2 mb-3">
      <select v-model.number="form.equipment_id" class="w-full border p-2 rounded">
        <option :value="0" disabled>Pilih Peralatan</option>
        <option v-for="e in equipment" :key="e.id" :value="e.id">
          {{ e.name }} (stok: {{ e.stock }})
        </option>
      </select>
      <input v-model.number="form.quantity" type="number" min="1" placeholder="Jumlah" class="w-full border p-2 rounded" />
      <input v-model="form.issued_to" type="text" placeholder="Diterbitkan kepada" class="w-full border p-2 rounded" />
      <textarea v-model="form.notes" placeholder="Catatan" class="w-full border p-2 rounded"></textarea>
      <button class="bg-green-600 text-white px-3 py-1 rounded">{{ form.uuid ? 'Update' : 'Terbitkan' }}</button>
      <button v-if="form.uuid" type="button" class="bg-gray-300 px-3 py-1 rounded" @click="resetForm">Batal</button>
      <p v-if="error" class="text-red-600 text-sm">{{ error }}</p>
    </form>
    <table class="w-full text-sm">
      <thead>
        <tr class="text-left">
          <th class="py-2">Peralatan</th>
          <th>Jumlah</th>
          <th>Kepada</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="item in items.data" :key="item.uuid" class="border-t">
          <td class="py-2">{{ item.equipment?.name }}</td>
          <td>{{ item.quantity }}</td>
          <td>{{ item.issued_to }}</td>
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
import { reactive, ref, onMounted } from 'vue'

const items = reactive({ data: [] })
const equipment = ref([])
const error = ref('')
const form = reactive({ uuid: '', equipment_id: 0, quantity: 1, issued_to: '', notes: '' })

const load = async () => {
  const [issuesResp, eqResp] = await Promise.all([
    axios.get('/issues'),
    axios.get('/equipment'),
  ])
  items.data = issuesResp.data.data || issuesResp.data
  equipment.value = (eqResp.data.data || eqResp.data).map(e => ({ id: e.id, name: e.name, stock: e.stock }))
}

const resetForm = () => {
  form.uuid = ''
  form.equipment_id = 0
  form.quantity = 1
  form.issued_to = ''
  form.notes = ''
  error.value = ''
}

const save = async () => {
  error.value = ''
  try {
    if (!form.uuid) {
      await axios.post('/issues', {
        equipment_id: form.equipment_id,
        quantity: form.quantity,
        issued_to: form.issued_to,
        notes: form.notes,
      })
    } else {
      await axios.put(`/issues/${form.uuid}`, {
        equipment_id: form.equipment_id,
        quantity: form.quantity,
        issued_to: form.issued_to,
        notes: form.notes,
      })
    }
    resetForm()
    await load()
  } catch (e) {
    error.value = e.response?.data?.message || 'Terjadi kesalahan'
  }
}

const edit = (item) => {
  form.uuid = item.uuid
  form.equipment_id = item.equipment_id
  form.quantity = item.quantity
  form.issued_to = item.issued_to
  form.notes = item.notes || ''
}

const del = async (item) => {
  await axios.delete(`/issues/${item.uuid}`)
  await load()
}

onMounted(load)
</script>
