import { MaterialIcons } from "@expo/vector-icons";
import { useRouter } from "expo-router";
import { TouchableOpacity } from "react-native";

const TombolKembali = () => {
  const router = useRouter();

  return (
    <TouchableOpacity
      className="rounded-full bg-neutral-50 p-3"
      onPress={() => router.back()}
    >
      <MaterialIcons name="arrow-back" size={20} />
    </TouchableOpacity>
  );
};

export default TombolKembali;
