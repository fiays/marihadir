import { defineStore } from 'pinia';
import api from '../utils/axios';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null as any,
    token: localStorage.getItem('auth_token') || null,
    isLoading: false,
  }),
  getters: {
    isAuthenticated: (state) => !!state.token,
  },
  actions: {
    async register(data: any) {
      this.isLoading = true;
      try {
        const response = await api.post('/register', data);
        this.token = response.data.token;
        this.user = response.data.user;
        localStorage.setItem('auth_token', this.token as string);
        return response.data;
      } finally {
        this.isLoading = false;
      }
    },
    async login(data: any) {
      this.isLoading = true;
      try {
        const response = await api.post('/login', data);
        this.token = response.data.token;
        this.user = response.data.user;
        localStorage.setItem('auth_token', this.token as string);
        return response.data;
      } finally {
        this.isLoading = false;
      }
    },
    async logout() {
      try {
        await api.post('/logout');
      } finally {
        this.token = null;
        this.user = null;
        localStorage.removeItem('auth_token');
      }
    },
    async fetchUser() {
      if (!this.token) return;
      try {
        const response = await api.get('/user');
        this.user = response.data;
      } catch (error) {
        this.logout();
      }
    },
  },
});
