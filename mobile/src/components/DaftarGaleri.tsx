import KartuGaleri from "@my-components/KartuGaleri";
import type { Galeri } from "@my-types/galeri";
import { FlatList, Text, View } from "react-native";

type PropertiDaftarGaleri = {
  daftarGaleri: Galeri[];
};

const DaftarGaleri = ({ daftarGaleri }: PropertiDaftarGaleri) => {
  return (
    <View className="gap-1">
      <Text className="text-lg font-semibold">Daftar Galeri</Text>

      <FlatList
        contentContainerClassName="gap-4"
        horizontal
        showsHorizontalScrollIndicator={false}
        data={daftarGaleri}
        keyExtractor={(_, index) => index.toString()}
        renderItem={({ item }) => <KartuGaleri galeri={item} />}
      />
    </View>
  );
};

export default DaftarGaleri;
