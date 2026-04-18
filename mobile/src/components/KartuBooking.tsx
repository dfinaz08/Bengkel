import { useRouter } from "expo-router";
import { Image, Text, TouchableOpacity, View } from "react-native";
import {
  formatRupiah,
  formatTanggalDanJamIndo,
  kapitalSetiapKata,
} from "../libs/utils";
import { Booking } from "../types/booking";

type PropertiKartuBooking = {
  booking: Booking;
};

const KartuBooking = ({ booking }: PropertiKartuBooking) => {
  const router = useRouter();

  return (
    <TouchableOpacity
      className="flex-row gap-2 rounded-xl border border-neutral-200 bg-neutral-50 p-2"
      onPress={() =>
        router.push({
          pathname: "/detail-booking/[idBooking]",
          params: { idBooking: booking.id },
        })
      }
    >
      <Image
        className="size-32 rounded-lg"
        source={{ uri: booking.unit.foto }}
        resizeMode="cover"
      />
      <View className="justify-between">
        <View>
          <Text className="text-xl font-bold">{booking.unit.nama}</Text>
          <Text className="text-neutral-500">
            {booking.unit.tipe.nama}, {booking.unit.tipe.nama}
          </Text>
          <Text className="text-lg font-semibold text-blue-500">
            {formatRupiah(booking.unit.tipe.harga)}
          </Text>
        </View>

        <View>
          <Text className="self-start rounded-full border border-blue-200 bg-blue-50 px-2 py-1 text-sm font-semibold text-blue-500">
            {kapitalSetiapKata(booking.status.replace("_", " "))}
          </Text>
          {booking.status === "menunggu_pembayaran" && (
            <Text className="text-sm">
              Tenggat:{" "}
              <Text className="font-semibold">
                {formatTanggalDanJamIndo(booking.batasPembayaran)}
              </Text>
            </Text>
          )}
        </View>
      </View>
    </TouchableOpacity>
  );
};

export default KartuBooking;
