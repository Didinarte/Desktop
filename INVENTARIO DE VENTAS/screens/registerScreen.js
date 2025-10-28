import React, { useState } from "react";
import { View, TextInput, Text, TouchableOpacity } from "react-native";
import API from "../api/api";

export default function RegisterScreen({ navigation }) {
  const [nombre, setNombre] = useState("");
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");

  const handleRegister = async () => {
    try {
      await API.post("/usuarios/register", { nombre, email, password });
      alert("Registro exitoso, ahora inicia sesión");
      navigation.navigate("Login");
    } catch (error) {
      alert("Error al registrar usuario");
    }
  };

  return (
    <View className="flex-1 justify-center px-6 bg-white">
      <Text className="text-2xl font-bold text-center mb-6">Crear Cuenta</Text>
      <TextInput className="border rounded p-3 mb-3" placeholder="Nombre" value={nombre} onChangeText={setNombre} />
      <TextInput className="border rounded p-3 mb-3" placeholder="Correo" value={email} onChangeText={setEmail} />
      <TextInput className="border rounded p-3 mb-3" placeholder="Contraseña" secureTextEntry value={password} onChangeText={setPassword} />
      <TouchableOpacity onPress={handleRegister} className="bg-green-600 py-3 rounded">
        <Text className="text-white text-center font-bold">Registrarme</Text>
      </TouchableOpacity>
    </View>
  );
}
