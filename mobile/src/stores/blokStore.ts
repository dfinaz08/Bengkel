import secureStoreStorage from "@my-libs/secureStoreStorage";
import { create } from "zustand";
import { createJSONStorage, persist } from "zustand/middleware";

export type BlokState = {
  idBlokTerpilih: number | "semua";
  aturBlok: (idBlok: number | "semua") => void;
};

export const blokStore = create(
  persist<BlokState>(
    (set) => ({
      idBlokTerpilih: "semua",
      aturBlok: (idBlok) => set({ idBlokTerpilih: idBlok }),
    }),
    {
      name: "blok-store",
      storage: createJSONStorage(() => secureStoreStorage),
    },
  ),
);
