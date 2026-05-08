<template>
  <div class="auth-page">
    <header class="page-header">
      <p class="eyebrow">Create account</p>
      <h1>Register</h1>
      <p class="lead">Choose the account type that matches the workflow you need.</p>
    </header>

    <form class="panel form-grid" @submit.prevent="handleRegister">
      <div class="field">
        <label>Account Type</label>
        <select v-model="role">
          <option value="candidate">Candidate</option>
          <option value="employer">Employer</option>
        </select>
      </div>

      <div class="form-row">
        <div class="field">
          <label>Name</label>
          <input v-model="name" required />
        </div>
        <div class="field">
          <label>Email</label>
          <input v-model="email" type="email" required />
        </div>
      </div>

      <div class="form-row">
        <div class="field">
          <label>Password</label>
          <input v-model="password" type="password" required />
        </div>
        <div class="field">
          <label>Confirm Password</label>
          <input v-model="passwordConfirmation" type="password" required />
        </div>
      </div>

      <template v-if="role === 'candidate'">
        <div class="form-row">
          <div class="field">
            <label>Headline</label>
            <input v-model="headline" placeholder="Senior Backend Engineer" />
          </div>
          <div class="field">
            <label>Phone</label>
            <input v-model="phone" />
          </div>
        </div>
      </template>

      <template v-else>
        <div class="field">
          <label>Company Name</label>
          <input v-model="companyName" required />
        </div>
        <div class="form-row">
          <div class="field">
            <label>Website</label>
            <input v-model="website" placeholder="https://example.com" />
          </div>
          <div class="field">
            <label>Industry</label>
            <input v-model="industry" />
          </div>
        </div>
        <div class="field">
          <label>Location</label>
          <input v-model="location" />
        </div>
      </template>

      <button type="submit" :disabled="auth.loading">Register</button>
    </form>

    <p v-if="auth.error" class="error">{{ auth.error }}</p>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useAuthStore } from "../../store/auth";
import { useRouter } from "vue-router";

const name = ref("");
const email = ref("");
const password = ref("");
const passwordConfirmation = ref("");
const role = ref("candidate");
const headline = ref("");
const phone = ref("");
const companyName = ref("");
const website = ref("");
const industry = ref("");
const location = ref("");

const auth = useAuthStore();
const router = useRouter();

const handleRegister = async () => {
  const basePayload = {
    name: name.value,
    email: email.value,
    password: password.value,
    password_confirmation: passwordConfirmation.value,
  };

  try {
    if (role.value === "employer") {
      await auth.registerEmployer({
        ...basePayload,
        company_name: companyName.value,
        website: website.value || undefined,
        industry: industry.value || undefined,
        location: location.value || undefined,
      });
    } else {
      await auth.registerCandidate({
        ...basePayload,
        headline: headline.value || undefined,
        phone: phone.value || undefined,
      });
    }

    router.push("/");
  } catch {
    // The store exposes the backend message through auth.error.
  }
};
</script>

<style scoped>
.auth-page {
  display: grid;
  gap: 22px;
  max-width: 720px;
  margin: 0 auto;
}
</style>
