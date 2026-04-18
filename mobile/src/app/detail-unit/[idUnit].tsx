import mengambilDetailUnit from "@my-api/mengambilDetailUnit";
import DaftarFasilitas from "@my-components/DaftarFasilitas";
import DaftarGaleri from "@my-components/DaftarGaleri";
import KontakPemasaran from "@my-components/KontakPemasaran";
import RingkasanUnit from "@my-components/RingkasanUnit";
import TabBooking from "@my-components/TabBooking";
import StatusKesalahan from "@my-components/ui/StatusKesalahan";
import StatusPemuatan from "@my-components/ui/StatusPemuatan";
import TombolKembali from "@my-components/ui/TombolKembali";
import type { Fasilitas } from "@my-types/fasilitas";
import type { Galeri } from "@my-types/galeri";
import type { Pemasaran } from "@my-types/pemasaran";
import type { Unit } from "@my-types/unit";
import { useQuery } from "@tanstack/react-query";
import { useLocalSearchParams } from "expo-router";
import { ImageBackground, ScrollView, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

type SumberDayaUnit = {
  daftarFasilitas: Fasilitas[];
  daftarGaleri: Galeri[];
  pemasaran: Pemasaran;
} & Unit;

const DetailUnit = () => {
  const { idUnit } = useLocalSearchParams();

  const { data, isFetching, isError, refetch } = useQuery<SumberDayaUnit>({
    queryKey: ["detail-unit", idUnit],
    queryFn: mengambilDetailUnit,
  });

  if (isFetching) return <StatusPemuatan />;
  if (isError) return <StatusKesalahan refetch={refetch} />;

  return (
    <SafeAreaView className="flex-1 bg-neutral-50">
      {data && (
        <>
          <ScrollView showsVerticalScrollIndicator={false}>
            <View className="mb-8 gap-4 p-4">
              <ImageBackground
                className="flex h-72 items-start overflow-hidden rounded-xl p-4"
                source={{ uri: data.foto }}
              >
                <TombolKembali />
              </ImageBackground>

              <RingkasanUnit unit={data} />

              <KontakPemasaran pemasaran={data.pemasaran} />

              <DaftarFasilitas daftarFasilitas={data.daftarFasilitas} />

              <DaftarGaleri daftarGaleri={data.daftarGaleri} />
            </View>
          </ScrollView>
          <TabBooking unit={data} />
        </>
      )}
    </SafeAreaView>
  );
};

export default DetailUnit;
