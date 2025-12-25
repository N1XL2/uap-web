<template>
  <div class="min-h-screen bg-gray-100">
    <header class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <h1 class="text-xl font-semibold">Security Company Dashboard</h1>
        <div class="space-x-2">
          <button class="bg-gray-200 px-3 py-1 rounded" @click="logout">Logout</button>
        </div>
      </div>
    </header>
    <main class="max-w-7xl mx-auto p-4 grid grid-cols-1 md:grid-cols-2 gap-4">
      <EquipmentList />
      <IssueList />
    </main>
  </div>
</template>

<script setup>
import EquipmentList from './EquipmentList.vue'
import IssueList from './IssueList.vue'
import axios from 'axios'

const logout = async () => {
  try {
    await axios.post('/auth/logout')
  } finally {
    localStorage.removeItem('token')
    window.location.href = '/login'
  }
}
</script>
