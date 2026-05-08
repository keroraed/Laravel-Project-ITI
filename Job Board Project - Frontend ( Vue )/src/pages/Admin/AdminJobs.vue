<template>
  <div class="page">
    <header class="page-header">
      <p class="eyebrow">Admin workspace</p>
      <h1>Jobs Review</h1>
      <p class="lead">Approve or reject listings from `/admin/jobs`.</p>
    </header>

    <AdminNav />

    <form class="toolbar" @submit.prevent="loadJobs">
      <input v-model="search" placeholder="Filter by title or employer..." />
      <select v-model="status">
        <option value="">All statuses</option>
        <option value="pending">Pending</option>
        <option value="approved">Approved</option>
        <option value="rejected">Rejected</option>
      </select>
      <button type="submit">Filter</button>
    </form>

    <div v-if="loading" class="loading">Loading jobs...</div>
    <p v-else-if="error" class="error">{{ error }}</p>

    <div v-else class="grid">
      <div v-for="job in filteredJobs" :key="job.id" class="card">
        <div class="card-header">
          <h3>{{ job.title }}</h3>
          <span class="chip" :class="statusChip(job.status)">{{ job.status }}</span>
        </div>
        <p class="muted">{{ job.employer?.name || job.employer?.company_name || "Employer" }}</p>
        <p class="muted" v-if="job.location">{{ job.location }}</p>

        <div class="chip-list">
          <span v-if="job.work_type" class="chip">{{ job.work_type }}</span>
          <span v-if="job.experience_level" class="chip warning">{{ job.experience_level }}</span>
        </div>

        <div class="actions">
          <button
            class="secondary"
            v-if="job.status !== 'approved'"
            @click="approve(job.id)"
          >
            Approve
          </button>
          <button
            class="danger"
            v-if="job.status !== 'rejected'"
            @click="reject(job.id)"
          >
            Reject
          </button>
        </div>
      </div>
      <p v-if="filteredJobs.length === 0" class="empty-state">No jobs found.</p>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import api, { endpoints, unwrapList } from "../../services/api";
import AdminNav from "../../components/AdminNav.vue";

const jobs = ref([]);
const loading = ref(false);
const error = ref("");
const status = ref("pending");
const search = ref("");

const loadJobs = async () => {
  loading.value = true;
  error.value = "";

  try {
    jobs.value = unwrapList(await api.get(endpoints.admin.jobs, {
      params: {
        page: 1,
        per_page: 15,
        status: status.value || undefined,
      },
    }));
  } catch (err) {
    error.value = err.response?.data?.message || "Could not load jobs.";
  } finally {
    loading.value = false;
  }
};

const filteredJobs = computed(() => {
  const term = search.value.trim().toLowerCase();

  if (!term) {
    return jobs.value;
  }

  return jobs.value.filter((job) => {
    const title = job.title?.toLowerCase() || "";
    const employer = (job.employer?.name || job.employer?.company_name || "").toLowerCase();
    return title.includes(term) || employer.includes(term);
  });
});

const approve = async (jobId) => {
  error.value = "";

  try {
    await api.put(endpoints.admin.approveJob(jobId));
    await loadJobs();
  } catch (err) {
    error.value = err.response?.data?.message || "Could not approve job.";
  }
};

const reject = async (jobId) => {
  error.value = "";

  try {
    await api.put(endpoints.admin.rejectJob(jobId));
    await loadJobs();
  } catch (err) {
    error.value = err.response?.data?.message || "Could not reject job.";
  }
};

const statusChip = (value) => {
  if (value === "approved") return "success";
  if (value === "rejected") return "warning";
  return "";
};

onMounted(loadJobs);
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
</style>
