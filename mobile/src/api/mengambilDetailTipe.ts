import axiosClient from "@my-libs/axiosClient";
import { QueryFunctionContext } from "@tanstack/react-query";

const mengambilDetailTipe = async ({
  queryKey: [_, idTipe],
}: QueryFunctionContext) => {
  const response = await axiosClient.get(`tipe/${idTipe}`);
  return response.data;
};

export default mengambilDetailTipe;
