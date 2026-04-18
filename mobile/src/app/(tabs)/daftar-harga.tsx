import React from "react";
import { ScrollView, Text, View } from "react-native";

const priceList = [
  {
    tipe: "TYPE 30/60",
    harga: 150500000,
    uangMuka: 7500000,
    bookingFee: 500000,
    plafonKPR: 142975000,
    angsuran: [2752500, 1543500, 1149000, 956500],
  },
  {
    tipe: "TYPE 30/60 (E 2-38 / G-36)",
    harga: 150500000,
    uangMuka: 7500000,
    bookingFee: 500000,
    plafonKPR: 142975000,
    angsuran: [2752500, 1543500, 1149000, 956500],
  },
  {
    tipe: "TYPE 30/60 (E-1/39 / G E-2)",
    harga: 150500000,
    uangMuka: 7500000,
    bookingFee: 1000000,
    plafonKPR: 142975000,
    angsuran: [2752500, 1543500, 1149000, 956500],
  },
  {
    tipe: "TYPE 30/60 (G-15 / G-6)",
    harga: 150500000,
    uangMuka: 7500000,
    bookingFee: 1000000,
    plafonKPR: 142975000,
    angsuran: [2752500, 1543500, 1149000, 956500],
  },
];

const formatRupiah = (value: number) =>
  value.toLocaleString("id-ID", { style: "currency", currency: "IDR" });

const PriceListTable = () => {
  return (
    <View
      style={{
        marginTop: 30,
        padding: 10,
        backgroundColor: "#fff",
        borderRadius: 10,
        elevation: 2,
      }}
    >
      <Text
        style={{
          fontSize: 16,
          fontWeight: "bold",
          textAlign: "center",
          marginBottom: 10,
        }}
      >
        Daftar Harga BTN - Bumi Purwadadi Indah
      </Text>
      <ScrollView horizontal>
        <View>
          {/* Header */}
          <View
            style={{
              flexDirection: "row",
              borderBottomWidth: 1,
              borderColor: "#ccc",
              paddingBottom: 6,
            }}
          >
            {[
              "Tipe",
              "Harga Jual",
              "Uang Muka",
              "Booking Fee",
              "Plafond KPR",
              "5 Tahun",
              "10 Tahun",
              "15 Tahun",
              "20 Tahun",
            ].map((head, idx) => (
              <Text
                key={idx}
                style={{ width: 120, fontWeight: "bold", fontSize: 12 }}
              >
                {head}
              </Text>
            ))}
          </View>

          {/* Data */}
          {priceList.map((item, index) => (
            <View
              key={index}
              style={{
                flexDirection: "row",
                borderBottomWidth: 1,
                borderColor: "#eee",
                paddingVertical: 4,
              }}
            >
              <Text style={{ width: 120, fontSize: 12 }}>{item.tipe}</Text>
              <Text style={{ width: 120, fontSize: 12 }}>
                {formatRupiah(item.harga)}
              </Text>
              <Text style={{ width: 120, fontSize: 12 }}>
                {formatRupiah(item.uangMuka)}
              </Text>
              <Text style={{ width: 120, fontSize: 12 }}>
                {formatRupiah(item.bookingFee)}
              </Text>
              <Text style={{ width: 120, fontSize: 12 }}>
                {formatRupiah(item.plafonKPR)}
              </Text>
              {item.angsuran.map((a, i) => (
                <Text key={i} style={{ width: 120, fontSize: 12 }}>
                  {formatRupiah(a)}
                </Text>
              ))}
            </View>
          ))}
        </View>
      </ScrollView>
    </View>
  );
};

export default PriceListTable;
