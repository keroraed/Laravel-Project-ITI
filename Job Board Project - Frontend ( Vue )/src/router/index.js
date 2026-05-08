import { createRouter, createWebHistory } from 'vue-router';

import JobsList from '../pages/Jobs/JobsList.vue';
import Login from '../pages/Auth/Login.vue';
import Register from '../pages/Auth/Register.vue';
import JobDetails from '../pages/Jobs/JobDetails.vue';
import MyApplications from '../pages/MyApplications.vue';
import CreateJob from '../pages/CreateJob.vue';
import MyJobs from '../pages/MyJobs.vue';
import EditJob from '../pages/EditJob.vue';
import AdminDashboard from '../pages/Admin/AdminDashboard.vue';
import AdminJobs from '../pages/Admin/AdminJobs.vue';
import AdminUsers from '../pages/Admin/AdminUsers.vue';
import AdminComments from '../pages/Admin/AdminComments.vue';


const routes = [
  { path: '/', component: JobsList },

  { path: '/login', component: Login },
  { path: '/register', component: Register },

  { path: '/jobs/:id', component: JobDetails },

  { path: '/create-job', component: CreateJob, meta: { requiresAuth: true, role: 'employer' } },
  { path: '/my-jobs', component: MyJobs, meta: { requiresAuth: true, role: 'employer' } },
  { path: '/my-applications', component: MyApplications, meta: { requiresAuth: true, role: 'candidate' } },
  { path: '/edit-job/:id', component: EditJob, meta: { requiresAuth: true, role: 'employer' } },

  { path: '/admin', component: AdminDashboard, meta: { requiresAuth: true, role: 'admin' } },
  { path: '/admin/jobs', component: AdminJobs, meta: { requiresAuth: true, role: 'admin' } },
  { path: '/admin/users', component: AdminUsers, meta: { requiresAuth: true, role: 'admin' } },
  { path: '/admin/comments', component: AdminComments, meta: { requiresAuth: true, role: 'admin' } },
];


const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to) => {
  const user = JSON.parse(localStorage.getItem('user') || 'null');
  const token = localStorage.getItem('token');

  if (to.meta.requiresAuth && !token) {
    return '/login';
  }

  if (to.meta.role && user?.role !== to.meta.role) {
    return '/';
  }

  return true;
});

export default router;
