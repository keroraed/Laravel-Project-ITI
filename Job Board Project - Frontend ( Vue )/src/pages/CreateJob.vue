<template>
  <div class="page">
    <header class="page-header">
      <p class="eyebrow">Employer workspace</p>
      <h1>Create Job</h1>
      <p class="lead">Publish a role with the fields required by the employer job endpoint.</p>
    </header>

    <form class="panel form-grid" @submit.prevent="createJob">
      <div class="field">
        <label>Job Title</label>
        <input v-model="form.title" required />
      </div>

      <div class="field">
        <label>Description</label>
        <textarea v-model="form.description" required></textarea>
      </div>

      <div class="form-row">
        <div class="field">
          <label>Category</label>
          <select v-model="form.category_id" required>
            <option value="" disabled>Select Category</option>
            <option v-for="category in categories" :key="category.id" :value="category.id">
              {{ category.name }}
            </option>
          </select>
        </div>

        <div class="field">
          <label>Location</label>
          <input v-model="form.location" required />
        </div>
      </div>

      <div class="form-row">
        <div class="field">
          <label>Work Type</label>
          <select v-model="form.work_type" required>
            <option value="remote">Remote</option>
            <option value="onsite">Onsite</option>
            <option value="hybrid">Hybrid</option>
          </select>
        </div>

        <div class="field">
          <label>Experience Level</label>
          <select v-model="form.experience_level" required>
            <option value="junior">Junior</option>
            <option value="mid">Mid</option>
            <option value="senior">Senior</option>
            <option value="lead">Lead</option>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="field">
          <label>Salary Min</label>
          <input v-model.number="form.salary_min" type="number" min="0" />
        </div>
        <div class="field">
          <label>Salary Max</label>
          <input v-model.number="form.salary_max" type="number" min="0" />
        </div>
      </div>

      <div class="form-row">
        <div class="field">
          <label>Currency</label>
          <input v-model="form.salary_currency" maxlength="3" />
        </div>
        <div class="field">
          <label>Application Deadline</label>
          <input v-model="form.application_deadline" type="date" />
        </div>
      </div>

      <div class="field">
        <label>Technologies</label>
        <select v-model="form.technology_ids" multiple>
          <option v-for="technology in technologies" :key="technology.id" :value="technology.id">
            {{ technology.name }}
          </option>
        </select>
      </div>

      <div class="field">
        <label>Responsibilities</label>
        <textarea v-model="form.responsibilities"></textarea>
      </div>

      <div class="field">
        <label>Requirements</label>
        <textarea v-model="form.requirements"></textarea>
      </div>

      <div class="field">
        <label>Benefits</label>
        <textarea v-model="form.benefits"></textarea>
      </div>

      <button type="submit" :disabled="loading">Create</button>
    </form>

    <p v-if="error" class="error">{{ error }}</p>
    <p v-if="message" class="success">{{ message }}</p>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from "vue";
import { useRouter } from "vue-router";
import api, { endpoints, unwrap } from "../services/api";

const router = useRouter();

const categories = ref([]);
const technologies = ref([]);
const loading = ref(false);
const error = ref("");
const message = ref("");

const form = reactive({
  title: "",
  description: "",
  responsibilities: "",
  requirements: "",
  benefits: "",
  category_id: "",
  location: "",
  work_type: "remote",
  experience_level: "mid",
  salary_min: null,
  salary_max: null,
  salary_currency: "USD",
  application_deadline: "",
  technology_ids: [],
});

onMounted(async () => {
  try {
    categories.value = unwrap(await api.get(endpoints.jobs.categories));
    technologies.value = unwrap(await api.get(endpoints.jobs.technologies));
  } catch (err) {
    error.value = err.response?.data?.message || "Could not load job options.";
  }
});

const createJob = async () => {
  loading.value = true;
  error.value = "";
  message.value = "";

  try {
    const job = unwrap(await api.post(endpoints.employer.jobs, {
      ...form,
      category_id: Number(form.category_id),
      salary_min: form.salary_min ?? undefined,
      salary_max: form.salary_max ?? undefined,
      application_deadline: form.application_deadline || undefined,
      technology_ids: form.technology_ids.map(Number),
    }));

    message.value = "Job created.";
    router.push(`/edit-job/${job.id}`);
  } catch (err) {
    error.value = err.response?.data?.message || "Could not create job.";
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
.panel {
  max-width: 820px;
}
</style>
