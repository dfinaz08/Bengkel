import type { Blok } from "@my-types/blok";
import type { Tipe } from "@my-types/tipe";

export type Unit = {
  id: number;
  nama: string;
  foto: string;
  status: string;
  tipe: Pick<Tipe, "nama" | "ringkasan" | "harga">;
  blok: Pick<Blok, "id" | "nama">;
};
