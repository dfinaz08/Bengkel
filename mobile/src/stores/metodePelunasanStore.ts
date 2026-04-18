import { create } from "zustand";

export type MetodePelunasanState = {
  metodePelunasan: string;
  setMetodePelunasan: (metodePelunasan: string) => void;
};

export const metodePelunasanStore = create<MetodePelunasanState>((set) => ({
  metodePelunasan: "kredit",
  setMetodePelunasan: (metodePelunasan) => set({ metodePelunasan }),
}));
