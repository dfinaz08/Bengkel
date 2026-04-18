import { deleteItemAsync, getItemAsync, setItemAsync } from "expo-secure-store";
import type { StateStorage } from "zustand/middleware";

const secureStoreStorage: StateStorage = {
  getItem: async (name) => {
    const value = await getItemAsync(name);
    return value ?? null;
  },
  setItem: async (name, value) => {
    await setItemAsync(name, value);
  },
  removeItem: async (name) => {
    await deleteItemAsync(name);
  },
};

export default secureStoreStorage;
