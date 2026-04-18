import ModalFasilitas from "@/src/components/ModalFasilitas";
import type { Fasilitas } from "@my-types/fasilitas";
import { useState } from "react";
import { Image, Text, TouchableOpacity } from "react-native";

type PropertiKartuFasilitas = {
  fasilitas: Fasilitas;
};

const KartuFasilitas = ({ fasilitas }: PropertiKartuFasilitas) => {
  const [modalTerlihat, setModalTerlihat] = useState<boolean>(false);

  return (
    <>
      <TouchableOpacity
        className="w-32 flex-1 overflow-hidden rounded-xl border border-neutral-200 bg-white p-2"
        onPress={() => setModalTerlihat(true)}
      >
        <Image
          className="mb-2 h-16 w-full rounded-lg"
          source={{ uri: fasilitas.foto }}
          resizeMode="cover"
        />

        <Text className="line-clamp-1">{fasilitas.nama}</Text>
      </TouchableOpacity>

      <ModalFasilitas
        fasilitas={fasilitas}
        terlihat={modalTerlihat}
        setTerlihat={setModalTerlihat}
      />
    </>
  );
};

export default KartuFasilitas;
