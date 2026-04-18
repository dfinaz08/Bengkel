import permintaanRegister from "@my-api/permintaanRegister";
import FormulirRegister from "@my-components/FormulirRegister";
import { tanganiErrorValidasi } from "@my-libs/utils";
import { authStore } from "@my-stores/authStore";
import type { RegisterRequest, RegisterResponse } from "@my-types/register";
import { useMutation } from "@tanstack/react-query";
import { Link } from "expo-router";
import { type SubmitHandler, useForm } from "react-hook-form";
import { Image, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

const Register = () => {
  const buatSesi = authStore((state) => state.buatSesi);
  const metode = useForm<RegisterRequest>();
  const { handleSubmit, setError, resetField } = metode;

  const { mutate, isPending } = useMutation({
    mutationFn: permintaanRegister,
    onSuccess: ({ token, user }: RegisterResponse) => buatSesi(token, user),
    onError: (error) => tanganiErrorValidasi(error, setError),
    onSettled: () => resetField("password"),
  });

  const saatSubmit: SubmitHandler<RegisterRequest> = (data) => mutate(data);

  return (
    <SafeAreaView className="flex-1 justify-center gap-10 bg-neutral-50 p-4">
      <Image
        className="mb-4 h-40 w-72 self-center"
        source={require("@my-assets/images/logo.png")}
        resizeMode="contain"
      />

      <View>
        <Text className="text-2xl font-bold">Buat Akun, Temukan Hunian.</Text>
        <Text className="text-neutral-500">
          Daftar sekarang dan jelajahi berbagai pilihan hunian yang sesuai
          dengan kebutuhan Anda.
        </Text>
      </View>

      <FormulirRegister
        metode={metode}
        onPress={handleSubmit(saatSubmit)}
        loading={isPending}
      />

      <Link
        className="text-center font-semibold text-blue-500"
        href="/(auth)/login"
        replace
      >
        Sudah punya akun? Langsung masuk aja.
      </Link>
    </SafeAreaView>
  );
};

export default Register;
