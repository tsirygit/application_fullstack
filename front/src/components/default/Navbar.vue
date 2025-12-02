<template>
  <nav class="bg-blue-600 p-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
      <div class="text-white font-bold text-xl">Forum Coding</div>

      <div class="hidden md:flex space-x-4 items-center">
        <RouterLink to="/dashboard" class="text-white text-lg"
          >dashboard</RouterLink
        >
        <form @submit.prevent="logout">
          <span
            class="text-lg font-semibold box-decoration-slice bg-linear-to-r from-indigo-600 to-pink-500 px-2 text-white"
            >{{ User?.name }}</span
          >
          <button
            class="ml-5 bg-green-600 p-3 hover:bg-black outline-offset-0 cursor-pointer text-white font-black border rounded-xl border-none"
          >
            Deconnexion
          </button>
        </form>
      </div>
      <div
        v-show="isMenuOpen"
        class="md:hidden flex flex-col space-y-4 absolute top-10 left-0 w-full bg-blue-600 p-4"
      >
        <RouterLink to="/dashboard" class="text-white text-lg"
          >dashboard</RouterLink
        >
        <span
          class="w-20 text-lg font-semibold box-decoration-slice bg-linear-to-r from-indigo-600 to-pink-600 px-2 text-white"
          >{{ User?.name }}</span
        >
        <form @submit.prevent="logout">
          <button
            class="bg-green-600 p-2 outline-offset-0 cursor-pointer text-white font-black border rounded-xl border-none"
          >
            Deconnexion
          </button>
        </form>
      </div>
      <div class="md:hidden flex items-center">
        <button @click="toggleMenu" class="text-white">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-6 w-6"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
            stroke-width="2"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M4 6h16M4 12h16M4 18h16"
            />
          </svg>
        </button>
      </div>
    </div>
  </nav>
</template>

<script setup>
import axios from "axios";

//recuperation valeur cookie et token
axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;
axios.defaults.baseURL = "http://localhost:8000";

import { useRouter } from "vue-router";
const router = useRouter();

import { ref } from "vue";

const isMenuOpen = ref(false);

//toogle menu responsive button;

const toggleMenu = () => {
  isMenuOpen.value = !isMenuOpen.value;
};

const User = ref({
  name: "",
});

//recuperation de information d'utilisateur;

const getUser = async () => {
  try {
    await axios.get("/api/csrf-cookie");

    const response = await axios.get("/api/user");

    User.value = response.data;

    console.log(User.value.name);
  } catch (error) {
    console.log(error);
  }
};
getUser();

//fonction deconnexion d'utilisateur;

const logout = async () => {
  try {
    await axios.get("/api/csrf-cookie");

    await axios.post("/api/logout");

    User.value = {
      name: "",
    };

    console.log(User.value);

    router.push({ name: "login" });
  } catch (err) {
    console.log(err);
  }
};
</script>

<style scoped>
.md:hidden {
  display: block;
}
</style>
