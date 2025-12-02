<template>
   <Navbarvue />
   <div class="text-center text-2xl font-bold">
     <h1>Edit Comment</h1>
   </div>
   <div class="flex justify-center">
     <form @submit.prevent="updateComment">
       <label
         for="message"
         class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
         >Your Post</label
       >
       <textarea
         v-model="formData.commentaire"
         id="message"
         rows="4"
         class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
         placeholder="Write your comment here..."
       ></textarea>
       <div class="flex justify-center mt-2">
         <button
           class="bg-blue-600 text-white font-bold text-center p-2 w-96 cursor-pointer"
         >
           Edit Post
         </button>
       </div>
     </form>
   </div>
 </template>
 
 <script setup>
import Navbarvue from "@/components/default/Navbar.vue";
import axios from "axios";
import { onMounted, reactive, ref } from "vue";
import { useRoute, useRouter } from "vue-router";

axios.defaults.baseURL = "http://localhost:8000";

const route = useRoute();
const router = useRouter();

const formData = reactive({
  commentaire: "",
});

const publicationId = ref(null); // Ajout d'une référence pour l'ID de la publication

const getComment = async () => {
  try {
    const response = await axios.get(`/api/commentaire/${route.params.id}`);
    formData.commentaire = response.data.commentaire;
    publicationId.value = response.data.publication_id; // Récupération de l'ID de la publication
  } catch (error) {
    console.error("Error fetching commentaire :", error);
  }
};

const updateComment = async () => {
  try {
    await axios.put(`/api/commentaire/${route.params.id}`, {
      commentaire: formData.commentaire,
    });
    router.push({ name: "show-publication", params: { id: publicationId.value } }); // Passage de l'ID de la publication
  } catch (error) {
    console.error("Error updating comment:", error);
  }
};

onMounted(() => {
  getComment();
});
</script>

 
 <style></style>
 