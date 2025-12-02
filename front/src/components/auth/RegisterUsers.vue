<template>
  <div class="bg-slate-900 max-w-sm mx-auto mt-20 px-1 py-2 rounded-md">
    <h1 class="text-center font-bold text-white text-2xl">
      Create New Account
    </h1>
    <div class="mt-4 flex justify-center">
      <div class="flex-col">
        <form @submit.prevent="register">
          <div class="mb-3">
            <label for="name" class="block mb-2 text-sm text-white font-medium"
              >name:</label
            >
            <input
              type="text"
              id="name"
              v-model="formData.name"
              class="rounded-md border-solid outline-0 outline-offset-0 bg-white border-white p-2 w-80"
            />
          </div>
          <template v-if="errors.name">
            <span
              class="text-red-600 font-semibold"
              v-text="errors.name[0]"
            ></span>
          </template>
          <div class="mb-3">
            <label for="email" class="block mb-2 text-sm text-white font-medium"
              >email:</label
            >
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
              >password:</label
            >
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
          <div class="mb-3">
            <label
              for="password_confirmation"
              class="block mb-2 text-sm text-white font-medium"
              >password_confirmation:</label
            >
            <input
              type="password"
              id="password_confirmation"
              v-model="formData.password_confirmation"
              class="rounded-md border-solid outline-0 outline-offset-0 bg-white border-white p-2 w-80"
            />
          </div>

          <div class="mt-2">
            <button
              class="cursor-pointer bg-blue-600 text-white font-bold text-center p-2 w-80"
            >
              Create
            </button>
          </div>
        </form>
      </div>
    </div>
    <div class="flex justify-center gap-2 mt-4">
      <p class="text-white text-center">You already have an Account?</p>
      <span class="text-md text-blue-400 font-semibold">
        <RouterLink to="/">Login Now!</RouterLink>
      </span>
    </div>
  </div>
</template>

<script setup>
import axios from "axios";
//recuperation cookie et token
axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;
axios.defaults.baseURL = "http://localhost:8000";

import { useRouter } from "vue-router";
const router = useRouter();

import { ref } from "vue";

const formData = ref({
  name: "",
  email: "",
  password: "",
  password_confirmation: "",
});
const errors = ref({});

//fonction register user
const register = async () => {
  try {
    await axios.get("/api/csrf-cookie");

    await axios.post("/api/register", formData.value);

    errors.value = {};

    router.push({ name: "login" });
    
  } catch (err) {
    if (err.response && err.response.data.errors) {
      errors.value = err.response.data.errors;
    }
  }
};
</script>
