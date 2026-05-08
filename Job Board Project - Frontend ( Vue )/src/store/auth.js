import { defineStore } from "pinia";
import { ref } from "vue";
import api, { endpoints, unwrap } from "../services/api";

export const useAuthStore = defineStore("auth", () => {
  const user = ref(null);
  const token = ref(localStorage.getItem("token"));
  const loading = ref(false);
  const error = ref("");

  const saveSession = (session) => {
    user.value = session.user;
    token.value = session.token;
    localStorage.setItem("user", JSON.stringify(session.user));
    localStorage.setItem("token", session.token);
  };

  const login = async (credentials) => {
    loading.value = true;
    error.value = "";

    try {
      const session = unwrap(await api.post(endpoints.auth.login, credentials));
      saveSession(session);
      return session;
    } catch (err) {
      error.value = err.response?.data?.message || "Login failed.";
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const registerCandidate = async (payload) => {
    loading.value = true;
    error.value = "";

    try {
      const session = unwrap(await api.post(endpoints.auth.registerCandidate, payload));
      saveSession(session);
      return session;
    } catch (err) {
      error.value = err.response?.data?.message || "Registration failed.";
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const registerEmployer = async (payload) => {
    loading.value = true;
    error.value = "";

    try {
      const session = unwrap(await api.post(endpoints.auth.registerEmployer, payload));
      saveSession(session);
      return session;
    } catch (err) {
      error.value = err.response?.data?.message || "Registration failed.";
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const logout = async () => {
    if (token.value) {
      try {
        await api.post(endpoints.auth.logout);
      } catch (err) {
        console.warn("Logout request failed", err);
      }
    }

    user.value = null;
    token.value = null;
    localStorage.removeItem("user");
    localStorage.removeItem("token");
  };

  const loadUser = () => {
    const saved = localStorage.getItem("user");
    token.value = localStorage.getItem("token");

    if (saved) {
      user.value = JSON.parse(saved);
    }
  };

  const fetchMe = async () => {
    if (!token.value) return null;

    const currentUser = unwrap(await api.get(endpoints.auth.me));
    user.value = currentUser;
    localStorage.setItem("user", JSON.stringify(currentUser));
    return currentUser;
  };

  return {
    user,
    token,
    loading,
    error,
    login,
    registerCandidate,
    registerEmployer,
    logout,
    loadUser,
    fetchMe,
  };
});
