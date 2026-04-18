import "@my-assets/css/global.css";
import { authStore } from "@my-stores/authStore";
import { QueryClient, QueryClientProvider } from "@tanstack/react-query";
import { Stack } from "expo-router";

export default function RootLayout() {
  const queryClient = new QueryClient();

  const { isLoggedin, user } = authStore();

  return (
    <QueryClientProvider client={queryClient}>
      <Stack screenOptions={{ headerShown: false }}>
        <Stack.Protected guard={!isLoggedin}>
          <Stack.Screen name="(auth)" />
        </Stack.Protected>
        <Stack.Protected guard={isLoggedin}>
          <Stack.Protected guard={!!user?.profilTerlengkapi}>
            <Stack.Screen name="(tabs)" />
          </Stack.Protected>
          <Stack.Protected guard={!user?.profilTerlengkapi}>
            <Stack.Screen name="verifikasi" />
          </Stack.Protected>
        </Stack.Protected>
      </Stack>
    </QueryClientProvider>
  );
}
