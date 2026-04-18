import ModalGaleri from "@my-components/ModalGaleri";
import type { Galeri } from "@my-types/galeri";
import { useState } from "react";
import { Image, Text, TouchableOpacity } from "react-native";

type PropertiKartuGaleri = {
  galeri: Galeri;
};

const KartuGaleri = ({ galeri }: PropertiKartuGaleri) => {
  const [modalTerlihat, setModalTerlihat] = useState<boolean>(false);

  return (
    <>
      <TouchableOpacity
        className="w-32 flex-1 overflow-hidden rounded-xl border border-neutral-200 bg-white p-2"
        onPress={() => setModalTerlihat(true)}
      >
        <Image
          className="mb-2 h-16 w-full rounded-lg"
          source={{ uri: galeri.foto }}
          resizeMode="cover"
        />

        <Text className="line-clamp-1">{galeri.judul}</Text>
      </TouchableOpacity>

      <ModalGaleri
        galeri={galeri}
        terlihat={modalTerlihat}
        setTerlihat={setModalTerlihat}
      />
    </>
  );
};

export default KartuGaleri;
