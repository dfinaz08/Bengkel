import { authStore } from "@my-stores/authStore";
import type { VerifikasiRequest } from "@my-types/verifikasi";
import { useMutation } from "@tanstack/react-query";
import * as DocumentPicker from "expo-document-picker";
import { useRouter } from "expo-router";
import { useState } from "react";
import { useForm } from "react-hook-form";
import { Alert, Button, Image, ScrollView, Text, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";
import FormulirVerifikasi from "../components/FormulirVerifikasi";
import Tombol from "../components/ui/Tombol";
import axiosClient from "../libs/axiosClient";
import { User } from "../types/user";

const fieldGambar = ["foto_ktp", "foto_kk", "foto_slip_gaji", "foto"] as const;

const Verifikasi = () => {
  const router = useRouter();
  const { setUser, hapusSesi } = authStore();
  const metode = useForm<VerifikasiRequest>();
  const { handleSubmit, setError } = metode;

  const [gambar, setGambar] = useState<Record<string, any>>({});

  const pilihGambar = async () => {
    const result = await DocumentPicker.getDocumentAsync({
      type: "image/*",
    });

    if (result.canceled || !result.assets[0]) return null;

    const asset = result.assets[0];

    return {
      uri: asset.uri,
      name: asset.name || "gambar.jpg",
      type: asset.mimeType || "image/jpeg",
    };
  };

  const pilih = async (tipe: string) => {
    const hasil = await pilihGambar();
    if (hasil) {
      setGambar((prev) => ({ ...prev, [tipe]: hasil }));
    }
  };

  const { mutate, isPending } = useMutation({
    mutationKey: ["verifikasi-identitas"],
    mutationFn: async (data: FormData) => {
      const res = await axiosClient.post("verifikasi", data, {
        headers: {
          "Content-Type": "multipart/form-data",
        },
      });
      return res.data;
    },
    onSuccess: (data: User) => {
      setUser(data);
      Alert.alert("Berhasil", "Data berhasil diverifikasi.");
    },
    onError: (error) => {
      console.log("Gagal:", error.response?.data || error.message);
      Alert.alert("Gagal", "Terjadi kesalahan saat mengirim data.");
    },
  });

  const onSubmit = (data: VerifikasiRequest) => {
    const formData = new FormData();

    Object.entries(data).forEach(([key, value]) => {
      formData.append(key, String(value));
    });

    fieldGambar.forEach((key) => {
      if (gambar[key]) {
        formData.append(key, {
          uri: gambar[key].uri,
          name: gambar[key].name,
          type: gambar[key].type,
        } as any);

        console.log("URI gambar:", gambar[key].uri);
      }
    });

    console.log("Form data:", data);
    console.log("Gambar:", gambar);

    mutate(formData);
  };

  return (
    <SafeAreaView className="flex-1 bg-neutral-50 p-4">
      <ScrollView showsVerticalScrollIndicator={false}>
        <View className="gap-10">
          <View>
            <Text className="mb-1 text-2xl font-bold">
              Verifikasi Identitas
            </Text>
            <Text className="text-justify text-neutral-500">
              Untuk melanjutkan proses pendaftaran, kami memerlukan verifikasi
              identitas Anda. Harap lengkapi data berikut dan unggah dokumen
              pendukung yang valid. Informasi ini digunakan untuk memastikan
              keaslian data dan melindungi akun Anda.
            </Text>
          </View>

          <FormulirVerifikasi metode={metode} />

          <View>
            <Text className="mb-4 text-xl font-semibold">
              Unggan Dokumen Pendukung
            </Text>
            <View className="gap-4">
              {fieldGambar.map((key) => (
                <View key={key}>
                  <Button
                    title={`Pilih ${key.replaceAll("_", " ").toUpperCase()}`}
                    onPress={() => pilih(key)}
                  />
                  {gambar[key] && (
                    <Image
                      source={{ uri: gambar[key].uri }}
                      style={{ width: "100%", height: 200, marginTop: 8 }}
                    />
                  )}
                </View>
              ))}
            </View>
          </View>

          <Tombol
            title="Verifikasi"
            onPress={handleSubmit(onSubmit)}
            loading={isPending}
            disabled={isPending}
          />

          <Tombol
            title="Tunda dan Keluar"
            className="bg-red-500"
            onPress={() => {
              hapusSesi();
              router.replace("/(auth)/login");
            }}
          />
        </View>
      </ScrollView>
    </SafeAreaView>
  );
};

export default Verifikasi;
