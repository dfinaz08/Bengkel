import KartuBlok from "@/src/components/KartuBlok";
import type { Blok } from "@my-types/blok";
import { FlatList, Text, View } from "react-native";

type DaftarBlokProps = {
  daftarBlok: Blok[];
};

const DaftarBlok = ({ daftarBlok }: DaftarBlokProps) => {
  return (
    <View>
      <Text className="text-lg font-semibold">Daftar Blok</Text>
      <Text className="mb-3 text-neutral-500">
        Blok untuk memfilter unit tersedia
      </Text>

      <FlatList
        contentContainerClassName="gap-2"
        horizontal
        showsHorizontalScrollIndicator={false}
        data={daftarBlok}
        keyExtractor={(_, index) => index.toString()}
        renderItem={({ item }) => <KartuBlok blok={item} />}
      />
    </View>
  );
};

export default DaftarBlok;
