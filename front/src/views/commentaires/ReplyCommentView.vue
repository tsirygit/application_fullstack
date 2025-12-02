<template>
  <NavbarVue />
  <h1 class="text-center">Reply comment</h1>

  <div class="flex justify-center">
    <div
      class="rounded-md shadow-lg shadow-blue-400 bg-white px-2 py-4 size-80 h-auto text-center mt-8"
    >
      <div
        class="flex gap-4 justify-center items-center border border-gray-500 p-2 mb-4"
      >
        <h1
          v-if="comments.user && comments.user.name"
          class="text-lg font-semibold box-decoration-slice bg-linear-to-r from-indigo-600 to-pink-500 px-2 text-white"
        >
          {{ comments.user.name }}
        </h1>
        <span class="text-gray-500 text-md">
          <p>{{ comments.created_at }}</p></span
        >
      </div>
      <p class="text-xl text-balance font-normal">
        {{ comments.commentaire }}
      </p>
      <form @submit.prevent="ReplyComment">
        <div class="flex justify-between gap-4 mt-10">
          <input
            v-model="formData.commentaire_reponses"
            type="text"
            class="p-1 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-black dark:focus:ring-blue-500 dark:focus:border-blue-500"
          />
          <button
            class="cursor-pointer bg-green-600 text-white rounded-sm font-bold text-center p-1 w-64"
          >
            Reply
          </button>
        </div>
      </form>
      <template v-if="errors.commentaire_reponses">
        <span
          class="text-red-600 font-semibold"
          v-text="errors.commentaire_reponses[0]"
        ></span>
      </template>
    </div>
  </div>
</template>

<script setup>
import NavbarVue from "@/components/default/Navbar.vue";

import axios from "axios";
import { ref, onMounted,defineProps } from "vue";

import { useRouter } from "vue-router";

axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;
axios.defaults.baseURL = "http://localhost:8000";

const props = defineProps({
  id: String,
});
const User = ref({
  name: "",
});

const formData = ref({
  commentaire_reponse: "",
});

const comments = ref({});

const errors = ref({});

const router = useRouter();

//recuperation de user qui publie le commentaire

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

const GetCommentPost = async () => {
  try {
    const response = await axios.get(`/api/commentaire/${props.id}`);

    console.log(response.data);

    comments.value = response.data.data;
  } catch (error) {
    console.log(error);
  }
};

const ReplyComment = async () => {

  formData.value.commentaire_id = comments.value.id;

  try {
    await axios.post("/api/commentaire_reponse", formData.value);

    formData.value.commentaire_reponses = "";

    errors.value = {};

    const publicationId = comments.value.publication_id;
    
    router.push({ name: "show-publication", params: { id: publicationId } });

  } catch (err) {
    if (err.response && err.response.data.errors) {
      errors.value = err.response.data.errors;
    } else {
      errors.value = { general: ["Something went wrong. Please try again."] };
    }
  }
};

onMounted(() => {
  GetCommentPost();
});
</script>

<style></style>
