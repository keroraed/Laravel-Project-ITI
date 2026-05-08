<template>
  <div class="page">
    <header class="page-header">
      <p class="eyebrow">Candidate workspace</p>
      <h1>My Applications</h1>
      <p class="lead">Track applications submitted through `/candidate/applications`.</p>
    </header>

    <div v-if="appStore.loading" class="loading">Loading applications...</div>
    <p v-else-if="appStore.error" class="error">{{ appStore.error }}</p>

    <div v-else-if="appStore.applications.length === 0" class="empty-state">
      No applications yet
    </div>

    <div v-else class="grid">
      <div
        v-for="app in appStore.applications"
        :key="app.id"
        class="card"
      >
        <div class="card-header">
          <h3>{{ app.job?.title || `Job ID: ${app.job_id}` }}</h3>
          <span class="chip warning">{{ app.status }}</span>
        </div>
        <p>{{ app.contact_email }}</p>
        <p v-if="app.contact_phone">{{ app.contact_phone }}</p>
        <button class="danger" @click="withdraw(app.id)">Withdraw</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useApplicationStore } from "../store/application";
import { onMounted } from "vue";

const appStore = useApplicationStore();

onMounted(() => {
  appStore.loadApplications().catch(() => {});
});

const withdraw = async (applicationId) => {
  try {
    await appStore.withdraw(applicationId);
  } catch {
    // The store exposes the backend message through appStore.error.
  }
};
</script>

<style scoped>
.card {
  display: grid;
  gap: 12px;
  padding: 18px;
}

.card p {
  color: var(--color-muted);
}

.card-header {
  display: flex;
  justify-content: space-between;
  gap: 14px;
  align-items: flex-start;
}
</style>
