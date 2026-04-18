import { useQuery } from "@tanstack/react-query";
import { mengambilBooking } from "../api/mengambilBooking";

export const useBooking = () => {
  return useQuery({
    queryKey: ["booking"],
    queryFn: mengambilBooking,
  });
};
