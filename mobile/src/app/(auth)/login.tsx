import permintaanLogin from "@my-api/permintaanLogin";
import FormulirLogin from "@my-components/FormulirLogin";
import { tanganiErrorValidasi } from "@my-libs/utils";
import { authStore } from "@my-stores/authStore";
import type { LoginRequest, LoginResponse } from "@my-types/login";
import { useMutation } from "@tanstack/react-query";
import { Link } from "expo-router";
import { type SubmitHandler, useForm } from "react-hook-form";
import { Image, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

const Login = () => {
  const buatSesi = authStore((state) => state.buatSesi);
  const metode = useForm<LoginRequest>();
  const { handleSubmit, setError, resetField } = metode;

  const { mutate, isPending } = useMutation({
    mutationFn: permintaanLogin,
    onSuccess: ({ token, user }: LoginResponse) => buatSesi(token, user),
    onError: (error) => tanganiErrorValidasi<LoginRequest>(error, setError),
    onSettled: () => resetField("password"),
  });

  const saatSubmit: SubmitHandler<LoginRequest> = (data) => mutate(data);

  return (
    <SafeAreaView className="flex-1 justify-center gap-10 bg-neutral-50 p-4">
      <Image
        className="mb-4 h-40 w-72 self-center"
        source={require("@my-assets/images/logo.png")}
        resizeMode="contain"
      />

      <View>
        <Text className="text-2xl font-bold">Selamat datang kembali!</Text>
        <Text className="text-neutral-500">
          Masuk untuk melanjutkan perjalanan properti Anda bersama kami.
        </Text>
      </View>

      <FormulirLogin
        metode={metode}
        onPress={handleSubmit(saatSubmit)}
        loading={isPending}
      />

      <Link
        className="text-center font-semibold text-blue-500"
        href="/(auth)/register"
        replace
      >
        Belum punya akun? Daftar aja.
      </Link>
    </SafeAreaView>
  );
};

export default Login;
