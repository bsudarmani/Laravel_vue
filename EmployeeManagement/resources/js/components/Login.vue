
<template>
    <form @submit.prevent="loginUser">

        <h4 class="mb-3">Login Account</h4>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input
                type="email"
                class="form-control"
                v-model="form.email"
                placeholder="Enter email"
            />
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input
                type="password"
                class="form-control"
                v-model="form.password"
                placeholder="Enter password"
            />
        </div>

        <div v-if="message" class="alert alert-success">
            {{ message }}
        </div>

        <div v-if="error" class="alert alert-danger">
            {{ error }}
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

<script setup>
import { reactive, ref } from 'vue';

const form = reactive({
    email: '',
    password: ''
});

const message = ref('');
const error = ref('');
const loading = ref(false);

const loginUser = async () => {
    message.value = '';
    error.value = '';

    loading.value = true;

    try {
        const response = await fetch('/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector(
                    'meta[name="csrf-token"]'
                ).content
            },
            body: JSON.stringify(form)
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Login failed');
        }

        message.value = data.message;

        form.password = '';

    } catch (err) {
        error.value = err.message;
    } finally {
        loading.value = false;
    }
};
</script>
