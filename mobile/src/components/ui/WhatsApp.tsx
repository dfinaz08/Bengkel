import { Image, Linking, TouchableOpacity } from "react-native";

type PropertiWhatsApp = {
  nomorTelepon: string;
};

const WhatsApp = ({ nomorTelepon }: PropertiWhatsApp) => {
  const beralihKeWhatsApp = () => {
    const url = `https://wa.me/${nomorTelepon}`;
    Linking.openURL(url);
  };

  return (
    <TouchableOpacity onPress={beralihKeWhatsApp}>
      <Image
        className="size-12 rounded-full"
        source={require("@my-assets/images/whatsapp-logo.png")}
        resizeMode="cover"
      />
    </TouchableOpacity>
  );
};

export default WhatsApp;
