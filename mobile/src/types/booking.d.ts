export type Booking = {
  id: number;
  biaya: number;
  metodePelunasan: string;
  batasPembayaran: Date;
  status: string;
  createdAt: string;
  unit: {
    id: number;
    nama: string;
    foto: string;
    tipe: {
      nama: string;
      harga: number;
      luasBangunan: number;
      luasTanah: number;
    };
    blok: {
      nama: string;
    };
    pemasaran: {
      nama: string;
      foto: string;
      nomorTelepon: string;
    };
  };
  pembayaranBerhasil: {
    id: number;
  };
};
