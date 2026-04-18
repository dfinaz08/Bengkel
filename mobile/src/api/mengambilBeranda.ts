import axiosClient from "@my-libs/axiosClient";

const mengambilBeranda = async () => {
  const response = await axiosClient.get("beranda");
  return response.data;
};

export default mengambilBeranda;
