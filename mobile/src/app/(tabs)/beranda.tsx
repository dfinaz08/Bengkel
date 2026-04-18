import DaftarBlok from "@/src/components/DaftarBlok";
import DaftarTipe from "@/src/components/DaftarTipe";
import InformasiPengguna from "@/src/components/InformasiPengguna";
import KartuUnit from "@/src/components/KartuUnit";
import UnitTidakTersedia from "@/src/components/UnitTidakTersedia";
import { blokStore } from "@/src/stores/blokStore";
import mengambilBeranda from "@my-api/mengambilBeranda";
import StatusKesalahan from "@my-components/ui/StatusKesalahan";
import StatusPemuatan from "@my-components/ui/StatusPemuatan";
import type { Blok } from "@my-types/blok";
import type { Tipe } from "@my-types/tipe";
import type { Unit } from "@my-types/unit";
import { useQuery } from "@tanstack/react-query";
import { FlatList, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

type SumberDayaBeranda = {
  daftarTipe: Tipe[];
  daftarBlok: Blok[];
  daftarUnit: Unit[];
};

const Beranda = () => {
  const { data, isFetching, isError, refetch } = useQuery<SumberDayaBeranda>({
    queryKey: ["sumber-daya-beranda"],
    queryFn: mengambilBeranda,
  });

  const { idBlokTerpilih } = blokStore();

  const daftarUnit =
    idBlokTerpilih === "semua"
      ? data?.daftarUnit
      : data?.daftarUnit.filter((unit) => unit.blok.id === idBlokTerpilih);

  if (isFetching) return <StatusPemuatan />;
  if (isError) return <StatusKesalahan refetch={refetch} />;

  return (
    <SafeAreaView className="-mb-14 flex-1 bg-neutral-50">
      {data && (
        <FlatList
          data={daftarUnit}
          keyExtractor={(_, index) => index.toString()}
          renderItem={({ item }) => <KartuUnit unit={item} />}
          ListEmptyComponent={() => <UnitTidakTersedia jenis="blok" />}
          showsVerticalScrollIndicator={false}
          numColumns={2}
          columnWrapperClassName="gap-4"
          contentContainerClassName="gap-4 px-4 pb-12"
          ListHeaderComponent={() => (
            <View className="-mb-1 gap-6 pt-4">
              <InformasiPengguna />

              <DaftarTipe daftarTipe={data.daftarTipe} />

              <DaftarBlok daftarBlok={data.daftarBlok} />

              <View>
                <Text className="text-lg font-semibold">Daftar Unit</Text>
                <Text className="text-neutral-500">
                  Daftar unit rumah yang tersedia.
                </Text>
              </View>
            </View>
          )}
        />
      )}
    </SafeAreaView>
  );
};

export default Beranda;
