<template>
   <div class="bg-slate-900 max-w-sm mx-auto mt-20 px-1 py-2 rounded-md">
     <h1 class="text-center font-bold text-white text-2xl">Reset Your Password</h1>
     <div class="mt-4 flex justify-center">
       <div class="flex-col">
         <form @submit.prevent="resetPassword">
           <div class="mb-3">
             <label for="email" class="block mb-2 text-sm text-white font-medium">Email:</label>
             <input
               type="email"
               id="email"
               v-model="formData.email"
               class="rounded-md border-solid outline-0 outline-offset-0 bg-white border-white p-2 w-80"
             />
           </div>
           <div class="mb-3">
             <label for="password" class="block mb-2 text-sm text-white font-medium">Password:</label>
             <input
               type="password"
               id="password"
               v-model="formData.password"
               class="rounded-md border-solid outline-0 outline-offset-0 bg-white border-white p-2 w-80"
             />
           </div>
           <template v-if="errors.password">
             <span class="text-red-600 font-semibold" v-text="errors.password[0]"></span>
           </template>
           <div class="mb-3">
             <label for="password_confirmation" class="block mb-2 text-sm text-white font-medium">Password Confirmation:</label>
             <input
               type="password"
               id="password_confirmation"
               v-model="formData.password_confirmation"
               class="rounded-md border-solid outline-0 outline-offset-0 bg-white border-white p-2 w-80"
             />
           </div>
           <div class="mt-2">
             <button class="bg-blue-600 text-white font-bold text-center p-2 w-80">Reset</button>
           </div>
         </form>
       </div>
     </div>
   </div>
 </template>
 
<script setup>
import { ref, defineProps, reactive } from "vue";
import { useRouter } from "vue-router";
import axios from "axios";

axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;
axios.defaults.baseURL = "http://localhost:8000";

const props = defineProps({
  email: {
    type: String,
    required: false,
    default: ""
  }
});

const formData = reactive({
  email: props.email || "",
  password: "",
  password_confirmation: "",
});

console.log(props.email);

const errors = ref({});
const router = useRouter();

const resetPassword = async () => {
  try {
    await axios.post("/api/password/reset", formData);
    errors.value = {}; 
    router.push({ name: 'login' });
  } catch (err) {
    if (err.response && err.response.data.errors) {
      errors.value = err.response.data.errors;
    }
  }
};
</script>

