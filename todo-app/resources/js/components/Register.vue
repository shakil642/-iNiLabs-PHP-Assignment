<template>
  <div class="min-h-screen bg-slate-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-2xl shadow-xl border border-slate-100">
      <div class="text-center">
        <h2 class="mt-6 text-3xl font-extrabold text-slate-900 tracking-tight">
          Create Account
        </h2>
        <p class="mt-2 text-sm text-slate-600">
          Already have an account? <router-link to="/login" class="font-medium text-indigo-600 hover:text-indigo-500 transition-colors">Sign in</router-link>
        </p>
      </div>
      <form class="mt-8 space-y-6" @submit.prevent="handleRegister">
        <div class="space-y-4">
          <div>
            <label for="name" class="block text-sm font-medium text-slate-700">Full Name</label>
            <input v-model="form.name" id="name" type="text" required class="mt-1 block w-full px-3 py-3 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 text-slate-900 bg-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm relative z-10">
          </div>
          <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email address</label>
            <input v-model="form.email" id="email" type="email" required class="mt-1 block w-full px-3 py-3 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 text-slate-900 bg-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm relative z-10">
          </div>
          <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
            <input v-model="form.password" id="password" type="password" required class="mt-1 block w-full px-3 py-3 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 text-slate-900 bg-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm relative z-10">
          </div>
          <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirm Password</label>
            <input v-model="form.password_confirmation" id="password_confirmation" type="password" required class="mt-1 block w-full px-3 py-3 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 text-slate-900 bg-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm relative z-10">
          </div>
        </div>

        <div v-if="error" class="text-red-500 text-sm text-center bg-red-50 p-2 rounded-lg border border-red-100">
            {{ error }}
        </div>

        <div>
          <button type="submit" :disabled="loading" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg shadow-indigo-200 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all disabled:opacity-70">
            <span v-if="loading">Creating Account...</span>
            <span v-else>Register</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const form = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: ''
});

const error = ref('');
const loading = ref(false);
const router = useRouter();

const handleRegister = async () => {
    if (form.password !== form.password_confirmation) {
        error.value = "Passwords do not match";
        return;
    }

    loading.value = true;
    error.value = '';
    
    try {
        await axios.get('/sanctum/csrf-cookie');
        
        const response = await axios.post('/api/register', form);

        localStorage.setItem('auth_token', response.data.access_token);
        localStorage.setItem('user_name', response.data.user.name);
        
        axios.defaults.headers.common['Authorization'] = `Bearer ${response.data.access_token}`;
        
        router.push('/');
    } catch (e) {
        if (e.response && e.response.data && e.response.data.message) {
            error.value = e.response.data.message;
        } else {
            error.value = 'Registration failed. Please try again.';
        }
    } finally {
        loading.value = false;
    }
};
</script>
