<template>
  <div class="bg-slate-900 max-w-sm mx-auto mt-32 px-1 py-2 rounded-md">
    <h1 class="text-center font-bold text-white text-2xl">
      Email verification
    </h1>
    <div class="mt-4 flex justify-center">
      <div class="flex-col">
        <form @submit.prevent="forgotPassword">
          <div class="mb-3">
            <label
              for="email"
              class="block mb-2 text-sm text-white font-medium"
            >
              Email:
            </label>
            <input
              type="email"
              id="email"
              v-model="formData.email"
              class="rounded-md border-solid outline-0 outline-offset-0 bg-white border-white p-2 w-80"
            />
          </div>
          <template v-if="errors.email">
            <span
              class="text-red-500 font-semibold"
              v-text="errors.email[0]"
            ></span>
          </template>

          <div class="mt-2">
            <button
              class="bg-blue-600 text-white font-bold text-center p-2 w-80 cursor-pointer"
            >
              verification
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import axios from "axios";
import { ref } from "vue";

axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;
axios.defaults.baseURL = "http://localhost:8000";

const formData = ref({
  email: "",
});

const errors = ref({});

const forgotPassword = async () => {
  try {
    await axios.get("/api/csrf-cookie");

    await axios.post("/api/password/email", formData.value);
      
    errors.value = {};
    
  } catch (err) {
    if (err.response && err.response.data.errors) {
      errors.value = err.response.data.errors;
    } else {
      errors.value = { general: ["Something went wrong. Please try again."] };
    }
  }
};
</script>
