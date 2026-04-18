import { MaterialIcons } from "@expo/vector-icons";
import { useRouter } from "expo-router";
import { TouchableOpacity } from "react-native";

const TombolBeranda = () => {
  const router = useRouter();

  return (
    <TouchableOpacity
      className="rounded-full bg-neutral-50 p-3"
      onPress={() => router.replace("/(tabs)/beranda")}
    >
      <MaterialIcons name="home" size={20} />
    </TouchableOpacity>
  );
};

export default TombolBeranda;
