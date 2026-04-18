import InputTeks from "@/src/components/ui/InputTeks";
import Tombol from "@my-components/ui/Tombol";
import type { RegisterRequest } from "@my-types/register";
import { FormProvider, type UseFormReturn } from "react-hook-form";
import { View } from "react-native";

type PropertiFormulirRegister = {
  metode: UseFormReturn<RegisterRequest>;
  onPress: () => void;
  loading?: boolean;
};

const FormulirRegister = ({
  metode,
  onPress,
  loading,
}: PropertiFormulirRegister) => {
  return (
    <FormProvider {...metode}>
      <View className="gap-4">
        <InputTeks
          name="name"
          label="Nama"
          placeholder="Masukkan nama lengkap Anda"
          autoFocus
          rules={{
            required: "Nama wajib di isi",
            minLength: {
              value: 3,
              message: "Nama minimal 3 karakter",
            },
          }}
        />

        <InputTeks
          name="email"
          label="Alamat Email"
          placeholder="Masukkan email terdaftar"
          keyboardType="email-address"
          autoCapitalize="none"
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
          placeholder="Kata sandi minimal 8 karakter"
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

        <InputTeks
          name="password_confirmation"
          label="Konfirmasi Kata Sandi"
          placeholder="Masukkan kata sandi sebelumnya"
          secureTextEntry
          autoCapitalize="none"
          rules={{
            required: "Konfirmasi kata sandi wajib di isi",
            validate: (value) =>
              value === metode.watch("password") || "Kata sandi tidak cocok",
          }}
        />

        <Tombol title="Daftar" onPress={onPress} loading={loading} />
      </View>
    </FormProvider>
  );
};

export default FormulirRegister;
