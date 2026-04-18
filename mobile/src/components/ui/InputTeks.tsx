import React from "react";
import {
  Controller,
  FieldValues,
  Path,
  RegisterOptions,
  useFormContext,
} from "react-hook-form";
import { Text, TextInput, type TextInputProps, View } from "react-native";

type PropertiInput<T extends FieldValues = FieldValues> = TextInputProps & {
  name: Path<T>;
  label?: string;
  rules?: RegisterOptions<T, Path<T>>;
};

function InputTeks<T extends FieldValues = FieldValues>({
  name,
  label,
  rules,
  ...rest
}: PropertiInput<T>) {
  const { control } = useFormContext<T>();

  return (
    <View>
      <Controller
        control={control}
        name={name}
        rules={rules}
        render={({
          field: { onChange, onBlur, value },
          fieldState: { error },
        }) => (
          <View className="gap-1">
            {label && <Text className="font-semibold">{label}</Text>}
            <TextInput
              className="rounded-lg border border-neutral-200 bg-neutral-100 px-4"
              onChangeText={onChange}
              onBlur={onBlur}
              value={value}
              {...rest}
            />
            {error && (
              <Text className="text-sm text-red-600">
                {error.message?.toString()}
              </Text>
            )}
          </View>
        )}
      />
    </View>
  );
}

export default InputTeks;
