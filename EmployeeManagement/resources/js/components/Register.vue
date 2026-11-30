
<script setup>
import { reactive, ref } from 'vue'
import { authRequest } from '../services/auth'

const emit = defineEmits(['show-login'])

const form = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
})

const error = ref('')
const loading = ref(false)

async function registerUser() {
    error.value = ''
    loading.value = true

    try {
        const data = await authRequest('/register', {
            method: 'POST',
            body: form,
        })

        emit('show-login', data.message)

        Object.assign(form, {
            name: '',
            email: '',
            password: '',
            password_confirmation: '',
        })

    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <form @submit.prevent="registerUser">

        <h4 class="mb-3">Employee Registration</h4>

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input
                v-model.trim="form.name"
                type="text"
                class="form-control"
                required
            />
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
                minlength="8"
                required
            />
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input
                v-model="form.password_confirmation"
                type="password"
                class="form-control"
                minlength="8"
                required
            />
        </div>

        <div v-if="error" class="alert alert-danger">
            {{ error }}
        </div>

        <button
            type="submit"
            class="btn btn-primary w-100"
            :disabled="loading"
        >
            {{ loading ? 'Registering...' : 'Register' }}
        </button>

        <p class="text-center mt-3">
            Already have an account?

            <a href="#" @click.prevent="$emit('show-login')">
                Login
            </a>
        </p>

    </form>
</template>
