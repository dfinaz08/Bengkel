import axiosClient from "../libs/axiosClient";

export const mengambilBooking = async () => {
  const response = await axiosClient.get("booking");
  return response.data;
};
