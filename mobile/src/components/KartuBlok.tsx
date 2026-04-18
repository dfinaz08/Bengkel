import { blokStore } from "@my-stores/blokStore";
import type { Blok } from "@my-types/blok";
import { Text, TouchableOpacity } from "react-native";

type KartuBlokProps = {
  blok: Blok;
};

const KartuBlok = ({ blok }: KartuBlokProps) => {
  const { idBlokTerpilih, aturBlok } = blokStore();

  return (
    <TouchableOpacity
      className={`rounded-full border  px-4 py-2 ${blok.id === idBlokTerpilih ? "border-blue-400 bg-blue-600" : "border-neutral-200 bg-white"}`}
      onPress={() => aturBlok(blok.id)}
    >
      <Text
        className={`${blok.id === idBlokTerpilih && "font-bold text-neutral-50"}`}
      >
        {blok.nama}
      </Text>
    </TouchableOpacity>
  );
};

export default KartuBlok;
