import axiosClient from "@/src/libs/axiosClient";
import { authStore } from "@/src/stores/authStore";
import { MaterialIcons } from "@expo/vector-icons";
import { Tabs } from "expo-router";
import { useEffect } from "react";

const TabsLayout = () => {
  const setUser = authStore((state) => state.setUser);

  useEffect(() => {
    const getUser = async () => {
      const user = (await axiosClient.get("user")).data;
      console.log(user);

      setUser(user);
    };
    getUser();
  }, []);

  return (
    <Tabs screenOptions={{ headerShown: false }}>
      <Tabs.Screen
        name="beranda"
        options={{
          title: "Beranda",
          tabBarIcon: ({ color, size }) => (
            <MaterialIcons name="home" color={color} size={size} />
          ),
        }}
      />
      <Tabs.Screen
        name="daftar-booking"
        options={{
          title: "Daftar Booking",
          tabBarIcon: ({ color, size }) => (
            <MaterialIcons name="bookmark" color={color} size={size} />
          ),
        }}
      />
      <Tabs.Screen
        name="daftar-harga"
        options={{
          title: "Daftar Harga",
          tabBarIcon: ({ color, size }) => (
            <MaterialIcons name="table-view" color={color} size={size} />
          ),
        }}
      />
      <Tabs.Screen
        name="profil"
        options={{
          title: "Profil",
          tabBarIcon: ({ color, size }) => (
            <MaterialIcons name="person" color={color} size={size} />
          ),
        }}
      />
    </Tabs>
  );
};

export default TabsLayout;
