import Tombol from "@my-components/ui/Tombol";
import type { Fasilitas } from "@my-types/fasilitas";
import { Image, Modal, Text, View } from "react-native";

type PropertiModalFasilitas = {
  fasilitas: Fasilitas;
  terlihat: boolean;
  setTerlihat: React.Dispatch<React.SetStateAction<boolean>>;
};

const ModalFasilitas = ({
  fasilitas,
  terlihat,
  setTerlihat,
}: PropertiModalFasilitas) => {
  return (
    <Modal visible={terlihat} transparent>
      <View className="flex-1 items-center justify-center bg-black/50 p-4">
        <View className="w-full gap-4 rounded-xl bg-neutral-50 p-4">
          <Image
            className="h-64 w-full rounded-lg"
            source={{ uri: fasilitas.foto }}
            resizeMode="cover"
          />
          <View>
            <Text className="text-xl font-bold">{fasilitas.nama}</Text>
            <Text className="text-justify">{fasilitas.deskripsi}</Text>
          </View>
          <View className="items-end">
            <Tombol title="Tutup" onPress={() => setTerlihat(false)} />
          </View>
        </View>
      </View>
    </Modal>
  );
};

export default ModalFasilitas;
