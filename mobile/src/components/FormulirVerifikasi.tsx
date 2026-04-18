import InputTeks from "@/src/components/ui/InputTeks";
import type { VerifikasiRequest } from "@my-types/verifikasi";
import { useRouter } from "expo-router";
import { FormProvider, type UseFormReturn } from "react-hook-form";
import { Text, View } from "react-native";
import { authStore } from "../stores/authStore";

type PropertiFormulirVerifikasi = {
  metode: UseFormReturn<VerifikasiRequest>;
};

const FormulirVerifikasi = ({ metode }: PropertiFormulirVerifikasi) => {
  const hapusSesi = authStore((state) => state.hapusSesi);
  const router = useRouter();

  return (
    <FormProvider {...metode}>
      <View className="gap-4">
        <View>
          <Text className="mb-1 text-xl font-semibold">Data Pribadi</Text>
          <Text className="text-justify text-neutral-500">
            Silakan lengkapi informasi data pribadi Anda dengan benar dan sesuai
            dengan identitas resmi. Data ini akan digunakan untuk keperluan
            verifikasi dan administrasi lebih lanjut.
          </Text>
          <View className="mt-4 gap-4">
            <InputTeks
              name="nomor_ktp"
              label="Nomor KTP"
              placeholder="Masukkan nomor KTP Anda"
              autoFocus
              rules={{
                required: "Nomor KTP wajib di isi",
                minLength: {
                  value: 16,
                  message: "Nomor KTP minimal 3 karakter",
                },
              }}
            />

            <InputTeks
              name="tempat_tanggal_lahir"
              label="Tempat, Tanggal Lahir"
              placeholder="Masukkan tempat dan tanggal lahir Anda"
              autoFocus
              rules={{
                required: "Tempat dan tanggal lahir wajib di isi",
              }}
            />

            <InputTeks
              name="agama"
              label="Agama"
              placeholder="Masukkan agama Anda"
              autoFocus
              rules={{
                required: "Agama wajib di isi",
              }}
            />

            <InputTeks
              name="alamat"
              label="Alamat"
              placeholder="Masukkan alamat lengkap Anda"
              autoFocus
              rules={{
                required: "Alamat wajib di isi",
                minLength: {
                  value: 3,
                  message: "Alamat minimal 3 karakter",
                },
              }}
            />

            <InputTeks
              name="kode_pos"
              label="Kode Pos"
              placeholder="Masukkan kode pos Anda"
              autoFocus
              rules={{
                required: "Kode pos wajib di isi",
              }}
            />

            <InputTeks
              name="nomor_telepon"
              label="Nomor Telepon"
              placeholder="Masukkan nomor telepon aktif Anda"
              keyboardType="phone-pad"
              rules={{
                required: "Nomor telepon wajib di isi",
              }}
            />

            <InputTeks
              name="jumlah_tanggungan"
              label="Jumlah Tanggungan"
              placeholder="Masukkan jumlah tanggungan Anda"
              autoFocus
              rules={{
                required: "Jumlah tanggungan wajib di isi",
                valueAsNumber: true,
              }}
            />
          </View>
        </View>

        <View>
          <Text className="mb-1 text-xl font-semibold">Data Perusahaan</Text>
          <Text className="text-justify text-neutral-500">
            Silakan isi data berikut untuk melakukan pemesanan unit. Data akan
            digunakan sebagai dasar proses lanjutan seperti pembayaran dan
            verifikasi.
          </Text>
          <View className="mt-4 gap-4">
            <InputTeks
              name="nama_perusahaan"
              label="Nama Perusahaan"
              placeholder="Masukkan nama perusahaan Anda bekerja"
              autoFocus
              rules={{
                required: "Nama perusahaan wajib di isi",
              }}
            />

            <InputTeks
              name="alamat_perusahaan"
              label="Alamat Perusahaan"
              placeholder="Masukkan alamat perusahaan Anda bekerja"
              autoFocus
              rules={{
                required: "Alamat perusahaan wajib di isi",
              }}
            />

            <InputTeks
              name="nomor_telepon_perusahaan"
              label="Nomor Telepon Perusahaan"
              placeholder="Masukkan nomor telepon perusahaan Anda bekerja"
              autoFocus
              rules={{
                required: "Nomor telepon perusahaan wajib di isi",
              }}
            />

            <InputTeks
              name="nama_atasan"
              label="Nama Atasan"
              placeholder="Masukkan nama atasan Anda"
              autoFocus
              rules={{
                required: "Nama atasan wajib di isi",
              }}
            />

            <InputTeks
              name="nomor_telepon_atasan"
              label="Nomor Telepon Atasan"
              placeholder="Masukkan nomor telepon atasan Anda bekerja"
              autoFocus
              rules={{
                required: "Nomor atasan wajib di isi",
              }}
            />

            <InputTeks
              name="jabatan"
              label="Jabatan"
              placeholder="Masukkan jabatan Anda diperusahaan"
              autoFocus
              rules={{
                required: "Jabatan wajib di isi",
              }}
            />

            <InputTeks
              name="gaji_perbulan"
              label="Gaji Perbulan"
              placeholder="Masukkan gaji perbulan Anda"
              autoFocus
              rules={{
                required: "Gaji perbulan wajib di isi",
                valueAsNumber: true,
              }}
            />

            <InputTeks
              name="total_pendapatan_perbulan"
              label="Total Pendapatan Perbulan"
              placeholder="Masukkan total pendapatan perbulan Anda"
              autoFocus
              rules={{
                required: "Total pendapatan perbulan wajib di isi",
                valueAsNumber: true,
              }}
            />
          </View>
        </View>
      </View>
    </FormProvider>
  );
};

export default FormulirVerifikasi;
