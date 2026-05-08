<template>
  <div class="page">
    <header class="page-header">
      <p class="eyebrow">Admin workspace</p>
      <h1>Comments</h1>
      <p class="lead">Moderate feedback from `/admin/comments`.</p>
    </header>

    <AdminNav />

    <div v-if="loading" class="loading">Loading comments...</div>
    <p v-else-if="error" class="error">{{ error }}</p>

    <div v-else class="grid">
      <div v-for="comment in comments" :key="comment.id" class="card">
        <div class="card-header">
          <h3>Comment #{{ comment.id }}</h3>
          <span class="chip" v-if="comment.status">{{ comment.status }}</span>
        </div>
        <p>{{ comment.body }}</p>
        <p class="muted">
          {{ comment.user?.name || comment.user?.email || 'User' }}
          <span v-if="comment.job?.title">· {{ comment.job.title }}</span>
        </p>

        <div class="actions">
          <button class="danger" @click="deleteComment(comment.id)">Delete</button>
        </div>
      </div>
      <p v-if="comments.length === 0" class="empty-state">No comments found.</p>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import api, { endpoints, unwrapList } from "../../services/api";
import AdminNav from "../../components/AdminNav.vue";

const comments = ref([]);
const loading = ref(false);
const error = ref("");

const loadComments = async () => {
  loading.value = true;
  error.value = "";

  try {
    comments.value = unwrapList(await api.get(endpoints.admin.comments, {
      params: { page: 1, per_page: 15 },
    }));
  } catch (err) {
    error.value = err.response?.data?.message || "Could not load comments.";
  } finally {
    loading.value = false;
  }
};

const deleteComment = async (commentId) => {
  error.value = "";

  try {
    await api.delete(endpoints.admin.comment(commentId));
    comments.value = comments.value.filter((comment) => comment.id !== commentId);
  } catch (err) {
    error.value = err.response?.data?.message || "Could not delete comment.";
  }
};

onMounted(loadComments);
</script>

<style scoped>
.card {
  display: grid;
  gap: 12px;
  padding: 18px;
}

.card-header {
  display: flex;
  justify-content: space-between;
  gap: 14px;
  align-items: flex-start;
}

.card p {
  color: var(--color-muted);
}
</style>
