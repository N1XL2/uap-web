<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="w-full max-w-md bg-white p-6 rounded shadow">
      <h1 class="text-2xl font-semibold mb-4">Security Company Dashboard</h1>
      <div class="space-y-4">
        <input v-model="name" v-if="mode==='register'" type="text" placeholder="Name" class="w-full border p-2 rounded" />
        <input v-model="email" type="email" placeholder="Email" class="w-full border p-2 rounded" />
        <input v-model="password" type="password" placeholder="Password" class="w-full border p-2 rounded" />
        <button @click="submit" class="w-full bg-blue-600 text-white py-2 rounded">
          {{ mode==='login' ? 'Login' : 'Register' }}
        </button>
        <p class="text-center text-sm">
          <button class="text-blue-600" @click="toggleMode">
            {{ mode==='login' ? 'Belum punya akun? Register' : 'Sudah punya akun? Login' }}
          </button>
        </p>
        <p v-if="error" class="text-red-600 text-sm">{{ error }}</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import axios from 'axios'
import { ref } from 'vue'

const mode = ref('login')
const email = ref('')
const password = ref('')
const name = ref('')
const error = ref('')

const toggleMode = () => {
  error.value = ''
  mode.value = mode.value === 'login' ? 'register' : 'login'
}

const submit = async () => {
  error.value = ''
  try {
    if (mode.value === 'login') {
      const { data } = await axios.post('/auth/login', { email: email.value, password: password.value })
      localStorage.setItem('token', data.access_token)
      window.location.href = '/'
    } else {
      const { data } = await axios.post('/auth/register', { name: name.value, email: email.value, password: password.value })
      localStorage.setItem('token', data.access_token)
      window.location.href = '/'
    }
  } catch (e) {
    error.value = e.response?.data?.message || 'Terjadi kesalahan'
  }
}
</script>
