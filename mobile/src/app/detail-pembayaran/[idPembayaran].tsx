import KontakPemasaran from "@/src/components/KontakPemasaran";
import StatusKesalahan from "@/src/components/ui/StatusKesalahan";
import StatusPemuatan from "@/src/components/ui/StatusPemuatan";
import Tombol from "@/src/components/ui/Tombol";
import TombolBeranda from "@/src/components/ui/TombolBeranda";
import axiosClient from "@/src/libs/axiosClient";
import { formatRupiah, formatTanggalDanJamIndo } from "@/src/libs/utils";
import { authStore } from "@/src/stores/authStore";
import { Pembayaran } from "@/src/types/pembayaran";
import { useQuery } from "@tanstack/react-query";
import { useLocalSearchParams, useRouter } from "expo-router";
import { ImageBackground, ScrollView, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

const DetailPembayaran = () => {
  const user = authStore((state) => state.user);
  const { idPembayaran } = useLocalSearchParams();
  const router = useRouter();

  const { data, isFetching, isError, error, refetch } = useQuery<Pembayaran>({
    queryKey: ["pembayaran"],
    queryFn: async () => {
      const response = await axiosClient.get(`pembayaran/${idPembayaran}`);
      return response.data;
    },
  });

  if (isFetching) return <StatusPemuatan />;
  if (isError) return <StatusKesalahan refetch={refetch} error={error} />;

  return (
    <SafeAreaView className="flex-1 bg-neutral-50">
      {data && (
        <>
          <ScrollView showsVerticalScrollIndicator={false}>
            <View className="mb-8 flex-1 gap-8 p-4">
              <ImageBackground
                className="flex h-72 items-start overflow-hidden rounded-xl p-4"
                source={{ uri: data.booking.unit.foto }}
              >
                <TombolBeranda />
              </ImageBackground>

              <View className="flex-row justify-between">
                <View>
                  <Text className="text-xl font-bold">
                    {data.booking.unit.nama}
                  </Text>
                  <Text className="text-neutral-500">
                    {data.booking.unit.tipe.nama}, {data.booking.unit.blok.nama}
                  </Text>
                </View>
                <Text className="text-lg font-semibold text-blue-500">
                  {formatRupiah(data.booking.unit.tipe.harga)}
                </Text>
              </View>

              <View className="gap-2">
                <Text className="text-lg font-semibold">Ringkasan Booking</Text>
                <View className="flex-row items-center justify-between border-b border-b-neutral-200">
                  <Text>Tanggal booking</Text>
                  <Text>
                    {formatTanggalDanJamIndo(data.booking.tanggalBooking)}
                  </Text>
                </View>
                <View className="flex-row items-center justify-between border-b border-b-neutral-200">
                  <Text>Booking fee</Text>
                  <Text>{formatRupiah(data.booking.biaya)}</Text>
                </View>
              </View>

              <View className="gap-2">
                <Text className="text-lg font-semibold">
                  Ringkasan Pembayaran
                </Text>
                <View className="flex-row items-center justify-between border-b border-b-neutral-200">
                  <Text>Id Transaksi</Text>
                  <Text>{data.orderId}</Text>
                </View>
                <View className="flex-row items-center justify-between border-b border-b-neutral-200">
                  <Text>Nama</Text>
                  <Text>{user?.nama}</Text>
                </View>
                <View className="flex-row items-center justify-between border-b border-b-neutral-200">
                  <Text>Email</Text>
                  <Text>{user?.email}</Text>
                </View>
                <View className="flex-row items-center justify-between border-b border-b-neutral-200">
                  <Text>Metode Pelunasan</Text>
                  <Text>{data.booking.metodePelunasan}</Text>
                </View>
              </View>

              <KontakPemasaran pemasaran={data.booking.unit.pemasaran} />
            </View>
          </ScrollView>

          <View className="fixed bottom-0 left-0 flex-row border-t border-t-neutral-200 bg-neutral-50 p-4">
            <Tombol
              title="Ke Beranda"
              className="w-full bg-blue-500"
              onPress={() => router.replace("/(tabs)/beranda")}
            />
          </View>
        </>
      )}
    </SafeAreaView>
  );
};

export default DetailPembayaran;
