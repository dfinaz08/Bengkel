import { formatRupiah } from "@my-libs/utils";
import type { Tipe } from "@my-types/tipe";
import { Text, View } from "react-native";

type PropertiRingkasanTipe = {
  tipe: Tipe;
};

const RingkasanTipe = ({ tipe }: PropertiRingkasanTipe) => {
  return (
    <View className="gap-4">
      <View className="flex-row justify-between">
        <View>
          <Text className="text-xl font-bold">{tipe.nama}</Text>
          <Text className="text-neutral-500">
            {tipe.luasBangunan} m2, {tipe.luasTanah} m2
          </Text>
        </View>

        <Text className="text-lg font-semibold text-blue-500">
          {formatRupiah(tipe.harga)}
        </Text>
      </View>

      <View className="gap-1">
        <Text className="text-lg font-semibold">Ringkasan</Text>
        <Text className="text-justify text-neutral-500">{tipe.ringkasan}</Text>
      </View>
    </View>
  );
};

export default RingkasanTipe;
