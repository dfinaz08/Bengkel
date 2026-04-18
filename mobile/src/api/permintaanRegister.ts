import axiosClient from "@my-libs/axiosClient";
import type { RegisterRequest } from "@my-types/register";

const permintaanRegister = async (data: RegisterRequest) => {
  const response = await axiosClient.post("register", {
    name: data.name,
    email: data.email,
    password: data.password,
    password_confirmation: data.password_confirmation,
  });
  return response.data;
};

export default permintaanRegister;
