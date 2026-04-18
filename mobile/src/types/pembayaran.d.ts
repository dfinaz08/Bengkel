export type Pembayaran = {
  id: number;
  orderId: string;
  booking: {
    id: number;
    biaya: number;
    metodePelunasan: string;
    tanggalBooking: Date;
    unit: {
      id: number;
      nama: string;
      foto: string;
      tipe: {
        id: number;
        nama: string;
        harga: number;
      };
      blok: {
        id: number;
        nama: string;
      };
      pemasaran: {
        id: number;
        nama: string;
        foto: string;
        nomorTelepon: string;
      };
    };
  };
};
