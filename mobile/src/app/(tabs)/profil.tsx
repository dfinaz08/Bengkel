import InformasiPengguna from "@/src/components/InformasiPengguna";
import Tombol from "@/src/components/ui/Tombol";
import { authStore } from "@my-stores/authStore";
import { SafeAreaView } from "react-native-safe-area-context";

const Profil = () => {
  const hapusSesi = authStore((state) => state.hapusSesi);

  return (
    <SafeAreaView className="flex-1 gap-16 bg-neutral-50 p-4">
      <InformasiPengguna />
      <Tombol title="Keluar" className="bg-red-500" onPress={hapusSesi} />
    </SafeAreaView>
  );
};

export default Profil;
