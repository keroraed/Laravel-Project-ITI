import { defineStore } from "pinia";
import { ref } from "vue";
import api, { endpoints, unwrap, unwrapList } from "../services/api";

export const useApplicationStore = defineStore("application", () => {
  const applications = ref([]);
  const loading = ref(false);
  const error = ref("");

  const loadApplications = async () => {
    loading.value = true;
    error.value = "";

    try {
      applications.value = unwrapList(await api.get(endpoints.candidate.applications, {
        params: { page: 1, per_page: 10 },
      }));
      return applications.value;
    } catch (err) {
      error.value = err.response?.data?.message || "Could not load applications.";
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const apply = async (jobId, application) => {
    loading.value = true;
    error.value = "";

    try {
      const saved = unwrap(await api.post(endpoints.candidate.apply(jobId), application));
      applications.value.unshift(saved);
      return saved;
    } catch (err) {
      error.value = err.response?.data?.message || "Could not submit application.";
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const withdraw = async (applicationId) => {
    error.value = "";

    try {
      await api.delete(endpoints.candidate.withdraw(applicationId));
      applications.value = applications.value.filter((application) => application.id !== applicationId);
    } catch (err) {
      error.value = err.response?.data?.message || "Could not withdraw application.";
      throw err;
    }
  };

  return { applications, loading, error, apply, withdraw, loadApplications };
});
