import { formatRupiah } from "@my-libs/utils";
import { useState } from "react";
import { Text, View } from "react-native";
import { Unit } from "../types/unit";
import ModalMetodePelunasan from "./ModalKonfirmasiBooking";
import Tombol from "./ui/Tombol";

const TabBooking = ({ unit }: { unit: Unit }) => {
  const [modalTerlihat, setModalTerlihat] = useState<boolean>(false);

  return (
    <>
      <View className="fixed bottom-0 left-0 flex-row items-center justify-between border-t border-t-neutral-200 bg-neutral-50 p-4">
        <View>
          <Text className="text-xl font-bold">Booking Fee</Text>
          <Text className="text-lg font-bold text-blue-600">
            {formatRupiah(500_000)}
          </Text>
        </View>

        <Tombol
          title={`${unit.status === "tersedia" ? "Booking Sekarang" : "Terbooking"}`}
          onPress={() => setModalTerlihat(true)}
          disabled={unit.status !== "tersedia"}
          className={`${unit.status !== "tersedia" && "bg-neutral-500"}`}
        />
      </View>
      <ModalMetodePelunasan
        visible={modalTerlihat}
        setVisible={setModalTerlihat}
        idUnit={unit.id}
      />
    </>
  );
};

export default TabBooking;
