import type { User } from "@my-types/user";

export type RegisterRequest = {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
};

export type RegisterResponse = {
  token: string;
  user: User;
};
