<template>
  <div class="bg-slate-900 max-w-sm mx-auto mt-32 px-1 py-2 rounded-md">
    <h1 class="text-center font-bold text-white text-2xl">
      Login to your account
    </h1>
    <div class="mt-4 flex justify-center">
      <div class="flex-col">
        <form @submit.prevent="login">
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
              class="text-red-600 font-semibold"
              v-text="errors.email[0]"
            ></span>
          </template>
          <div class="mb-3">
            <label
              for="password"
              class="block mb-2 text-sm text-white font-medium"
            >
              Password:
            </label>
            <input
              type="password"
              id="password"
              v-model="formData.password"
              class="rounded-md border-solid outline-0 outline-offset-0 bg-white border-white p-2 w-80"
            />
          </div>
          <template v-if="errors.password">
            <span
              class="text-red-600 font-semibold"
              v-text="errors.password[0]"
            ></span>
          </template>
          <template v-if="errors.general">
            <span
              class="text-red-600 font-semibold"
              v-text="errors.general[0]"
            ></span>
          </template>
          <div class="mt-2">
            <p class="text-white text-balance font-bold mb-2 text-end">
              <RouterLink to="/forgot-password">Forgot Password!!</RouterLink>
            </p>
            <button
              class="bg-blue-600 text-white font-bold text-center p-2 w-80 cursor-pointer"
            >
              Connexion
            </button>
          </div>
        </form>
      </div>
    </div>
    <div class="flex justify-center gap-2 mt-4">
      <p class="text-white text-balance">You don't have an Account?</p>
      <span class="text-md text-blue-400 font-semibold">
        <RouterLink to="/register">Create account</RouterLink>
      </span>
    </div>
  </div>
</template>

<script setup>
import axios from "axios";

axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;
axios.defaults.baseURL = "http://localhost:8000";

import { useRouter } from "vue-router";
const router = useRouter();

import { reactive, ref } from "vue";

const formData = reactive({
  email: "",
  password: "",
});

const errors = ref({});

const login = async () => {
  try {
    await axios.get("/api/csrf-cookie");

    await axios.post("/api/login", formData);

    errors.value = {};

    router.push({ name: "dashboard" });
  } catch (err) {
    if (err.response && err.response.data.errors) {
      errors.value = err.response.data.errors;
    } else {
      errors.value = { general: ["Something went wrong. Please try again."] };
    }
  }
};
</script>

<style></style>
