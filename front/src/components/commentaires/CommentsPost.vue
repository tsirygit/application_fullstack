<template>
  <div class="mt-10">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-x-10 mt-4 p-4 gap-y-4">
      <div v-for="(com, index) in comments" :key="index">
        <div
          class="rounded-md shadow-lg overflow-auto shadow-blue-400 bg-white px-2 py-4 size-64 text-center"
        >
          <div
            class="flex justify items-center gap-2 border border-gray-500 p-2 mb-4"
          >
            <h1
              v-if="com.user?.name"
              class="text-sm font-semibold box-decoration-slice bg-linear-to-r from-indigo-600 to-pink-500 px-2 text-white"
            >
              {{ com.user.name }}
            </h1>
            <span class="text-gray-500 text-md">
              <p>{{ com.created_at }}</p></span
            >
          </div>

          <p class="text-md text-balance font-normal">
            {{ com.commentaire }}
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>

//fonction pur recuperer le commentaire avec publication;
const GetCommentPost = async () => {
  try {
    const response = await axios.get(
      `/api/commentaire?publication_id=${publicationId}`
    );

    comments.value = response.data.data;

    console.log("API Response:", response.data);
  } catch (error) {
    console.error("Error fetching comments:", error);
  }
};
onMounted(() => {
  GetCommentPost();
});
</script>

<style>

</style>