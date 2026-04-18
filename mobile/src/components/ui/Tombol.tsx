import {
  Text,
  TouchableOpacity,
  type TouchableOpacityProps,
} from "react-native";

type PropertiTombol = {
  title: string;
  loading?: boolean;
} & TouchableOpacityProps;

const Tombol = ({
  title,
  loading,
  onPress,
  className,
  ...props
}: PropertiTombol) => {
  return (
    <TouchableOpacity
      className={`rounded-lg bg-blue-500 p-3 ${className}`}
      onPress={onPress}
      disabled={loading}
      {...props}
    >
      <Text className="text-center font-semibold text-neutral-50">
        {loading ? "Memuat" : title}
      </Text>
    </TouchableOpacity>
  );
};

export default Tombol;
