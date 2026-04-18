import axiosClient from "@my-libs/axiosClient";
import { QueryFunctionContext } from "@tanstack/react-query";

const mengambilDetailUnit = async ({
  queryKey: [_, idUnit],
}: QueryFunctionContext) => {
  const response = await axiosClient.get(`unit/${idUnit}`);
  return response.data;
};

export default mengambilDetailUnit;
