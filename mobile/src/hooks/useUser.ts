import { useQuery } from "@tanstack/react-query";
import axiosClient from "../libs/axiosClient";

export const useUser = () => {
  return useQuery({
    queryKey: ["user"],
    queryFn: async () => {
      const response = await axiosClient.get("user");
      return response.data;
    },
  });
};
