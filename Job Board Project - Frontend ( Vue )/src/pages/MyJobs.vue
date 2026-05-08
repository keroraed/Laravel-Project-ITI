<template>
  <div class="page">
    <header class="page-header">
      <p class="eyebrow">Employer workspace</p>
      <h1>My Jobs</h1>
      <p class="lead">Manage roles created through `/employer/jobs`.</p>
    </header>

    <div class="actions">
      <router-link class="button" to="/create-job">Create Job</router-link>
    </div>

    <div v-if="loading" class="loading">Loading your jobs...</div>
    <p v-else-if="error" class="error">{{ error }}</p>

    <div v-else-if="jobs.length === 0" class="empty-state">
      No jobs yet
    </div>

    <div v-else class="grid">
      <div v-for="job in jobs" :key="job.id" class="card">
        <div class="card-header">
          <h3>{{ job.title }}</h3>
          <span class="chip success">{{ job.status }}</span>
        </div>
        <p>{{ job.description }}</p>
        <div class="chip-list">
          <span class="chip">{{ job.work_type }}</span>
          <span class="chip warning">{{ job.location }}</span>
        </div>

        <div class="actions">
          <router-link class="button secondary" :to="`/edit-job/${job.id}`">
            Edit
          </router-link>

          <button class="danger" @click="deleteJob(job.id)">Delete</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import api, { endpoints, unwrapList } from "../services/api";

const jobs = ref([]);
const loading = ref(false);
const error = ref("");

const loadJobs = async () => {
  loading.value = true;
  error.value = "";

  try {
    jobs.value = unwrapList(await api.get(endpoints.employer.jobs, {
      params: { page: 1, per_page: 10 },
    }));
  } catch (err) {
    error.value = err.response?.data?.message || "Could not load your jobs.";
  } finally {
    loading.value = false;
  }
};

onMounted(loadJobs);

const deleteJob = async (id) => {
  try {
    await api.delete(endpoints.employer.job(id));
    jobs.value = jobs.value.filter((job) => job.id !== id);
  } catch (err) {
    error.value = err.response?.data?.message || "Could not delete job.";
  }
};
</script>

<style scoped>
.card {
  display: grid;
  gap: 14px;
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
