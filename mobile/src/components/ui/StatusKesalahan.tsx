import TombolUtama from "@/example/TombolUtama";
import { useQuery } from "@tanstack/react-query";
import { Modal, Text, View } from "react-native";

type StatusKesalahanProps = {
  refetch: () => Promise<ReturnType<typeof useQuery>>;
  error?: any;
};

const StatusKesalahan = ({ refetch, error }: StatusKesalahanProps) => {
  return (
    <Modal visible={true} transparent>
      <View className="flex-1 items-center justify-center bg-[#00000050] p-4">
        <View className="w-full gap-4 rounded-xl bg-neutral-50 p-4">
          <Text>Terjadi Kesalahan</Text>
          <Text>{error.message}</Text>
          <TombolUtama title="Segarkan Kembali" onPress={() => refetch()} />
        </View>
      </View>
    </Modal>
  );
};

export default StatusKesalahan;
