<template>
  <div class="page">
    <header class="page-header">
      <p class="eyebrow">Career marketplace</p>
      <h1>Find your next role</h1>
      <p class="lead">
        Browse approved openings, filter by work style, and apply directly through the Laravel API.
      </p>
    </header>

    <form class="toolbar" @submit.prevent="loadJobs">
      <input v-model="search" placeholder="Search jobs..." />
      <select v-model="workType">
        <option value="">Any work type</option>
        <option value="remote">Remote</option>
        <option value="onsite">Onsite</option>
        <option value="hybrid">Hybrid</option>
      </select>
      <button type="submit">Search</button>
    </form>

    <div v-if="loading" class="loading">Loading jobs...</div>
    <p v-else-if="error" class="error">{{ error }}</p>

    <div v-else class="jobs-grid">
      <JobCard
        v-for="job in jobs"
        :key="job.id"
        :job="job"
      />
      <p v-if="jobs.length === 0" class="empty-state">No jobs found.</p>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import api, { endpoints, unwrapList } from "../../services/api";
import JobCard from "../../components/JobCard.vue";

const jobs = ref([]);
const loading = ref(false);
const error = ref("");
const search = ref("");
const workType = ref("");

const loadJobs = async () => {
  loading.value = true;
  error.value = "";

  try {
    const hasSearch = search.value.trim() || workType.value;
    const endpoint = hasSearch ? endpoints.jobs.search : endpoints.jobs.list;
    const params = {
      page: 1,
      per_page: 15,
      q: search.value.trim() || undefined,
      work_type: workType.value || undefined,
    };

    jobs.value = unwrapList(await api.get(endpoint, { params }));
  } catch (err) {
    error.value = err.response?.data?.message || "Could not load jobs.";
  } finally {
    loading.value = false;
  }
};

onMounted(loadJobs);
</script>

<style scoped>
.jobs-grid {
  display: grid;
  gap: 14px;
}
</style>
