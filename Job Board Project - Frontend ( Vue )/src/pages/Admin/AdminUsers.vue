<template>
  <div class="page">
    <header class="page-header">
      <p class="eyebrow">Admin workspace</p>
      <h1>Users</h1>
      <p class="lead">Manage accounts from `/admin/users`.</p>
    </header>

    <AdminNav />

    <div v-if="loading" class="loading">Loading users...</div>
    <p v-else-if="error" class="error">{{ error }}</p>

    <div v-else class="grid">
      <div v-for="user in users" :key="user.id" class="card">
        <div class="card-header">
          <h3>{{ user.name || user.email }}</h3>
          <span class="chip">{{ user.role || 'user' }}</span>
        </div>
        <p class="muted">{{ user.email }}</p>
        <p class="muted" v-if="user.created_at">Joined: {{ user.created_at }}</p>

        <div class="actions">
          <button class="danger" @click="deleteUser(user.id)">Delete</button>
        </div>
      </div>
      <p v-if="users.length === 0" class="empty-state">No users found.</p>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import api, { endpoints, unwrapList } from "../../services/api";
import AdminNav from "../../components/AdminNav.vue";

const users = ref([]);
const loading = ref(false);
const error = ref("");

const loadUsers = async () => {
  loading.value = true;
  error.value = "";

  try {
    users.value = unwrapList(await api.get(endpoints.admin.users, {
      params: { page: 1, per_page: 15 },
    }));
  } catch (err) {
    error.value = err.response?.data?.message || "Could not load users.";
  } finally {
    loading.value = false;
  }
};

const deleteUser = async (userId) => {
  error.value = "";

  try {
    await api.delete(endpoints.admin.user(userId));
    users.value = users.value.filter((user) => user.id !== userId);
  } catch (err) {
    error.value = err.response?.data?.message || "Could not delete user.";
  }
};

onMounted(loadUsers);
</script>

<style scoped>
.card {
  display: grid;
  gap: 10px;
  padding: 18px;
}

.card-header {
  display: flex;
  justify-content: space-between;
  gap: 14px;
  align-items: flex-start;
}
</style>
