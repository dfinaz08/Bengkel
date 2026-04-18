import WhatsApp from "@my-components/ui/WhatsApp";
import type { Pemasaran } from "@my-types/pemasaran";
import { Image, Text, View } from "react-native";

type PropertiPemasaran = {
  pemasaran: Pemasaran;
};

const KontakPemasaran = ({ pemasaran }: PropertiPemasaran) => {
  return (
    <View className="gap-1">
      <Text className="text-lg font-semibold">Kontak Pemasaran</Text>

      <View className="flex-row items-center gap-2 rounded-full border border-neutral-200 bg-white p-2">
        <Image
          className="size-12 rounded-full border border-neutral-100 bg-neutral-50"
          source={{ uri: pemasaran.foto }}
          resizeMode="cover"
        />

        <View className="flex-1">
          <Text className="font-semibold">{pemasaran.nama}</Text>
          <Text className="text-neutral-500">{pemasaran.nomorTelepon}</Text>
        </View>

        <WhatsApp nomorTelepon={pemasaran.nomorTelepon} />
      </View>
    </View>
  );
};

export default KontakPemasaran;
