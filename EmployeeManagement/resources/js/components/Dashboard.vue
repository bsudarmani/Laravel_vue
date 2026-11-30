<template>
    <div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Employee Dashboard</h4>
                <p class="text-muted mb-0">Welcome, {{ user.name }}</p>
            </div>
            <button class="btn btn-outline-danger" @click="logout" :disabled="loading">
                {{ loading ? 'Logging out...' : 'Logout' }}
            </button>
        </div>

        <div v-if="error" class="alert alert-danger">{{ error }}</div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">My Profile</h5>
                <p class="mb-2"><strong>Name:</strong> {{ user.name }}</p>
                <p class="mb-0"><strong>Email:</strong> {{ user.email }}</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { authRequest } from '../services/auth';

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const emit = defineEmits(['logged-out']);
const loading = ref(false);
const error = ref('');

async function logout() {
    loading.value = true;
    error.value = '';

    try {
        await authRequest('/logout', {
            method: 'POST',
            token: props.token,
        });
    } catch (err) {
        // Token expired/invalid என்றாலும் local session-ஐ clear செய்கிறோம்.
        error.value = err.message;
    } finally {
        loading.value = false;
        emit('logged-out');
    }
}
</script>
