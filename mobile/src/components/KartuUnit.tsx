import { formatRupiah } from "@my-libs/utils";
import type { Unit } from "@my-types/unit";
import { useRouter } from "expo-router";
import { Image, Text, TouchableOpacity, View } from "react-native";

type PropertiKartuUnit = {
  unit: Unit;
};

const KartuUnit = ({
  unit: { id, nama, foto, tipe, blok },
}: PropertiKartuUnit) => {
  const router = useRouter();

  const menujuDetailUnit = () => {
    router.push({
      pathname: "/detail-unit/[idUnit]",
      params: { idUnit: id },
    });
  };

  return (
    <TouchableOpacity
      className="flex-1 gap-2 rounded-lg border border-neutral-200 bg-white p-2"
      onPress={menujuDetailUnit}
    >
      <Image
        className="h-32 w-full rounded"
        source={{ uri: foto }}
        resizeMode="cover"
      />

      <View>
        <Text className="text-xl font-bold text-blue-500">{nama}</Text>
        <Text className="text-sm text-neutral-500">
          {tipe.nama}, {blok.nama}
        </Text>
      </View>

      <Text className="text-lg font-semibold">{formatRupiah(tipe.harga)}</Text>
    </TouchableOpacity>
  );
};

export default KartuUnit;
