<template>
  <div class="page">
    <header class="page-header">
      <p class="eyebrow">Job details</p>
      <h1>{{ job.title || "Opening" }}</h1>
      <p v-if="job.location" class="lead">{{ job.location }}</p>
    </header>

    <div v-if="loading" class="loading">Loading job...</div>
    <p v-else-if="error" class="error">{{ error }}</p>

    <div v-else class="two-column">
      <main class="panel job-body">
        <div class="chip-list">
          <span v-if="job.work_type" class="chip">{{ job.work_type }}</span>
          <span v-if="job.experience_level" class="chip warning">{{ job.experience_level }}</span>
          <span v-if="job.status" class="chip success">{{ job.status }}</span>
        </div>

        <section>
          <h2>About the role</h2>
          <p>{{ job.description }}</p>
        </section>

        <section v-if="job.responsibilities">
          <h3>Responsibilities</h3>
          <p>{{ job.responsibilities }}</p>
        </section>

        <section v-if="job.requirements">
          <h3>Requirements</h3>
          <p>{{ job.requirements }}</p>
        </section>

        <section v-if="job.benefits">
          <h3>Benefits</h3>
          <p>{{ job.benefits }}</p>
        </section>

        <section class="comments">
          <h3>Comments</h3>

          <form v-if="auth.user" @submit.prevent="postComment" class="form-grid comment-form">
            <textarea v-model="commentBody" placeholder="Write a comment"></textarea>
            <button type="submit">Post Comment</button>
          </form>

          <div v-if="comments.length === 0" class="empty-state">No comments yet.</div>
          <div v-for="comment in comments" :key="comment.id" class="comment">
            <p>{{ comment.body }}</p>
            <button v-if="auth.user?.id === comment.user_id" class="danger" @click="deleteComment(comment.id)">
              Delete
            </button>
          </div>
        </section>
      </main>

      <aside class="panel apply-panel">
        <h3>Apply for this job</h3>
        <p class="muted">{{ salaryLabel }}</p>
        <p v-if="job.application_deadline" class="muted">
          Deadline: {{ job.application_deadline }}
        </p>

        <div v-if="job.category" class="chip-list">
          <span class="chip">{{ job.category.name }}</span>
        </div>

        <div v-if="job.technologies?.length" class="chip-list">
          <span v-for="technology in job.technologies" :key="technology.id" class="chip">
            {{ technology.name }}
          </span>
        </div>

        <button v-if="auth.user?.role === 'candidate'" @click="showForm = !showForm">
          {{ showForm ? "Close Form" : "Apply Now" }}
        </button>
        <router-link v-else-if="!auth.user" class="button" to="/login">
          Login to Apply
        </router-link>
        <p v-else class="muted">Employer accounts cannot apply for jobs.</p>

        <form v-if="showForm" class="form-grid" @submit.prevent="submitApplication">
          <div class="field">
            <label>Contact Email</label>
            <input v-model="contactEmail" type="email" required />
          </div>

          <div class="field">
            <label>Contact Phone</label>
            <input v-model="contactPhone" />
          </div>

          <div class="field">
            <label>Resume Path</label>
            <input v-model="resumePath" placeholder="/resumes/my-resume.pdf" />
          </div>

          <div class="field">
            <label>Cover Letter</label>
            <textarea v-model="coverLetter"></textarea>
          </div>

          <button type="submit" :disabled="appStore.loading">Submit Application</button>
        </form>

        <p v-if="message" class="success">{{ message }}</p>
      </aside>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import api, { endpoints, unwrap, unwrapList } from "../../services/api";
import { useApplicationStore } from "../../store/application";
import { useAuthStore } from "../../store/auth";

const route = useRoute();

const job = ref({});
const loading = ref(true);
const error = ref("");
const message = ref("");

const showForm = ref(false);
const contactEmail = ref("");
const contactPhone = ref("");
const resumePath = ref("");
const coverLetter = ref("");
const comments = ref([]);
const commentBody = ref("");

const appStore = useApplicationStore();
const auth = useAuthStore();

const salaryLabel = computed(() => {
  const currency = job.value.salary_currency || "USD";

  if (job.value.salary_min && job.value.salary_max) {
    return `${currency} ${job.value.salary_min.toLocaleString()} - ${job.value.salary_max.toLocaleString()}`;
  }

  if (job.value.salary_min) {
    return `From ${currency} ${job.value.salary_min.toLocaleString()}`;
  }

  return "Salary not listed";
});

const loadComments = async (jobId) => {
  if (!auth.user || !jobId) return;

  try {
    comments.value = unwrapList(await api.get(endpoints.jobs.comments(jobId), {
      params: { page: 1, per_page: 10 },
    }));
  } catch (err) {
    console.warn("Could not load comments", err);
  }
};

onMounted(async () => {
  try {
    job.value = unwrap(await api.get(endpoints.jobs.show(route.params.id)));

    if (auth.user?.email) {
      contactEmail.value = auth.user.email;
    }

    await loadComments(job.value.id);
  } catch (err) {
    error.value = err.response?.data?.message || "Could not load job.";
  } finally {
    loading.value = false;
  }
});

const submitApplication = async () => {
  try {
    await appStore.apply(job.value.id, {
      resume_path: resumePath.value || undefined,
      cover_letter: coverLetter.value || undefined,
      contact_email: contactEmail.value,
      contact_phone: contactPhone.value || undefined,
    });

    showForm.value = false;
    message.value = "Application submitted.";
  } catch {
    error.value = appStore.error;
  }
};

const postComment = async () => {
  if (!commentBody.value.trim()) return;

  try {
    const comment = unwrap(await api.post(endpoints.jobs.comments(job.value.id), {
      body: commentBody.value.trim(),
    }));

    comments.value.unshift(comment);
    commentBody.value = "";
  } catch (err) {
    error.value = err.response?.data?.message || "Could not post comment.";
  }
};

const deleteComment = async (commentId) => {
  try {
    await api.delete(endpoints.comments.delete(commentId));
    comments.value = comments.value.filter((comment) => comment.id !== commentId);
  } catch (err) {
    error.value = err.response?.data?.message || "Could not delete comment.";
  }
};
</script>

<style scoped>
.job-body,
.apply-panel {
  display: grid;
  gap: 22px;
}

.job-body p {
  color: var(--color-muted);
}

.comments {
  display: grid;
  gap: 14px;
}

.comment {
  display: grid;
  gap: 10px;
  border-top: 1px solid var(--color-border);
  padding: 14px 0 0;
}

.apply-panel {
  position: sticky;
  top: 22px;
}
</style>
