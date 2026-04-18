import { useRouter } from "expo-router";
import { Text, View } from "react-native";
import Tombol from "./ui/Tombol";

const TidakMempunyaiBooking = () => {
  const router = useRouter();

  return (
    <View className="flex-1 rounded-lg border border-red-200 bg-red-50 p-4">
      <Text className="text-center text-lg font-bold text-red-500">
        Tidak Ada Booking
      </Text>
      <Text className="text-center text-red-400">
        Temukan rumah terbaik untuk Anda. Booking sekarang untuk mengamankan
        unit pilihan!
      </Text>
      <Tombol
        className="mt-4"
        title="Lihat Unit Tersedia"
        onPress={() => router.replace("/(tabs)/beranda")}
      />
    </View>
  );
};

export default TidakMempunyaiBooking;
