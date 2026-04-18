import KartuFasilitas from "@/src/components/KartuFasilitas";
import type { Fasilitas } from "@my-types/fasilitas";
import { FlatList, Text, View } from "react-native";

type PropertiDaftarFasilitas = {
  daftarFasilitas: Fasilitas[];
};

const DaftarFasilitas = ({ daftarFasilitas }: PropertiDaftarFasilitas) => {
  return (
    <View className="gap-1">
      <Text className="text-lg font-semibold">Daftar Fasilitas</Text>

      <FlatList
        data={daftarFasilitas}
        keyExtractor={(_, index) => index.toString()}
        renderItem={({ item }) => <KartuFasilitas fasilitas={item} />}
        horizontal
        showsHorizontalScrollIndicator={false}
        contentContainerClassName="gap-4"
      />
    </View>
  );
};

export default DaftarFasilitas;
