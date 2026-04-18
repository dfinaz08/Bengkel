import { MaterialIcons } from "@expo/vector-icons";
import { Image, Text, View } from "react-native";
import { authStore } from "../stores/authStore";

const InformasiPengguna = () => {
  const user = authStore((state) => state.user);

  return (
    <View className="flex-row items-start gap-2">
      <Image
        className="size-20 rounded-full border border-neutral-200"
        source={{ uri: user?.foto }}
        resizeMode="cover"
      />

      <View>
        <Text className="text-lg">Selamat Datang</Text>
        <Text className="-mt-1 mb-2 text-xl font-bold">{user?.nama}</Text>
        <Text
          className={`rounded-lg border px-2 py-1 text-center text-sm font-semibold ${
            user?.terverifikasi
              ? "border-green-200 bg-green-50 text-green-500"
              : "border-red-200 bg-red-50 text-red-500"
          }`}
        >
          {user?.terverifikasi ? "Terverifikasi" : "Belum Teriverifikasi"}
        </Text>
      </View>

      <MaterialIcons
        name="notifications"
        size={24}
        color="#3b82f6"
        className="ml-auto rounded-full border border-blue-100 bg-blue-50 p-2"
      />
    </View>
  );
};

export default InformasiPengguna;
