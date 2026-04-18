import { authStore } from "@my-stores/authStore";
import axios from "axios";

const axiosClient = axios.create({
  baseURL: "http://192.168.xx.xxx:8000/api/v1", // Ip server untuk perangkat fisik
  // baseURL: "http://localhost:8000/api/v1", // Untuk perangkat lokal
  // baseURL: "http://127.0.0.1:8000/api/v1", // Untuk emulator
  timeout: 5000,
});

axiosClient.interceptors.request.use(
  async (config) => {
    const token = authStore.getState().token;
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    console.error("AXIOS ERROR:", error.message);
    return Promise.reject(error);
  },
);

axiosClient.interceptors.response.use(
  (response) => response,
  (error) => {
    console.error("AXIOS RESPONSE ERROR:", error.message);
    console.log("DETAIL:", error.toJSON?.() || error);
    return Promise.reject(error);
  },
);

export default axiosClient;
