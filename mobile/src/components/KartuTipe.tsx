import { formatRupiah } from "@my-libs/utils";
import type { Tipe } from "@my-types/tipe";
import { LinearGradient } from "expo-linear-gradient";
import { useRouter } from "expo-router";
import { ImageBackground, Text, TouchableOpacity, View } from "react-native";

type PropertiKartuTipe = {
  tipe: Tipe;
};

const KartuTipe = ({
  tipe: { id, nama, foto, ringkasan, harga },
}: PropertiKartuTipe) => {
  const router = useRouter();

  const menujuDetailTipe = () => {
    router.push({
      pathname: "/detail-tipe/[idTipe]",
      params: { idTipe: id },
    });
  };

  return (
    <TouchableOpacity
      className="h-72 w-64 overflow-hidden rounded-xl"
      onPress={menujuDetailTipe}
    >
      <ImageBackground
        className="h-full w-full justify-end gap-4 p-4"
        source={{ uri: foto }}
        resizeMode="cover"
      >
        <View className="z-10">
          <Text className="text-2xl font-bold text-neutral-50">{nama}</Text>
          <Text className="line-clamp-2 text-neutral-50">{ringkasan}</Text>
        </View>

        <Text className="z-10 text-xl font-bold text-neutral-50">
          {formatRupiah(harga)}
        </Text>

        <LinearGradient
          className="absolute bottom-0 left-0 right-0 h-64"
          colors={["rgba(0,0,0,0.5)", "rgba(0,0,0,0.0)"]}
          start={{ x: 0.5, y: 1 }}
          end={{ x: 0.5, y: 0 }}
        />
      </ImageBackground>
    </TouchableOpacity>
  );
};

export default KartuTipe;
