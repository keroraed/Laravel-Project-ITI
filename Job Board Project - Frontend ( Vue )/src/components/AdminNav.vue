<template>
  <div class="admin-nav">
    <router-link class="button secondary" to="/admin">Overview</router-link>
    <router-link class="button secondary" to="/admin/jobs">Jobs</router-link>
    <router-link class="button secondary" to="/admin/users">Users</router-link>
    <router-link class="button secondary" to="/admin/comments">Comments</router-link>
  </div>
</template>

<style scoped>
.admin-nav {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.admin-nav a.router-link-active {
  background: var(--color-primary);
  color: #fff;
}
</style>
