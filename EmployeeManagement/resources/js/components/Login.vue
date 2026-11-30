
<script setup>
import { reactive, ref } from 'vue'
import { authRequest } from '../services/auth'

defineProps({
    notice: {
        type: String,
        default: '',
    },
})

const emit = defineEmits([
    'show-register',
    'login-success',
])

const form = reactive({
    email: '',
    password: '',
})

const error = ref('')
const loading = ref(false)

async function loginUser() {
    error.value = ''
    loading.value = true

    try {
        const data = await authRequest('/login', {
            method: 'POST',
            body: form,
        })

        if (!data.access_token || !data.user) {
            throw new Error('Invalid login response.')
        }

        form.password = ''

        emit('login-success', data)

    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <form @submit.prevent="loginUser">

        <h4 class="mb-3">Login Account</h4>

        <div v-if="notice" class="alert alert-success">
            {{ notice }}
        </div>

        <div v-if="error" class="alert alert-danger">
            {{ error }}
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>

            <input
                v-model.trim="form.email"
                type="email"
                class="form-control"
                required
            />
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>

            <input
                v-model="form.password"
                type="password"
                class="form-control"
                required
            />
        </div>

        <button
            type="submit"
            class="btn btn-success w-100"
            :disabled="loading"
        >
            {{ loading ? 'Logging in...' : 'Login' }}
        </button>

        <p class="text-center mt-3">
            Don't have an account?

            <a href="#" @click.prevent="$emit('show-register')">
                Register
            </a>
        </p>

    </form>
</template>
