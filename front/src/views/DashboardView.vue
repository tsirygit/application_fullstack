<template>
  <NavbarVue />
  <div class="flex justify-center mb-6">
    <div
      class="mt-32 sm:mt-12 text-center rounded-md shadow-lg shadow-blue-400 bg-white size-1/2 p-4"
    >
      <h1 class="text-xl sm:text-3xl mb-4 font-bold">
        This Plateform help someone to find the solution for your problems
      </h1>
      <span class="text-lg font-semibold tracking-wide"
        >share your problems to real time to find the best solutions</span
      >
    </div>
  </div>
  <div>
    <PusblishPost />
  </div>

</template>

<script setup>
import NavbarVue from "@/components/default/Navbar.vue";
import PusblishPost from "@/components/PusblishPost.vue";

</script>

<style></style>
