import DaftarFasilitas from "@/src/components/DaftarFasilitas";
import DaftarGaleri from "@/src/components/DaftarGaleri";
import KartuUnit from "@/src/components/KartuUnit";
import RingkasanTipe from "@/src/components/RingkasanTipe";
import TombolKembali from "@/src/components/ui/TombolKembali";
import UnitTidakTersedia from "@/src/components/UnitTidakTersedia";
import mengambilDetailTipe from "@my-api/mengambilDetailTipe";
import StatusKesalahan from "@my-components/ui/StatusKesalahan";
import StatusPemuatan from "@my-components/ui/StatusPemuatan";
import type { Fasilitas } from "@my-types/fasilitas";
import type { Galeri } from "@my-types/galeri";
import type { Tipe } from "@my-types/tipe";
import type { Unit } from "@my-types/unit";
import { useQuery } from "@tanstack/react-query";
import { useLocalSearchParams } from "expo-router";
import { FlatList, ImageBackground, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

type DetailTipeResponse = {
  daftarFasilitas: Fasilitas[];
  daftarUnit: Unit[];
  daftarGaleri: Galeri[];
} & Tipe;

const DetailTipe = () => {
  const { idTipe } = useLocalSearchParams();

  const { data, isLoading, isError, refetch } = useQuery<DetailTipeResponse>({
    queryKey: ["detail-tipe", idTipe],
    queryFn: mengambilDetailTipe,
  });

  if (isLoading) return <StatusPemuatan />;
  if (isError) return <StatusKesalahan refetch={refetch} />;

  return (
    <SafeAreaView className="flex-1 bg-neutral-50">
      {data && (
        <FlatList
          data={data.daftarUnit}
          keyExtractor={(_, index) => index.toString()}
          renderItem={({ item }) => <KartuUnit unit={item} />}
          ListEmptyComponent={() => <UnitTidakTersedia jenis="tipe" />}
          numColumns={2}
          columnWrapperClassName="gap-4"
          contentContainerClassName="gap-4 px-4 pb-12"
          ListHeaderComponent={() => (
            <View className="-mb-2 gap-4 pt-4">
              <ImageBackground
                className="flex h-72 items-start overflow-hidden rounded-xl p-4"
                source={{ uri: data.foto }}
              >
                <TombolKembali />
              </ImageBackground>

              <RingkasanTipe tipe={data} />

              <DaftarFasilitas daftarFasilitas={data.daftarFasilitas} />

              <DaftarGaleri daftarGaleri={data.daftarGaleri} />

              <Text className="text-lg font-semibold">
                Daftar Unit Terkait Tipe
              </Text>
            </View>
          )}
        />
      )}
    </SafeAreaView>
  );
};

export default DetailTipe;
