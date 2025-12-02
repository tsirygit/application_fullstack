<template>
  <div class="flex justify-center mb-6">
    <div class="size-1/2">
      <form @submit.prevent="PublishPost">
        <label
          for="message"
          class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
          >Your Post</label
        >
        <textarea
          v-model="formData.publication"
          id="message"
          rows="4"
          class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
          placeholder="Write your post here..."
        ></textarea>
        <div class="flex justify-center mt-2">
          <button
            class="bg-blue-600 text-white font-bold text-center p-2 w-96 cursor-pointer"
          >
            Publish Post
          </button>
        </div>
      </form>
    </div>
  </div>
  <div class="text-center">
    <h1 class="sm:text-3xl mb-4 font-bold text-2xl">
      The popular actuality in the moment
    </h1>
  </div>
  <div v-if="publications && publications.length > 0">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-x-10 mt-4 p-4 gap-y-4">
      <div v-for="(pub, index) in publications" :key="index">
        <RouterLink :to="{ name: 'show-publication', params: { id: pub.id } }">
          <div
            class="rounded-md shadow-lg overflow-auto shadow-blue-400 bg-white px-2 py-4 size-64 text-center"
          >
            <div
              class="flex justify items-center gap-2 border border-gray-500 p-2 mb-4"
            >
              <h1
                v-if="pub.user?.name"
                class="text-lg font-semibold box-decoration-slice bg-linear-to-r from-indigo-600 to-pink-500 px-2 text-white"
              >
                {{ pub.user.name }}
              </h1>
              <span class="text-gray-500 text-sm">
                <p>{{ pub.created_at }}</p></span
              >
            </div>

            <p class="text-lg text-balance font-normal">
              {{ pub.publication }}
            </p>
          </div>
        </RouterLink>
        <div class="mt-2">
          <div class="flex flex-row gap-2">
            <RouterLink
              :to="{ name: 'show-publication', params: { id: pub.id } }"
            >
              <button
                class="cursor-pointer bg-blue-600 text-white rounded-sm font-bold text-center p-2"
              >
                Show More
              </button>
            </RouterLink>
            <div>
              <button
                v-if="currentUser && currentUser.id === pub.user_id"
                @click="deletePost(pub.id)"
                class="cursor-pointer bg-red-600 text-white rounded-sm font-bold text-center p-2"
              >
                supprimer
              </button>
            </div>
            <div>
              <RouterLink
                :to="{ name: 'edit-publication', params: { id: pub.id } }"
              >
                <button
                  v-if="currentUser && currentUser.id === pub.user_id"
                  class="cursor-pointer bg-green-600 text-white rounded-sm font-bold text-center p-2"
                >
                  edit
                </button>
              </RouterLink>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div v-else>
    <p class="text-center text-lg">no publication avaible in this plateform</p>
  </div>
</template>

<script setup>
import axios from "axios";
import { ref, onMounted } from "vue";

axios.defaults.baseURL = "http://localhost:8000";

const props = defineProps({
  id: String,
});

const formData = ref({
  publication: "",
});
const publications = ref([]);

const errors = ref({});

const currentUser = ref(null);

//fonction responsable de l'ajout de nouveau publication;

const PublishPost = async () => {
  try {
    await axios.post("/api/publication", formData.value);

    formData.value.publication = "";

    errors.value = {};

    GetPulishPost();
  } catch (err) {
    if (err.response && err.response.data.errors) {
      errors.value = err.response.data.errors;
    } else {
      errors.value = { general: ["Something went wrong. Please try again."] };
    }
  }
};

//recuperation de tous le  publication dans le l'api backend;

const GetPulishPost = async () => {
  try {
    const response = await axios.get("/api/publication");

    publications.value = response.data.data;

    console.log(publications.value);
  } catch (error) {
    console.log(error);
  }
};

const fetchCurrentUser = async () => {
  try {
    const response = await axios.get("/api/user");

    currentUser.value = response.data;
  } catch (error) {
    console.log(error);
  }
};

const deletePost = async (publicationId) => {
  try {
    await axios.delete(`/api/publication/${publicationId}`);
    publications.value = publications.value.filter(
      (pub) => pub.id !== publicationId
    );
  } catch (error) {
    console.log("error deleting publication:", error);
  }
};

onMounted(() => {
  GetPulishPost();
  fetchCurrentUser();
});
</script>
