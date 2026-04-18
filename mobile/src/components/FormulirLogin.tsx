import InputTeks from "@/src/components/ui/InputTeks";
import Tombol from "@my-components/ui/Tombol";
import type { LoginRequest } from "@my-types/login";
import { FormProvider, type UseFormReturn } from "react-hook-form";
import { View } from "react-native";

type PropertiFormulirLogin = {
  metode: UseFormReturn<LoginRequest>;
  onPress: () => void;
  loading?: boolean;
};

const FormulirLogin = ({ metode, onPress, loading }: PropertiFormulirLogin) => {
  return (
    <FormProvider {...metode}>
      <View className="gap-4">
        <InputTeks
          name="email"
          label="Alamat Email"
          placeholder="Masukkan email terdaftar"
          keyboardType="email-address"
          autoCapitalize="none"
          autoFocus
          rules={{
            required: "Alamat email wajib di isi",
            pattern: {
              value: /^\S+@\S+$/i,
              message: "Format alamat email tidak valid",
            },
          }}
        />

        <InputTeks
          name="password"
          label="Kata Sandi"
          placeholder="Masukkan kata sandi"
          secureTextEntry
          autoCapitalize="none"
          rules={{
            required: "Kata sandi wajib di isi",
            minLength: {
              value: 8,
              message: "Kata sandi minimal 8 karakter",
            },
          }}
        />

        <Tombol title="Masuk" onPress={onPress} loading={loading} />
      </View>
    </FormProvider>
  );
};

export default FormulirLogin;
