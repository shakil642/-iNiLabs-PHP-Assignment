<template>
  <div class="min-h-screen bg-slate-50 text-slate-900 font-sans selection:bg-indigo-100 selection:text-indigo-700">
    <!-- Top Navigation -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50 backdrop-blur-xl bg-white/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-indigo-200 ring-1 ring-black/5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-slate-800">Task<span class="text-indigo-600">Master</span> <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full ml-1">Pro</span></span>
                </div>
                <div class="flex items-center gap-4">
                     <div class="text-sm font-medium text-slate-500 hidden sm:block">
                        <span class="text-slate-900">{{ tasks.length }}</span> Total Tasks
                    </div>
                    <div class="group relative flex items-center gap-3">
                        <span class="text-sm font-bold text-slate-700">{{ userName }}</span>
                         <div class="h-9 w-9 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-xs font-bold text-slate-600 cursor-pointer hover:bg-slate-200 transition-colors">
                            {{ userInitials }}
                        </div>
                        
                        <!-- Dropdown -->
                        <div class="absolute right-0 top-10 w-32 bg-white rounded-lg shadow-xl border border-slate-100 py-2 hidden group-hover:block z-50">
                            <button @click="logout" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                Sign Out
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
      
      <!-- Header -->
      <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Dashboard</h1>
            <p class="mt-1 text-slate-500 text-lg">Your professional agenda for today.</p>
        </div>
        
        <div class="flex gap-2 bg-white p-1 rounded-lg border border-slate-200 shadow-sm">
            <button @click="sortBy = 'newest'" :class="sortBy === 'newest' ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-slate-500 hover:bg-slate-50'" class="px-3 py-1.5 rounded-md text-sm transition-all flex items-center gap-1">
                Newest
            </button>
            <button @click="sortBy = 'priority'" :class="sortBy === 'priority' ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-slate-500 hover:bg-slate-50'" class="px-3 py-1.5 rounded-md text-sm transition-all flex items-center gap-1">
                Priority
            </button>
            <button @click="sortBy = 'due_date'" :class="sortBy === 'due_date' ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-slate-500 hover:bg-slate-50'" class="px-3 py-1.5 rounded-md text-sm transition-all flex items-center gap-1">
                Due Date
            </button>
        </div>
      </div>

      <!-- Tabs -->
      <div class="border-b border-slate-200 mb-6 overflow-x-auto">
        <nav class="-mb-px flex space-x-8">
            <button 
                v-for="tab in ['all', 'pending', 'in_progress', 'completed']" 
                :key="tab"
                @click="activeTab = tab"
                :class="activeTab === tab ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'"
                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm capitalize"
            >
                {{ tab.replace('_', ' ') }}
            </button>
        </nav>
      </div>

      <!-- Quick Add Task Bar -->
      <div class="bg-white rounded-xl shadow-xl shadow-slate-200/60 border border-slate-100 p-1 mb-10 transition-shadow focus-within:ring-2 focus-within:ring-indigo-500/20 focus-within:border-indigo-500 overflow-hidden">
        <form @submit.prevent="addTask" class="flex flex-col sm:flex-row">
            <input 
                v-model="newTask.title" 
                type="text" 
                placeholder="What needs to be done?" 
                class="flex-1 px-5 py-4 bg-transparent border-0 text-slate-900 placeholder:text-slate-400 focus:ring-0 text-lg font-medium"
            >
            
            <div class="flex items-center border-t sm:border-t-0 sm:border-l border-slate-100 bg-slate-50/50 sm:bg-transparent px-2 py-2 sm:py-0 gap-2">
                <!-- Priority Select -->
                <select v-model="newTask.priority" class="bg-transparent border-0 text-sm font-medium text-slate-600 focus:ring-0 cursor-pointer hover:bg-slate-100 rounded-lg py-2">
                    <option value="low">Low Priority</option>
                    <option value="medium">Medium</option>
                    <option value="high">High Priority</option>
                </select>

                <!-- Due Date -->
                <input 
                    v-model="newTask.due_date" 
                    type="date" 
                    class="bg-transparent border-0 text-sm text-slate-600 focus:ring-0 cursor-pointer hover:bg-slate-100 rounded-lg py-2"
                >

                <button 
                    type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-bold text-sm transition-all shadow-md shadow-indigo-200 hover:shadow-lg hover:shadow-indigo-300 ml-auto sm:ml-2"
                >
                    Add Task
                </button>
            </div>
        </form>
      </div>

      <!-- Task List Grid -->
      <div class="grid grid-cols-1 gap-4">
        <transition-group name="list">
          <div 
            v-for="task in sortedTasks" 
            :key="task.id" 
            class="group bg-white rounded-xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center gap-4 transition-all hover:border-indigo-300 hover:shadow-md"
            :class="{'opacity-70': task.status === 'completed'}"
          >
            <!-- Status Dropdown -->
             <div class="flex-shrink-0">
                <select 
                    v-model="task.status" 
                    @change="updateStatus(task, $event.target.value)"
                    class="appearance-none cursor-pointer rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wider border-0 ring-1 ring-inset focus:ring-2 focus:ring-indigo-500 w-32 text-center"
                    :class="{
                        'bg-slate-100 text-slate-700 ring-slate-300': task.status === 'pending' || !task.status,
                        'bg-blue-50 text-blue-700 ring-blue-200': task.status === 'in_progress',
                        'bg-green-50 text-green-700 ring-green-200': task.status === 'completed'
                    }"
                >
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
             </div>

            <!-- Main Content -->
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                     <span 
                        class="text-xs font-bold px-2 py-0.5 rounded uppercase tracking-wider"
                        :class="{
                            'bg-red-100 text-red-700': task.priority === 'high',
                            'bg-yellow-100 text-yellow-700': task.priority === 'medium',
                            'bg-green-100 text-green-700': task.priority === 'low'
                        }"
                    >
                        {{ task.priority }}
                    </span>
                    <span v-if="task.due_date" class="text-xs text-slate-500 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        {{ task.due_date ? task.due_date.substring(0, 10) : '' }}
                    </span>
                </div>
                
                <h3 
                    class="text-lg font-medium text-slate-900 truncate"
                    :class="{'line-through text-slate-500': task.status === 'completed'}"
                >
                    {{ task.title }}
                </h3>
                
                <p v-if="task.description" class="text-sm text-slate-500 mt-1 line-clamp-1">{{ task.description }}</p>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2 sm:opacity-0 group-hover:opacity-100 transition-opacity self-end sm:self-center">
                <!-- Delete Button Only -->
                <button @click="deleteTask(task.id)" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </div>
          </div>
        </transition-group>
      </div>

      <!-- Empty State -->
      <div v-if="sortedTasks.length === 0 && !loading" class="text-center py-24">
        <div class="bg-indigo-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <h3 class="text-xl font-bold text-slate-900">No tasks found</h3>
        <p class="text-slate-500 mt-2">Try changing your filters or add a new task.</p>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';

const router = useRouter();
const tasks = ref([]);
const loading = ref(false);
const sortBy = ref('newest');
const activeTab = ref('all');
const userName = ref(localStorage.getItem('user_name') || 'User');

const userInitials = computed(() => {
    return userName.value.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
});

const logout = async () => {
    try {
        await axios.post('/api/logout');
    } finally {
        localStorage.removeItem('auth_token');
        localStorage.removeItem('user_name');
        router.push('/login');
    }
};

const newTask = ref({
    title: '',
    priority: 'medium',
    due_date: '',
    description: '',
    status: 'pending'
});

const sortedTasks = computed(() => {
    let filtered = tasks.value;
    if (activeTab.value !== 'all') {
        filtered = filtered.filter(t => t.status === activeTab.value);
    }
    
    // Hide Completed in "Due Date" AND "Priority" views
    if (sortBy.value === 'due_date' || sortBy.value === 'priority') {
        filtered = filtered.filter(t => t.status !== 'completed');
    }
    
    let sorted = [...filtered];

    if (sortBy.value === 'priority') {
        const priorityOrder = { high: 3, medium: 2, low: 1 };
        sorted.sort((a, b) => priorityOrder[b.priority] - priorityOrder[a.priority]);
    } else if (sortBy.value === 'due_date') {
        sorted.sort((a, b) => {
            if (!a.due_date) return 1;
            if (!b.due_date) return -1;
            return new Date(a.due_date) - new Date(b.due_date);
        });
    } else {
        // Newest first
        sorted.sort((a, b) => b.id - a.id);
    }
    
    return sorted;
});

const fetchTasks = async () => {
    loading.value = true;
    try {
        const response = await axios.get('/api/tasks');
        tasks.value = response.data.map(task => ({
            ...task,
            status: task.status || 'pending',
            description: task.description || '',
            due_date: task.due_date || null
        }));
    } catch (e) {
        if (e.response && e.response.status === 401) {
            logout();
        } else {
            console.error("Error fetching tasks");
        }
    } finally {
        loading.value = false;
    }
};

const addTask = async () => {
    if (!newTask.value.title.trim()) {
        alert("Please enter a task title.");
        return;
    }
    if (!newTask.value.due_date) {
        alert("Please select a due date.");
        return;
    }
    
    const payload = { ...newTask.value };

    try {
        const response = await axios.post('/api/tasks', payload);
        const createdTask = response.data;
        if (!createdTask.status) createdTask.status = 'pending';
        
        tasks.value.unshift(createdTask);
        newTask.value.title = '';
        newTask.value.priority = 'medium';
        newTask.value.due_date = '';
    } catch (e) {
        alert("Failed to create task");
    }
};

const updateStatus = async (task, newStatus) => {
    const original = task.status;
    task.status = newStatus;
    try {
        await axios.put(`/api/tasks/${task.id}`, { status: newStatus });
    } catch (e) {
        task.status = original;
        alert("Failed to update status");
    }
};

const deleteTask = async (id) => {
    tasks.value = tasks.value.filter(t => t.id !== id);
    try {
        await axios.delete(`/api/tasks/${id}`);
    } catch (e) {
        fetchTasks();
    }
};

onMounted(() => {
    fetchTasks();
});
</script>

<style scoped>
.list-enter-active,
.list-leave-active {
  transition: all 0.4s cubic-bezier(0.25, 1, 0.5, 1);
}
.list-enter-from,
.list-leave-to {
  opacity: 0;
  transform: translateY(20px);
}
</style>
