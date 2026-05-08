import axios from "axios";

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || "http://127.0.0.1:8000/api/v1",
  headers: {
    Accept: "application/json",
    "Content-Type": "application/json",
  },
});

api.interceptors.request.use((config) => {
  const token = localStorage.getItem("token");

  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }

  return config;
});

export const unwrap = (response) => response.data?.data ?? response.data;

export const unwrapList = (response) => {
  const data = unwrap(response);

  if (Array.isArray(data)) {
    return data;
  }

  return data?.data ?? [];
};

export const endpoints = {
  auth: {
    login: "/auth/login",
    logout: "/auth/logout",
    me: "/auth/me",
    refresh: "/auth/refresh",
    registerCandidate: "/auth/register/candidate",
    registerEmployer: "/auth/register/employer",
  },
  jobs: {
    list: "/jobs",
    search: "/jobs/search",
    show: (slug) => `/jobs/${slug}`,
    categories: "/categories",
    technologies: "/technologies",
    comments: (jobId) => `/jobs/${jobId}/comments`,
  },
  candidate: {
    profile: "/candidate/profile",
    resume: "/candidate/profile/resume",
    applications: "/candidate/applications",
    apply: (jobId) => `/candidate/applications/${jobId}`,
    withdraw: (applicationId) => `/candidate/applications/${applicationId}`,
    notifications: "/candidate/notifications",
  },
  employer: {
    profile: "/employer/profile",
    logo: "/employer/profile/logo",
    jobs: "/employer/jobs",
    job: (jobId) => `/employer/jobs/${jobId}`,
    jobApplications: (jobId) => `/employer/jobs/${jobId}/applications`,
    application: (applicationId) => `/employer/applications/${applicationId}`,
    analytics: "/employer/analytics",
    jobAnalytics: (jobId) => `/employer/analytics/${jobId}`,
    payment: (applicationId) => `/employer/payments/${applicationId}`,
  },
  admin: {
    jobs: "/admin/jobs",
    approveJob: (jobId) => `/admin/jobs/${jobId}/approve`,
    rejectJob: (jobId) => `/admin/jobs/${jobId}/reject`,
    users: "/admin/users",
    user: (userId) => `/admin/users/${userId}`,
    comments: "/admin/comments",
    comment: (commentId) => `/admin/comments/${commentId}`,
    stats: "/admin/stats",
  },
  comments: {
    delete: (commentId) => `/comments/${commentId}`,
  },
};

export default api;
