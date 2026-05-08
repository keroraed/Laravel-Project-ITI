<template>
  <nav class="navbar">
    <router-link to="/" class="brand">
      <span class="brand-mark">JB</span>
      <span>Job Board</span>
    </router-link>

    <div class="links">
      <router-link to="/">Jobs</router-link>

      <!-- if not registered -->
      <template v-if="!auth.user">
        <router-link to="/login">Login</router-link>
        <router-link to="/register">Register</router-link>
      </template>

      <!-- if registered -->
      <template v-else>
        <template v-if="auth.user.role === 'employer'">
          <router-link to="/create-job">Create Job</router-link>
          <router-link to="/my-jobs">My Jobs</router-link>
        </template>

        <router-link v-if="auth.user.role === 'candidate'" to="/my-applications">
          My Applications
        </router-link>

        <router-link v-if="auth.user.role === 'admin'" to="/admin">
          Admin
        </router-link>

        <span>
          {{ auth.user.name || auth.user.email }}
        </span>

        <button class="secondary" @click="logout">Logout</button>
      </template>
    </div>
  </nav>
</template>

<script setup>
import { useAuthStore } from "../store/auth";
import { useRouter } from "vue-router";

const auth = useAuthStore();
const router = useRouter();

const logout = async () => {
  await auth.logout();
  router.push("/");
};
</script>

<style scoped>
.navbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 18px;
  margin-bottom: 34px;
  padding: 12px;
  border: 1px solid rgba(217, 226, 229, 0.86);
  border-radius: var(--radius);
  background: rgba(255, 255, 255, 0.86);
  box-shadow: var(--shadow-soft);
  backdrop-filter: blur(14px);
}

.brand {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  color: var(--color-text);
  font-size: 1rem;
  font-weight: 860;
  text-decoration: none;
}

.brand-mark {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 38px;
  height: 38px;
  border-radius: var(--radius);
  background: var(--color-primary);
  color: #fff;
  font-size: 0.9rem;
  font-weight: 900;
}

.links {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: flex-end;
  gap: 6px;
}

.links a {
  border-radius: var(--radius);
  color: var(--color-muted);
  padding: 9px 11px;
  text-decoration: none;
  font-weight: 760;
}

.links a.router-link-active {
  background: var(--color-surface-muted);
  color: var(--color-primary-dark);
}

.links span {
  color: var(--color-muted);
  font-weight: 700;
  padding: 0 6px;
}

button {
  min-height: 38px;
  padding-inline: 12px;
}

@media (max-width: 720px) {
  .navbar {
    align-items: flex-start;
    flex-direction: column;
  }

  .links {
    justify-content: flex-start;
  }
}
</style>
