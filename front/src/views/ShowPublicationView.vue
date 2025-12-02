<template>
  <NavbarVue />
  <div class="flex justify-center">
    <div
      class="rounded-md shadow-lg shadow-blue-400 bg-white px-2 py-4 size-80 h-auto text-center mt-8"
    >
      <div
        class="flex gap-4 justify-center items-center border border-gray-500 p-2 mb-4"
      >
        <h1
          v-if="publications.user && publications.user.name"
          class="text-lg font-semibold box-decoration-slice bg-linear-to-r from-indigo-600 to-pink-500 px-2 text-white"
        >
          {{ publications.user.name }}
        </h1>
        <span class="text-gray-500 text-md">
          <p>{{ publications.created_at }}</p>
        </span>
      </div>
      <p class="text-xl text-balance font-normal">
        {{ publications.publication }}
      </p>
      <form @submit.prevent="CommentsPost">
        <div class="flex justify-between gap-4 mt-10">
          <input
            v-model="formData.commentaire"
            type="text"
            class="p-1 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-black dark:focus:ring-blue-500 dark:focus:border-blue-500"
          />
          <button
            class="bg-green-600 text-white rounded-sm font-bold text-center p-1 w-64"
          >
            Commenter
          </button>
        </div>
      </form>
      <template v-if="errors.commentaire">
        <span
          class="text-red-600 font-semibold"
          v-text="errors.commentaire[0]"
        ></span>
      </template>
    </div>
  </div>
  <div v-if="comments && comments.length > 0">
    <div class="grid grid-cols-2 sm:grid-cols-4 p-2">
      <div v-for="com in comments" :key="com.id">
        <div class="gap-8">
          <div
            class="rounded-none shadow-lg shadow-gray-400 bg-white px-2 py-4 size-80 overflow-auto text-center mt-8"
          >
            <div class="flex justify-start">
              <div
                class="rounded-md bg-gray-100 p-2 overflow-auto text-center mt-8"
              >
                <div v-if="com.user?.name">
                  <h3 class="text-start font-bold text-xl">
                    <strong>{{ com.user.name }}:</strong>
                  </h3>
                  <div class="text-balance">
                    <p class="font-medium text-md">{{ com.commentaire }}</p>
                    <span class="font-light text-sm">{{ com.created_at }}</span>
                  </div>
                </div>
                <div class="flex justify-evenly gap-2">
                  <RouterLink
                    :to="{ name: 'reply-comment', params: { id: com.id } }"
                  >
                    <span class="font-bold text-sm"><u>Reply</u> </span>
                  </RouterLink>
                  <button
                    class="cursor-pointer"
                    v-if="currentUser && currentUser.id === com.user_id"
                    @click="deleteComment(com.id)"
                  >
                    <span class="font-bold text-sm text-red-500"
                      ><u>supprimer</u></span
                    >
                  </button>
                  <RouterLink
                    :to="{ name: 'edit-comment', params: { id: com.id } }"
                  >
                    <button
                      v-if="currentUser && currentUser.id === com.user_id"
                    >
                      <span class="font-bold text-sm text-blue-500"
                        ><u>edit</u></span
                      >
                    </button>
                  </RouterLink>
                </div>
              </div>
            </div>
            <div v-if="com.replies && com.replies.length > 0">
              <div class="flex justify-end">
                <div
                  class="rounded-md bg-blue-100 p-2 h-auto overflow-auto text-center mt-8 gap-y-2"
                >
                  <div>
                    <div v-for="reply in com.replies" :key="reply.id">
                      <div v-if="reply.user?.name">
                        <h3 class="text-start font-bold text-xl">
                          <strong>{{ reply.user.name }}:</strong>
                        </h3>
                        <div class="text-balance">
                          <p class="font-medium text-md">
                            {{ reply.commentaire_reponses }}
                          </p>
                          <span class="font-light text-sm">{{
                            reply.created_at
                          }}</span>
                        </div>
                      </div>
                      <div class="flex justify-evenly">
                        <RouterLink
                          :to="{
                            name: 'reply-comment',
                            params: { id: com.id },
                          }"
                        >
                          <span class="font-bold text-sm"><u>Reply</u> </span>
                        </RouterLink>
                        <RouterLink
                          :to="{
                            name: 'edit-comment',
                            params: { id: reply.id },
                          }"
                        >
                          <button
                            v-if="
                              currentUser && currentUser.id === reply.user_id
                            "
                            class="cursor-pointer"
                          >
                            <span class="font-bold text-sm text-blue-500"
                              ><u>edit</u></span
                            >
                          </button>
                        </RouterLink>
                        <button
                          v-if="currentUser && currentUser.id === reply.user_id"
                          class="cursor-pointer"
                          @click="deleteReply(reply.id)"
                        >
                          <span class="font-bold text-sm text-red-500"
                            ><u>supprimer</u></span
                          >
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>


            </div>

            <div v-else>
              <p>no replies to this comment</p>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
  <div v-else class="text-center font-bold text-lg mt-4">
    <p class="text-sm font-bold">No comments found for this publication.</p>
  </div>
</template>
<script setup>
import { ref, onMounted } from "vue";
import { useRoute } from "vue-router";
import axios from "axios";
import NavbarVue from "@/components/default/Navbar.vue";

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
  commentaire: "",
});

const publications = ref({});
const comments = ref([]);
const errors = ref({});
const route = useRoute();
const publicationId = route.params.id;

const currentUser = ref(null);

const GetPulishPost = async () => {
  try {
    const response = await axios.get(`/api/publication/${props.id}`);
    console.log(response.data);

    publications.value = response.data.data;
  } catch (error) {
    console.log(error);
  }
};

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

//fonction de publie de nouveau commentaire;

const CommentsPost = async () => {
  try {
    formData.value.publication_id = publications.value.id;

    await axios.post("/api/commentaire", formData.value);

    formData.value.commentaire = "";

    errors.value = {};

    GetCommentPost();
  } catch (err) {
    if (err.response && err.response.data.errors) {
      errors.value = err.response.data.errors;
    } else {
      errors.value = { general: ["Something went wrong. Please try again."] };
    }
  }
};

//fonction pur recuperer le commentaire avec publication;
const GetCommentPost = async () => {
  try {
    const response = await axios.get(
      `/api/commentaire?publication_id=${publicationId}`
    );

    comments.value = response.data.data;

    for (const com of comments.value) {
      com.replies = await GetCommentsReply(com.id);
    }

    console.log("API Response:", response.data);
  } catch (error) {
    console.error("Error fetching comments:", error);
  }
};

//fonction pour recupere le reponse de commentaires liéé au commentaire
const GetCommentsReply = async (commentaireId) => {
  try {
    const response = await axios.get(
      `/api/commentaire_reponse?commentaire_id=${commentaireId}`
    );

    return response.data.data;
  } catch (error) {
    console.log(error);
    return [];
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

const deletecomment = async (publicationId) => {
  try {
    await axios.delete(`/api/commentaire/${publicationId}`);
    publications.value = publications.value.filter(
      (pub) => pub.id !== publicationId
    );
  } catch (error) {
    console.log("error deleting publication:", error);
  }
};

onMounted(() => {
  GetCommentPost();
  fetchCurrentUser();
  GetPulishPost();
});
</script>

<style></style>
