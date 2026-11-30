
<script setup>
import { ref } from 'vue'
import { apiRequest } from '../services/auth'

defineProps({
    user: {
        type: Object,
        required: true,
    },
})

defineEmits(['logout'])

const activeTab = ref('')
const employees = ref([])
const tasks = ref([])
const attendance = ref([])
const loading = ref(false)
const error = ref('')
const message = ref('')

// View Employees
async function loadEmployees() {
    activeTab.value = 'employees'
    loading.value = true
    error.value = ''

    try {
        const data = await apiRequest('/admin/employees', {
            token: localStorage.getItem('access_token')
        })

        employees.value = data.employees || []
    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
}

// View Tasks
async function loadTasks() {
    activeTab.value = 'tasks'
    loading.value = true
    error.value = ''

    try {
        const data = await apiRequest('/admin/tasks', {
            token: localStorage.getItem('access_token')
        })

        tasks.value = data.tasks || []
    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
}

// View Attendance
async function loadAttendance() {
    activeTab.value = 'attendance'
    loading.value = true
    error.value = ''

    try {
        const data = await apiRequest('/admin/attendance', {
            token: localStorage.getItem('access_token')
        })

        attendance.value = data.attendance || []
    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
}

function openAddEmployee() {
    activeTab.value = 'add-employee'
    message.value = ''
    error.value = ''
}
</script>

<template>
    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2>Admin Dashboard</h2>
                <p>Welcome, {{ user.name }}</p>
            </div>

            <button class="btn btn-danger" @click="$emit('logout')">
                Logout
            </button>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <h4>Admin Information</h4>
                <p>Name: {{ user.name }}</p>
                <p>Email: {{ user.email }}</p>
                <p>Role: {{ user.role }}</p>
            </div>
        </div>

        <!-- Dashboard buttons -->
        <div class="row mt-4 g-3">

            <div class="col-md-4">
                <div class="card p-3 h-100">
                    <h5>Manage Employees</h5>
                    <button class="btn btn-primary"
                        @click="loadEmployees">
                        View Employees
                    </button>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3 h-100">
                    <h5>Add Employee Profile</h5>
                    <button class="btn btn-success"
                        @click="openAddEmployee">
                        Add Employee
                    </button>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3 h-100">
                    <h5>Reports</h5>
                    <button class="btn btn-info"
                        @click="loadAttendance">
                        View Attendance
                    </button>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3 h-100">
                    <h5>Task Management</h5>
                    <button class="btn btn-warning"
                        @click="loadTasks">
                        View Tasks
                    </button>
                </div>
            </div>

        </div>

        <div class="mt-4" v-if="loading">
            <p>Loading...</p>
        </div>

        <div v-if="error" class="alert alert-danger mt-3">
            {{ error }}
        </div>

        <!-- Employee list -->
        <div v-if="activeTab === 'employees'" class="card mt-4">
            <div class="card-body">
                <h4>Employee List</h4>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Designation</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="employee in employees"
                            :key="employee.id">
                            <td>{{ employee.id }}</td>
                            <td>{{ employee.user?.name }}</td>
                            <td>{{ employee.user?.email }}</td>
                            <td>{{ employee.department }}</td>
                            <td>{{ employee.designation }}</td>
                        </tr>

                        <tr v-if="!employees.length && !loading">
                            <td colspan="5" class="text-center">
                                No employees found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Employee profile -->
        <div v-if="activeTab === 'add-employee'" class="card mt-4">
            <div class="card-body">
                <h4>Add Employee</h4>
                <p>
                    Employee profile creation requires a registered
                    employee's User ID, department, designation,
                    salary and joining date.
                </p>
                <p class="text-muted">
                    Next step: connect the employee creation form
                    to POST /api/admin/employees.
                </p>
            </div>
        </div>

        <!-- Task list -->
        <div v-if="activeTab === 'tasks'" class="card mt-4">
            <div class="card-body">
                <h4>Task List</h4>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Employee</th>
                            <th>Status</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="task in tasks" :key="task.id">
                            <td>{{ task.title }}</td>
                            <td>{{ task.assigned_to?.name }}</td>
                            <td>{{ task.status }}</td>
                            <td>{{ task.due_date }}</td>
                        </tr>

                        <tr v-if="!tasks.length && !loading">
                            <td colspan="4" class="text-center">
                                No tasks found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Attendance list -->
        <div v-if="activeTab === 'attendance'" class="card mt-4">
            <div class="card-body">
                <h4>Attendance Reports</h4>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Date</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="record in attendance" :key="record.id">
                            <td>{{ record.user?.name }}</td>
                            <td>{{ record.attendance_date }}</td>
                            <td>{{ record.check_in }}</td>
                            <td>{{ record.check_out }}</td>
                            <td>{{ record.status }}</td>
                        </tr>

                        <tr v-if="!attendance.length && !loading">
                            <td colspan="5" class="text-center">
                                No attendance records found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</template>
