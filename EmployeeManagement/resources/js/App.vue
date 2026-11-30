
<script setup>
import { ref, onMounted } from 'vue'

import Login from './components/Login.vue'
import Register from './components/Register.vue'
import AdminDashboard from './components/AdminDashboard.vue'
import EmployeeDashboard from './components/EmployeeDashboard.vue'

import { authRequest } from './services/auth'

const user = ref(null)
const token = ref(localStorage.getItem('access_token'))

const isRegister = ref(false)
const notice = ref('')
const loading = ref(true)

function handleLogin(data) {
    token.value = data.access_token
    user.value = data.user

    localStorage.setItem('access_token', data.access_token)
    localStorage.setItem('user', JSON.stringify(data.user))
}

function showLogin(message = '') {
    isRegister.value = false
    notice.value = message || 'Registration successful! Please login.'
}

function showRegister() {
    isRegister.value = true
    notice.value = ''
}

async function handleLogout() {
    try {
        if (token.value) {
            await authRequest('/logout', {
                method: 'POST',
                token: token.value,
            })
        }
    } catch (error) {
        console.error('Logout API error:', error.message)
    } finally {
        localStorage.removeItem('access_token')
        localStorage.removeItem('user')

        token.value = null
        user.value = null
        notice.value = 'You have been logged out.'
        isRegister.value = false
    }
}

// Restore and verify session after browser refresh
onMounted(async () => {
    if (!token.value) {
        loading.value = false
        return
    }

    try {
        const data = await authRequest('/me', {
            method: 'GET',
            token: token.value,
        })

        user.value = data.user

        localStorage.setItem('user', JSON.stringify(data.user))
    } catch (error) {
        localStorage.removeItem('access_token')
        localStorage.removeItem('user')

        token.value = null
        user.value = null

        console.error('Session verification failed:', error.message)
    } finally {
        loading.value = false
    }
})
</script>

<template>
    <div v-if="loading" class="container mt-5 text-center">
        <div class="spinner-border text-primary"></div>
        <p class="mt-2">Checking session...</p>
    </div>

    <div v-else-if="!user" class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-body p-4">

                        <Register
                            v-if="isRegister"
                            @show-login="showLogin"
                        />

                        <Login
                            v-else
                            :notice="notice"
                            @show-register="showRegister"
                            @login-success="handleLogin"
                        />

                    </div>
                </div>
            </div>
        </div>
    </div>

    <AdminDashboard
        v-else-if="user.role === 'admin'"
        :user="user"
        @logout="handleLogout"
    />

    <EmployeeDashboard
        v-else-if="user.role === 'employee'"
        :user="user"
        @logout="handleLogout"
    />

    <div v-else class="container mt-5">
        <div class="alert alert-danger">
            Invalid user role. Please contact administrator.
        </div>

        <button class="btn btn-danger" @click="handleLogout">
            Logout
        </button>
    </div>
</template>
