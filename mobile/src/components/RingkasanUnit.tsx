import { formatRupiah } from "@my-libs/utils";
import type { Unit } from "@my-types/unit";
import { Text, View } from "react-native";

type PropertiRingkasanUnit = {
  unit: Unit;
};

const RingkasanUnit = ({ unit }: PropertiRingkasanUnit) => {
  return (
    <View className="gap-4">
      <View className="flex-row justify-between">
        <View>
          <Text className="text-xl font-bold">{unit.nama}</Text>
          <Text className="text-neutral-500">
            {unit.tipe.nama}, {unit.blok.nama}
          </Text>
        </View>

        <Text className="text-lg font-semibold text-blue-500">
          {formatRupiah(unit.tipe.harga)}
        </Text>
      </View>

      <View className="gap-1">
        <Text className="text-lg font-semibold">Ringkasan</Text>
        <Text className="text-justify text-neutral-500">
          {unit.tipe.ringkasan}
        </Text>
      </View>
    </View>
  );
};

export default RingkasanUnit;
