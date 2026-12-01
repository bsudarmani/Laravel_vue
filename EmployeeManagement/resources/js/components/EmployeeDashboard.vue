
<script setup>
import { ref } from 'vue'
import { apiRequest } from '../services/auth'

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
})

const emit = defineEmits(['logout'])

const token = localStorage.getItem('access_token')

const activeTab = ref('')
const profile = ref(null)
const tasks = ref([])
const attendance = ref([])

const loading = ref(false)
const error = ref('')
const message = ref('')

//format the date
function formatDate(date) {
    if (!date) return '-'

    const dateOnly = date.split('T')[0]
    const [year, month, day] = dateOnly.split('-')

    return `${day}-${month}-${year}`
}

//format the time
function formatTime(dateTime) {
    if (!dateTime) return '-'

    return new Date(dateTime).toLocaleTimeString('en-IN', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: true,
        timeZone: 'Asia/Kolkata'
    })
}


async function loadData(tab) {
    activeTab.value = tab
    loading.value = true
    error.value = ''
    message.value = ''

    try {
        if (tab === 'profile') {
            const data = await apiRequest('/employee/my-profile', {
                token,
            })

            profile.value = data.employee
        }

        if (tab === 'tasks') {
            const data = await apiRequest('/employee/tasks', {
                token,
            })

            tasks.value = data.tasks
        }

        if (tab === 'attendance') {
            const data = await apiRequest('/employee/attendance', {
                token,
            })

            attendance.value = data.attendance
        }

    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
}

async function updateTaskStatus(task, status) {
    error.value = ''
    message.value = ''

    try {
        await apiRequest(`/employee/tasks/${task.id}/status`, {
            method: 'PATCH',
            token,
            body: { status },
        })

        message.value = 'Task status updated successfully!'

        await loadData('tasks')

    } catch (err) {
        error.value = err.message
    }
}

async function markAttendance(action) {
    error.value = ''
    message.value = ''
    loading.value = true

    try {
        const data = await apiRequest(
            `/employee/attendance/${action}`,
            {
                method: 'POST',
                token,
            }
        )

        message.value = data.message

        await loadData('attendance')

    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
}

async function logout() {
    emit('logout')
}
</script>

<template>
    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Employee Dashboard</h2>
                <p class="text-muted mb-0">
                    Welcome, {{ user.name }}
                </p>
            </div>

            <button class="btn btn-danger" @click="logout">
                Logout
            </button>
        </div>

        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <button
                    class="btn btn-outline-primary w-100 p-3"
                    @click="loadData('profile')"
                >
                    <i class="bi bi-person fs-1"></i>
                    <br>
                    <h6>My Profile</h6>
                </button>
            </div>

            <div class="col-md-4">
                <button
                    class="btn btn-outline-success w-100 p-3"
                    @click="loadData('tasks')"
                >
                    <i class="bi bi-list-task fs-1"></i>
                    <br>
                    <h6>My Tasks</h6>
                </button>
            </div>

            <div class="col-md-4">
                <button
                    class="btn btn-outline-info w-100 p-3"
                    @click="loadData('attendance')">
                    <i class="bi bi-calendar-check fs-1"></i>
                    <br>
                    <h6>View Attendance</h6>
                </button>
            </div>

        </div>

        <div v-if="loading" class="text-center my-4">
            <div class="spinner-border text-primary"></div>
            <p>Loading...</p>
        </div>

        <div v-if="error" class="alert alert-danger">
            {{ error }}
        </div>

        <div v-if="message" class="alert alert-success">
            {{ message }}
        </div>

        <!-- PROFILE -->
        <div v-if="activeTab === 'profile' && profile" class="card">
            <div class="card-body">
                <h4>My Profile</h4>

                <p>
                    <strong>Name:</strong>
                    {{ profile.user?.name }}
                </p>

                <p>
                    <strong>Email:</strong>
                    {{ profile.user?.email }}
                </p>

                <p>
                    <strong>Department:</strong>
                    {{ profile.department }}
                </p>

                <p>
                    <strong>Designation:</strong>
                    {{ profile.designation }}
                </p>

                <p>
                    <strong>Phone:</strong>
                    {{ profile.phone || 'Not provided' }}
                </p>

                <p>
                    <strong>Salary:</strong>
                    {{ profile.salary }}
                </p>

                <p>
                    <strong>Status:</strong>
                    {{ profile.status }}
                </p>
            </div>
        </div>

        <!-- TASKS -->
        <div v-if="activeTab === 'tasks'" class="card">
            <div class="card-body">
                <h4>My Tasks</h4>

                <div v-if="tasks.length === 0">
                    No tasks assigned yet.
                </div>

                <div
                    v-for="task in tasks"
                    :key="task.id"
                    class="border rounded p-3 mb-3"
                >
                    <h5>{{ task.title }}</h5>

                    <p>{{ task.description }}</p>

                    <p>
                        <strong>Due date:</strong>
                        {{ formatDate(task.due_date) || 'Not specified' }}
                    </p>

                    <p>
                        <strong>Status:</strong>
                        {{ task.status }}
                    </p>

                    <label class="form-label">
                        Update status
                    </label>

                    <select
                        class="form-select"
                        :value="task.status"
                        @change="updateTaskStatus(task, $event.target.value)"
                    >
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- ATTENDANCE -->
        <div v-if="activeTab === 'attendance'" class="card">
            <div class="card-body">

                <h4>My Attendance</h4>

                <div class="mb-3">
                    <button
                        class="btn btn-success me-2"
                        :disabled="loading"
                        @click="markAttendance('check-in')"
                    >
                        Check In
                    </button>

                    <button
                        class="btn btn-warning"
                        :disabled="loading"
                        @click="markAttendance('check-out')"
                    >
                        Check Out
                    </button>
                </div>

                <div v-if="attendance.length === 0">
                    No attendance records found.
                </div>

                <div class="table-responsive" v-else>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="record in attendance"
                                :key="record.id"
                            >
                                <td>{{ formatDate(record.attendance_date) }}</td>
                                <td>{{ formatTime(record.check_in) || '-' }}</td>
                                <td>{{ formatTime(record.check_out) || '-' }}</td>
                                <td>{{ record.status }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</template>
