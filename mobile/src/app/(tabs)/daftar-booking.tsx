import KartuBooking from "@/src/components/KartuBooking";
import TidakMempunyaiBooking from "@/src/components/TidakMempunyaiBooking";
import StatusKesalahan from "@/src/components/ui/StatusKesalahan";
import StatusPemuatan from "@/src/components/ui/StatusPemuatan";
import { useBooking } from "@/src/hooks/useBooking";
import { FlatList, Text } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

const DaftarBooking = () => {
  const { data, isFetching, isError, error, refetch } = useBooking();

  if (isFetching) return <StatusPemuatan />;
  if (isError) return <StatusKesalahan refetch={refetch} error={error} />;

  return (
    <SafeAreaView className="flex-1 bg-neutral-50 p-4">
      <Text className="mb-4 text-center text-2xl font-bold">DaftarBooking</Text>

      <FlatList
        data={data}
        keyExtractor={(_, index) => index.toString()}
        renderItem={({ item }) => <KartuBooking booking={item} />}
        ListEmptyComponent={() => <TidakMempunyaiBooking />}
        contentContainerClassName="gap-4"
        showsVerticalScrollIndicator={false}
      />
    </SafeAreaView>
  );
};

export default DaftarBooking;
