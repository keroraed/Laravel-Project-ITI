<template>
  <div class="auth-page">
    <header class="page-header">
      <p class="eyebrow">Welcome back</p>
      <h1>Login</h1>
      <p class="lead">Access your candidate, employer, or admin account.</p>
    </header>

    <form class="panel form-grid" @submit.prevent="handleLogin">
      <div class="field">
        <label>Email</label>
        <input v-model="email" type="email" placeholder="you@example.com" required />
      </div>

      <div class="field">
        <label>Password</label>
        <input v-model="password" type="password" required />
      </div>

      <button type="submit" :disabled="auth.loading">Login</button>
      <router-link class="button secondary" to="/register">Create Account</router-link>
    </form>

    <p v-if="auth.error" class="error">{{ auth.error }}</p>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useAuthStore } from "../../store/auth";
import { useRouter } from "vue-router";

const email = ref("");
const password = ref("");

const auth = useAuthStore();
const router = useRouter();

const handleLogin = async () => {
  try {
    await auth.login({
      email: email.value,
      password: password.value,
    });

    if (auth.user?.role === "admin") {
      router.push("/admin");
      return;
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
  max-width: 540px;
  margin: 0 auto;
}
</style>
