<template>
  <div class="job-card">
    <div class="job-main">
      <div>
        <p class="company">{{ job.employer?.name || job.employer?.company_name || "Hiring Team" }}</p>
        <h3>{{ job.title }}</h3>
      </div>

      <span v-if="job.status" class="chip success">{{ job.status }}</span>
    </div>

    <p class="description">{{ job.description }}</p>

    <div class="chip-list">
      <span v-if="job.location" class="chip">{{ job.location }}</span>
      <span v-if="job.work_type" class="chip">{{ job.work_type }}</span>
      <span v-if="job.experience_level" class="chip warning">{{ job.experience_level }}</span>
    </div>

    <div class="card-footer">
      <span class="salary">{{ salaryLabel }}</span>
      <router-link class="button secondary" :to="`/jobs/${job.slug || job.id}`">
        View Details
      </router-link>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  job: Object,
});

const salaryLabel = computed(() => {
  const currency = props.job?.salary_currency || "USD";

  if (props.job?.salary_min && props.job?.salary_max) {
    return `${currency} ${props.job.salary_min.toLocaleString()} - ${props.job.salary_max.toLocaleString()}`;
  }

  if (props.job?.salary_min) {
    return `From ${currency} ${props.job.salary_min.toLocaleString()}`;
  }

  return "Salary not listed";
});
</script>

<style scoped>
.job-card {
  display: grid;
  gap: 14px;
  padding: 18px;
  transition:
    border-color 0.18s ease,
    transform 0.18s ease,
    box-shadow 0.18s ease;
}

.job-card:hover {
  border-color: rgba(36, 107, 112, 0.36);
  box-shadow: 0 22px 52px rgba(22, 36, 45, 0.12);
  transform: translateY(-2px);
}

.job-main,
.card-footer {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
}

.company,
.salary {
  color: var(--color-muted);
  font-size: 0.88rem;
  font-weight: 760;
}

.description {
  color: var(--color-muted);
}

.button {
  white-space: nowrap;
}

@media (max-width: 620px) {
  .job-main,
  .card-footer {
    align-items: stretch;
    flex-direction: column;
  }

  .button {
    width: 100%;
  }
}
</style>
