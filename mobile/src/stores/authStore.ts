import secureStoreStorage from "@my-libs/secureStoreStorage";
import type { User } from "@my-types/user";
import { create } from "zustand";
import { createJSONStorage, persist } from "zustand/middleware";

export type AuthState = {
  token: string | null;
  user: User | null;
  isLoggedin: boolean;
  buatSesi: (token: string, user: User) => void;
  hapusSesi: () => void;
  setUser: (user: User) => void;
};

export const authStore = create(
  persist<AuthState>(
    (set) => ({
      token: null,
      user: null,
      isLoggedin: false,
      buatSesi: (token, user) => set({ token, user, isLoggedin: true }),
      hapusSesi: () => set({ token: null, user: null, isLoggedin: false }),
      setUser: (user) => set({ user }),
    }),
    {
      name: "auth-store",
      storage: createJSONStorage(() => secureStoreStorage),
    },
  ),
);
