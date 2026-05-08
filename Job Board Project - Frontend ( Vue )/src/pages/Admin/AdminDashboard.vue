<template>
  <div class="page">
    <header class="page-header">
      <p class="eyebrow">Admin control room</p>
      <h1>System Overview</h1>
      <p class="lead">Review platform health and key metrics from `/admin/stats`.</p>
    </header>

    <AdminNav />

    <div class="actions">
      <button class="secondary" @click="loadStats" :disabled="loading">Refresh</button>
    </div>

    <div v-if="loading" class="loading">Loading stats...</div>
    <p v-else-if="error" class="error">{{ error }}</p>

    <div v-else class="grid stats-grid">
      <div v-for="entry in statEntries" :key="entry.key" class="card stat-card">
        <p class="muted">{{ entry.label }}</p>
        <h2>{{ entry.value }}</h2>
      </div>
      <p v-if="statEntries.length === 0" class="empty-state">No stats available.</p>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import api, { endpoints, unwrap } from "../../services/api";
import AdminNav from "../../components/AdminNav.vue";

const stats = ref({});
const loading = ref(false);
const error = ref("");

const formatLabel = (key) => key.replace(/_/g, " ").replace(/\b\w/g, (char) => char.toUpperCase());

const statEntries = computed(() => {
  if (!stats.value || typeof stats.value !== "object") {
    return [];
  }

  return Object.entries(stats.value).map(([key, value]) => ({
    key,
    label: formatLabel(key),
    value: typeof value === "number" ? value.toLocaleString() : String(value ?? "-")
  }));
});

const loadStats = async () => {
  loading.value = true;
  error.value = "";

  try {
    stats.value = unwrap(await api.get(endpoints.admin.stats));
  } catch (err) {
    error.value = err.response?.data?.message || "Could not load admin stats.";
  } finally {
    loading.value = false;
  }
};

onMounted(loadStats);
</script>

<style scoped>
.stats-grid {
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
}

.stat-card {
  display: grid;
  gap: 10px;
  padding: 18px;
}
</style>
