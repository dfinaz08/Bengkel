import type { FieldValues, Path, UseFormSetError } from "react-hook-form";
import { launchImageLibrary } from "react-native-image-picker";

export const formatRupiah = (nilai: number) => {
  return nilai.toLocaleString("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0,
  });
};

export const tanganiErrorValidasi = <T extends FieldValues>(
  error: any,
  aturError: UseFormSetError<T>,
) => {
  if (error?.response?.status === 422) {
    const daftarError = error.response.data.errors;
    Object.entries(daftarError).forEach(([namaField, pesan]) => {
      aturError(namaField as Path<T>, {
        type: "server",
        message: (pesan as string[])[0],
      });
    });
  }
};

export function kapitalSetiapKata(teks: string): string {
  return teks
    .toLowerCase()
    .split(" ")
    .map((kata) => kata.charAt(0).toUpperCase() + kata.slice(1))
    .join(" ");
}

export function formatTanggalDanJamIndo(dateInput: string | Date): string {
  const date = new Date(dateInput);
  return date.toLocaleString("id-ID", {
    weekday: "long",
    year: "numeric",
    month: "long",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
}

export const pilihGambar = async () => {
  const result = await launchImageLibrary({ mediaType: "photo" });

  if (result.didCancel) return null;
  const asset = result.assets?.[0];
  return asset;
};
