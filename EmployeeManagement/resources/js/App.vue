
<template>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow">
                    <div class="card-header text-center">
                        <h3>Employee Management</h3>
                    </div>

                    <div class="card-body">

                        <div class="d-flex gap-2 mb-4">
                            <button
                                class="btn btn-primary w-50"
                                @click="page = 'register'"
                            >
                                Register
                            </button>

                            <button
                                class="btn btn-success w-50"
                                @click="page = 'login'"
                            >
                                Login
                            </button>
                        </div>

                        <Register
                            v-if="page === 'register'"
                            @show-login="page = 'login'"
                        />

                        <Login
                            v-if="page === 'login'"
                            @show-register="page = 'register'"
                        />

                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<script setup>
import {ref} from 'vue';

import Register from './components/Register.vue';
import Login from './components/Login.vue';

const page=ref('register');
</script>
