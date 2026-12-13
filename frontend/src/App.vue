<script setup>
import { ref, onMounted } from 'vue'

const employees = ref([])
const name = ref('')
const email = ref('')
const message = ref('')

async function loadEmployees() {
  try {
    const response = await fetch('/api/employees', {
      headers: { Accept: 'application/json' }
    })

    if (!response.ok) {
      throw new Error('Unable to load employees')
    }

    employees.value = await response.json()
  } catch (error) {
    message.value = error.message
  }
}

async function addEmployee() {
  try {
    const response = await fetch('/api/employees', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json'
      },
      body: JSON.stringify({
        name: name.value,
        email: email.value
      })
    })

    const data = await response.json()

    if (!response.ok) {
      throw new Error(data.message || 'Save failed')
    }

    name.value = ''
    email.value = ''
    message.value = 'Employee saved successfully'

    await loadEmployees()
  } catch (error) {
    message.value = error.message
  }
}

onMounted(loadEmployees)
</script>

<template>
  <main>
    <h1>Employee Management</h1>
    <p>Laravel + Vue.js + MySQL + Kubernetes</p>

    <form @submit.prevent="addEmployee">
      <input v-model="name"
             placeholder="Employee name" required>

      <input v-model="email" type="email"
             placeholder="Email address" required>

      <button type="submit">Add Employee</button>
    </form>

    <p>{{ message }}</p>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="employee in employees"
            :key="employee.id">
          <td>{{ employee.id }}</td>
          <td>{{ employee.name }}</td>
          <td>{{ employee.email }}</td>
        </tr>
      </tbody>
    </table>
  </main>
</template>

<style scoped>
main {
  max-width: 850px;
  margin: 40px auto;
  padding: 24px;
  font-family: Arial, sans-serif;
}
form {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
}
input, button {
  padding: 12px;
}
button {
  background: #2563eb;
  color: white;
  border: 0;
  cursor: pointer;
}
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 24px;
}
td, th {
  border: 1px solid #aaa;
  padding: 12px;
  text-align: left;
}
</style>
