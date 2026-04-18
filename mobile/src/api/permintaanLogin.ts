import axiosClient from "@my-libs/axiosClient";
import type { LoginRequest } from "@my-types/login";

const permintaanLogin = async (data: LoginRequest) => {
  const response = await axiosClient.post("login", {
    email: data.email,
    password: data.password,
  });
  return response.data;
};

export default permintaanLogin;
