import Tombol from "@my-components/ui/Tombol";
import type { Galeri } from "@my-types/galeri";
import { Image, Modal, Text, View } from "react-native";

type ModalGaleriProps = {
  galeri: Galeri;
  terlihat: boolean;
  setTerlihat: React.Dispatch<React.SetStateAction<boolean>>;
};

const ModalGaleri = ({ galeri, terlihat, setTerlihat }: ModalGaleriProps) => {
  return (
    <Modal visible={terlihat} transparent>
      <View className="flex-1 items-center justify-center bg-black/50 p-4">
        <View className="w-full gap-4 rounded-xl bg-neutral-50 p-4">
          <Image
            className="h-64 w-full rounded-lg"
            source={{ uri: galeri.foto }}
            resizeMode="cover"
          />

          <View>
            <Text className="text-xl font-bold">{galeri.judul}</Text>
            <Text className="text-justify">{galeri.ringkasan}</Text>
          </View>

          <View className="items-end">
            <Tombol title="Tutup" onPress={() => setTerlihat(false)} />
          </View>
        </View>
      </View>
    </Modal>
  );
};

export default ModalGaleri;
