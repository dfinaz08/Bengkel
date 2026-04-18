import KartuTipe from "@my-components/KartuTipe";
import type { Tipe } from "@my-types/tipe";
import { FlatList, Text, View } from "react-native";

type PropertiDaftarTipe = {
  daftarTipe: Tipe[];
};

const DaftarTipe = ({ daftarTipe }: PropertiDaftarTipe) => {
  return (
    <View className="gap-3">
      <View>
        <Text className="text-lg font-semibold">Daftar Tipe</Text>
        <Text className="text-neutral-500">
          Tipe rumah tampilkan unit terkait.
        </Text>
      </View>

      <FlatList
        data={daftarTipe}
        keyExtractor={(_, index) => index.toString()}
        renderItem={({ item }) => <KartuTipe tipe={item} />}
        horizontal
        showsHorizontalScrollIndicator={false}
        contentContainerClassName="gap-4"
      />
    </View>
  );
};

export default DaftarTipe;
