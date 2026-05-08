<template>
  <Navbar />
  <router-view />
</template>

<script setup>
import Navbar from "./components/Navbar.vue";
import { useAuthStore } from "./store/auth";

const auth = useAuthStore();

auth.loadUser();
</script>
