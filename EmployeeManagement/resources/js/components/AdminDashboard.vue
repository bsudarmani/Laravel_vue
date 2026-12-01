
<script setup>
import { ref,onMounted} from 'vue'
import { apiRequest } from '../services/auth'

defineProps({
    user: {
        type: Object,
        required: true,
    },
})

defineEmits(['logout'])

// Dashboard states
const activeTab = ref('')
const employees = ref([])
const tasks = ref([])
const attendance = ref([])
const availableUsers = ref([])

const loading = ref(false)
const error = ref('')
const message = ref('')

//employeecount in table
const employeeCount = ref(0)
onMounted(()=>
{
loadEmployees()
})

// Employee form
const employeeForm = ref({
    user_id: '',
    department: '',
    designation: '',
    phone: '',
    salary: '',
    joining_date: ''
})

// Common token
function getToken() {
    return localStorage.getItem('access_token')
}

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

// 1. View Employees
async function loadEmployees() {
    activeTab.value = 'employees'
    loading.value = true
    error.value = ''
    message.value = ''

    try {
        const data = await apiRequest('/admin/employees', {
            token: getToken()
        })

        employees.value = data.employees || []

        //Total employeecount
        employeeCount.value=employees.value.length

    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
}

// 2. View Tasks
async function loadTasks() {
    activeTab.value = 'tasks'
    loading.value = true
    error.value = ''
    message.value = ''

    try {
        const data = await apiRequest('/admin/tasks', {
            token: getToken()
        })

        tasks.value = data.tasks || []

    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
}

// 3. View Attendance
async function loadAttendance() {
    activeTab.value = 'attendance'
    loading.value = true
    error.value = ''
    message.value = ''

    try {
        const data = await apiRequest('/admin/attendance', {
            token: getToken()
        })

        attendance.value = data.attendance || []

    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
}

// 4. Open Add Employee Form
async function openAddEmployee() {
    activeTab.value = 'add-employee'
    loading.value = true
    error.value = ''
    message.value = ''

    try {
        const data = await apiRequest('/admin/employee-users', {
            token: getToken()
        })

        availableUsers.value = data.users || []

    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
}

// 5. Create Employee
async function createEmployee() {
    loading.value = true
    error.value = ''
    message.value = ''

    try {
        const data = await apiRequest('/admin/employees', {
            method: 'POST',
            token: getToken(),
            body: employeeForm.value
        })

        message.value = data.message || 'Employee created successfully!'

        // Reset form
        employeeForm.value = {
            user_id: '',
            department: '',
            designation: '',
            phone: '',
            salary: '',
            joining_date: ''
        }

        // Refresh employee list
        await loadEmployees()

    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
}

const taskForm = ref({
    assigned_to: '',
    title: '',
    description: '',
    due_date: ''
})

async function openAssignTask() {
    activeTab.value = 'assign-task'
    loading.value = true
    error.value = ''

    try {
        // Load employee profiles to get their user IDs
        const data = await apiRequest('/admin/employees', {
            token: getToken()
        })

        employees.value = data.employees || []
    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
}

async function createTask() {
    loading.value = true
    error.value = ''
    message.value = ''

    try {
        const data = await apiRequest('/admin/tasks', {
            method: 'POST',
            token: getToken(),
            body: taskForm.value
        })

        message.value = data.message || 'Task assigned successfully!'

        taskForm.value = {
            assigned_to: '',
            title: '',
            description: '',
            due_date: ''
        }

        await loadTasks()
        message.value = data.message || 'Task assigned successfully!'
    } catch (err) {
        error.value = err.message
    } finally {
        loading.value = false
    }
}
</script>

<template>

<!-- Assign Task Form -->
<div v-if="activeTab === 'assign-task'" class="card mt-4">
    <div class="card-body">
        <h4>Assign Task to Employee</h4>

        <form @submit.prevent="createTask">

            <div class="mb-3">
                <label class="form-label">Select Employee</label>

                <select
                    v-model="taskForm.assigned_to"
                    class="form-select"
                    required
                >
                    <option value="">Select employee</option>

                    <option
                        v-for="employee in employees"
                        :key="employee.id"
                        :value="employee.user_id"
                    >
                        {{ employee.user?.name }}
                        - {{ employee.user?.email }}
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Task Title</label>
                <input
                    v-model="taskForm.title"
                    class="form-control"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea
                    v-model="taskForm.description"
                    class="form-control"
                ></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Due Date</label>
                <input
                    v-model="taskForm.due_date"
                    type="date"
                    class="form-control"
                >
            </div>

            <button
                class="btn btn-success"
                type="submit"
                :disabled="loading || !employees.length"
            >
                Assign Task
            </button>

        </form>

        <p
            v-if="!employees.length && !loading"
            class="text-muted mt-2"
        >
            Create employee profiles before assigning tasks.
        </p>
    </div>
</div>






    <div class="container mt-5">

        <!-- Dashboard Header -->
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2>Admin Dashboard</h2>
                <p>Welcome, {{ user.name }}</p>
            </div>

            <button class="btn btn-danger" @click="$emit('logout')">
                Logout
            </button>
        </div>

        <!-- Admin Information -->
        <div class="card mt-4">
            <div class="card-body">
                <h4>Admin Information</h4>
                <p>Name: {{ user.name }}</p>
                <p>Email: {{ user.email }}</p>
                <p>Role: {{ user.role }}</p>
            </div>
        </div>

        <!-- Dashboard Buttons -->
        <div class="row mt-4 g-3">

            <div class="col-md-4">
                <div class="card p-3 h-100">
                    <h5 class="text-center">Manage Employees</h5>
                    <h2 class="text-primary text-center">
                    {{employeeCount}}
                    </h2>
                    <p class="text-muted text-center">
                      Total Employees
                    </p>
                    <button
                        class="btn btn-primary"
                        @click="loadEmployees"
                    >
                        View Employees
                    </button>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3 h-100">
                    <h5 class="text-center">Add Employee Profile</h5>
                     <i class="bi bi-person text-center text-success fs-1 m-3 " "></i>
                    <button
                        class="btn btn-success "
                        @click="openAddEmployee"
                    >
                        Add Employee
                    </button>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3 h-100">
                    <h5 class="text-center">Reports</h5>
                    <i class="bi-file-text text-center text-info fs-1 m-3 " "></i>
                    <button
                        class="btn btn-info"
                        @click="loadAttendance"
                    >
                        View Attendance
                    </button>
                </div>
            </div>

            <div class="col-md-4">
    <div class="card p-3 h-100">
        <h5 class="text-center">Task Management</h5>
        <i class="bi-list-task text-center text-primary fs-1 m-3 " "></i>
        <button
            class="btn btn-warning mb-2"
            @click="loadTasks"
        >
            View Tasks
        </button>

        <button
            class="btn btn-primary"
            @click="openAssignTask"
        >
            Assign Task
        </button>
    </div>
</div>

        </div>

        <!-- Loading -->
        <div v-if="loading" class="mt-4">
            <p>Loading...</p>
        </div>

        <!-- Error Message -->
        <div v-if="error" class="alert alert-danger mt-3">
            {{ error }}
        </div>

        <!-- Success Message -->
        <div v-if="message" class="alert alert-success mt-3">
            {{ message }}
        </div>

        <!-- Employee List -->
        <div v-if="activeTab === 'employees'" class="card mt-4">
            <div class="card-body">
                <h4>Employee List</h4>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Salary</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="employee in employees"
                            :key="employee.id"
                        >
                            <td>{{ employee.id }}</td>
                            <td>{{ employee.user?.name }}</td>
                            <td>{{ employee.user?.email }}</td>
                            <td>{{ employee.department }}</td>
                            <td>{{ employee.designation }}</td>
                            <td>{{ employee.salary }}</td>
                        </tr>

                        <tr v-if="!employees.length && !loading">
                            <td colspan="6" class="text-center">
                                No employees found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Employee Form -->
        <div v-if="activeTab === 'add-employee'" class="card mt-4">
            <div class="card-body">

                <h4>Add Employee Profile</h4>

                <form @submit.prevent="createEmployee">

                    <!-- Select Registered User -->
                    <div class="mb-3">
                        <label class="form-label">
                            Select Employee
                        </label>

                        <select
                            v-model="employeeForm.user_id"
                            class="form-select"
                            required
                        >
                            <option value="">
                                Select registered employee
                            </option>

                            <option
                                v-for="item in availableUsers"
                                :key="item.id"
                                :value="item.id"
                            >
                                {{ item.name }} - {{ item.email }}
                            </option>
                        </select>

                        <small
                            v-if="!availableUsers.length && !loading"
                            class="text-muted"
                        >
                            No registered employees available.
                        </small>
                    </div>

                    <!-- Department -->
                    <div class="mb-3">
                        <label class="form-label">Department</label>

                        <input
                            v-model="employeeForm.department"
                            type="text"
                            class="form-control"
                            placeholder="Enter department"
                            required
                        >
                    </div>

                    <!-- Designation -->
                    <div class="mb-3">
                        <label class="form-label">Designation</label>

                        <input
                            v-model="employeeForm.designation"
                            type="text"
                            class="form-control"
                            placeholder="Enter designation"
                            required
                        >
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label class="form-label">Phone</label>

                        <input
                            v-model="employeeForm.phone"
                            type="tel"
                            class="form-control"
                            placeholder="Enter phone number"
                        >
                    </div>

                    <!-- Salary -->
                    <div class="mb-3">
                        <label class="form-label">Salary</label>

                        <input
                            v-model="employeeForm.salary"
                            type="number"
                            class="form-control"
                            min="0"
                            step="0.01"
                            placeholder="Enter salary"
                            required
                        >
                    </div>

                    <!-- Joining Date -->
                    <div class="mb-3">
                        <label class="form-label">Joining Date</label>

                        <input
                            v-model="employeeForm.joining_date"
                            type="date"
                            class="form-control"
                            required
                        >
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        class="btn btn-success"
                        :disabled="loading || !availableUsers.length"
                    >
                        {{ loading ? 'Saving...' : 'Save Employee' }}
                    </button>

                </form>
            </div>
        </div>

        <!-- Task List -->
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
                            <td>{{ formatDate(task.due_date)}}</td>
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

        <!-- Attendance List -->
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
                        <tr
                            v-for="record in attendance"
                            :key="record.id"
                        >
                            <td>{{ record.user?.name }}</td>
                            <td>{{ formatDate(record.attendance_date) }}</td>
                            <td>{{ formatTime(record.check_in) }}</td>
                            <td>{{ formatTime(record.check_out) }}</td>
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
