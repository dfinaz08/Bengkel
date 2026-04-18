import { blokStore } from "@my-stores/blokStore";
import type { Unit } from "@my-types/unit";

const useDaftarUnitTersaring = (daftarUnitPenuh: Unit[] = []) => {
  const idBlokTerpilih = blokStore.getState().idBlokTerpilih;

  if (!daftarUnitPenuh) return [];

  console.log(
    idBlokTerpilih === null
      ? daftarUnitPenuh
      : daftarUnitPenuh.filter((unit) => unit.blok.id === idBlokTerpilih),
  );
};

export default useDaftarUnitTersaring;
