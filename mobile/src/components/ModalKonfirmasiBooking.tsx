import { useMutation } from "@tanstack/react-query";
import { useRouter } from "expo-router";
import { Alert, Modal, Text, TouchableOpacity, View } from "react-native";
import METODE_PELUNASAN from "../constants/metodePelunasan";
import axiosClient from "../libs/axiosClient";
import { metodePelunasanStore } from "../stores/metodePelunasanStore";
import Tombol from "./ui/Tombol";

type ModalKonfirmasiBookingProps = {
  visible: boolean;
  setVisible: React.Dispatch<React.SetStateAction<boolean>>;
  idUnit: number;
};

const ModalKonfirmasiBooking = ({
  visible,
  setVisible,
  idUnit,
}: ModalKonfirmasiBookingProps) => {
  const router = useRouter();
  const { metodePelunasan, setMetodePelunasan } = metodePelunasanStore();

  const { mutate, isPending } = useMutation({
    mutationKey: ["buat-booking"],
    mutationFn: async () => {
      const response = await axiosClient.post(`unit/${idUnit}/booking`, {
        metode_pelunasan: metodePelunasan,
      });
      return response.data;
    },
    onSuccess: (data) =>
      router.replace({
        pathname: "/detail-booking/[idBooking]",
        params: { idBooking: data.id },
      }),
    onError: (error: any) => {
      if (error?.response?.status === 422) {
        return Alert.alert(
          "Booking Gagal",
          error.response.data.errors.terverifikasi[0],
        );
      }

      Alert.alert(
        "Booking Gagal",
        "Terjadi kesalahan saat memproses booking. Silakan coba lagi beberapa saat lagi atau periksa koneksi Anda.",
      );
    },
    onSettled: () => setVisible(false),
  });

  return (
    <Modal visible={visible} transparent>
      <View className="flex-1 justify-center bg-black/50 p-4">
        <View className="rounded-xl bg-neutral-50 p-4">
          <Text className="text-lg font-semibold">Konfirmasi Booking</Text>

          <Text className="mb-4 text-justify">
            Pilih metode pelunasan sesuai kebutuhan Anda. Tunai untuk pembayaran
            langsung tanpa cicilan, atau Kredit (KPR) untuk pembayaran secara
            bertahap melalui lembaga pembiayaan.
          </Text>

          <View className="mb-4 gap-2">
            {METODE_PELUNASAN.map((metode, index) => (
              <TouchableOpacity
                key={index}
                onPress={() => setMetodePelunasan(metode.value)}
                className={`rounded-xl border p-4 ${
                  metodePelunasan === metode.value
                    ? "border-blue-500 bg-blue-500"
                    : "border-gray-300 bg-white"
                }`}
              >
                <Text
                  className={`font-semibold ${metodePelunasan === metode.value ? "text-white" : "text-gray-800"}`}
                >
                  {metode.label}
                </Text>
              </TouchableOpacity>
            ))}
          </View>

          <View className="flex-row justify-end gap-2">
            <Tombol
              className="bg-neutral-500"
              title="Tutup"
              onPress={() => setVisible(false)}
            />

            <Tombol
              title="Konfirmasi"
              onPress={() => mutate()}
              loading={isPending}
            />
          </View>
        </View>
      </View>
    </Modal>
  );
};

export default ModalKonfirmasiBooking;
