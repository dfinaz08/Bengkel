import { Text, View } from "react-native";

type UnitTidakTersediaProps = {
  jenis: "tipe" | "blok";
};

const UnitTidakTersedia = ({ jenis }: UnitTidakTersediaProps) => {
  return (
    <View className="flex-1 items-center rounded-lg border border-red-200 bg-red-50 p-4">
      <Text className="text-lg font-bold text-red-500">
        Unit Tidak Tersedia
      </Text>
      <Text className="text-red-400">
        Tidak ada unit yang tersedia untuk {jenis} ini.
      </Text>
    </View>
  );
};

export default UnitTidakTersedia;
