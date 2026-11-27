<template>

  <form @submit.prevent="registerUser">

        <h4 class="mb-3">Create Account</h4>

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input
                type="text"
                class="form-control"
                v-model="form.name"
                placeholder="Enter your name"
            />
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input
                type="email"
                class="form-control"
                v-model="form.email"
                placeholder="Enter your email"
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

        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input
                type="password"
                class="form-control"
                v-model="form.password_confirmation"
                placeholder="Confirm password"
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
<script setup>
import { reactive, ref } from 'vue';

const form = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: ''
});

const message = ref('');
const error = ref('');
const loading = ref(false);

const registerUser = async () => {
    message.value = '';
    error.value = '';

    loading.value = true;

    try {
        const response = await fetch('/register', {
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
            throw new Error(
                data.message || 'Registration failed'
            );
        }

        message.value = data.message;

        Object.assign(form, {
            name: '',
            email: '',
            password: '',
            password_confirmation: ''
        });

    } catch (err) {
        error.value = err.message;
    } finally {
        loading.value = false;
    }
};
</script>
