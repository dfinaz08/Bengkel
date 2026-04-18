import KontakPemasaran from "@/src/components/KontakPemasaran";
import SnapWebView from "@/src/components/SnapWebView";
import StatusKesalahan from "@/src/components/ui/StatusKesalahan";
import StatusPemuatan from "@/src/components/ui/StatusPemuatan";
import Tombol from "@/src/components/ui/Tombol";
import TombolBeranda from "@/src/components/ui/TombolBeranda";
import axiosClient from "@/src/libs/axiosClient";
import { formatRupiah, formatTanggalDanJamIndo } from "@/src/libs/utils";
import { Booking } from "@/src/types/booking";
import { useMutation, useQuery } from "@tanstack/react-query";
import { useLocalSearchParams, useRouter } from "expo-router";
import React from "react";
import { ImageBackground, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

const DetailBooking = () => {
  const { idBooking } = useLocalSearchParams();
  const router = useRouter();

  const { data, isFetching, isError, error, refetch } = useQuery<Booking>({
    queryKey: ["detail-booking"],
    queryFn: async () => {
      const response = await axiosClient.get(`booking/${idBooking}`);
      return response.data;
    },
  });

  const {
    data: pembayaran,
    isPending,
    mutate,
  } = useMutation<{
    token: string;
    pembayaranId: number;
  }>({
    mutationKey: ["proses-pembayaran"],
    mutationFn: async () => {
      const response = await axiosClient.post(
        `booking/${idBooking}/pembayaran`,
      );
      return response.data;
    },
    onError: (error) => console.error(error),
  });

  if (isFetching) return <StatusPemuatan />;
  if (isError) return <StatusKesalahan refetch={refetch} error={error} />;

  if (pembayaran?.token)
    return (
      <SnapWebView
        snapToken={pembayaran.token}
        onSuccess={() =>
          router.replace({
            pathname: "/detail-pembayaran/[idPembayaran]",
            params: { idPembayaran: pembayaran.pembayaranId },
          })
        }
      />
    );

  return (
    <SafeAreaView className="flex-1 bg-neutral-50">
      {data && (
        <>
          <View className="mb-8 flex-1 gap-8 p-4">
            <ImageBackground
              className="flex h-72 items-start overflow-hidden rounded-xl p-4"
              source={{ uri: data.unit.foto }}
            >
              <TombolBeranda />
            </ImageBackground>

            <View className="flex-row justify-between">
              <View>
                <Text className="text-xl font-bold">{data.unit.nama}</Text>
                <Text className="text-neutral-500">
                  {data.unit.tipe.nama}, {data.unit.blok.nama}
                </Text>
              </View>
              <Text className="text-lg font-semibold text-blue-500">
                {formatRupiah(data.unit.tipe.harga)}
              </Text>
            </View>

            <View className="gap-2">
              <Text className="text-lg font-semibold">Ringkasan Booking</Text>
              <View className="flex-row items-center justify-between border-b border-b-neutral-200">
                <Text>Tanggal booking</Text>
                <Text>{formatTanggalDanJamIndo(data.createdAt)}</Text>
              </View>
              <View className="flex-row items-center justify-between border-b border-b-neutral-200">
                <Text>Booking fee</Text>
                <Text>{formatRupiah(data.biaya)}</Text>
              </View>
              <View className="flex-row items-center justify-between border-b border-b-neutral-200">
                <Text>Batas pembayaran booking</Text>
                <Text>{formatTanggalDanJamIndo(data.batasPembayaran)}</Text>
              </View>
            </View>

            <KontakPemasaran pemasaran={data.unit.pemasaran} />
          </View>

          <View className="fixed bottom-0 left-0 flex-row items-center justify-between border-t border-t-neutral-200 bg-neutral-50 p-4">
            <View>
              <Text className="text-xl font-bold">Booking Fee</Text>
              <Text className="text-lg font-bold text-blue-600">
                {formatRupiah(500_000)}
              </Text>
            </View>

            <View className="flex-row gap-2">
              <Tombol
                title="Detail Unit"
                className="bg-neutral-500"
                onPress={() =>
                  router.push({
                    pathname: "/detail-unit/[idUnit]",
                    params: { idUnit: data.unit.id },
                  })
                }
              />

              {data.status !== "kadaluwarsa" && (
                <Tombol
                  title={`${data.status === "menunggu_pembayaran" ? "Bayar" : "Lihat Pembayaran"}`}
                  onPress={() => {
                    data.status === "menunggu_pembayaran"
                      ? mutate()
                      : router.replace({
                          pathname: "/detail-pembayaran/[idPembayaran]",
                          params: {
                            idPembayaran: data.pembayaranBerhasil.id,
                          },
                        });
                  }}
                  loading={isPending}
                  disabled={isPending}
                />
              )}
            </View>
          </View>
        </>
      )}
    </SafeAreaView>
  );
};

export default DetailBooking;
