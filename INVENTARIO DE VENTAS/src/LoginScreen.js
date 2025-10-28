import React, { useState, useContext } from "react";
import { View, TextInput, Text, TouchableOpacity } from "react-native";
import API from "../api/api";
import { AuthContext } from "../context/AuthContext";

export default function LoginScreen({ navigation }) {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const { login } = useContext(AuthContext);

  const handleLogin = async () => {
    try {
      const res = await API.post("/usuarios/login", { email, password });
      login(res.data);
    } catch (error) {
      alert("Credenciales incorrectas");
    }
  };

  return (
    <View className="flex-1 justify-center px-6 bg-white">
      <Text className="text-2xl font-bold text-center mb-6">Iniciar Sesión</Text>
      <TextInput
        className="border rounded p-3 mb-3"
        placeholder="Correo"
        value={email}
        onChangeText={setEmail}
      />
      <TextInput
        className="border rounded p-3 mb-3"
        placeholder="Contraseña"
        secureTextEntry
        value={password}
        onChangeText={setPassword}
      />
      <TouchableOpacity
        onPress={handleLogin}
        className="bg-blue-600 py-3 rounded"
      >
        <Text className="text-white text-center font-bold">Entrar</Text>
      </TouchableOpacity>

      <TouchableOpacity onPress={() => navigation.navigate("Register")} className="mt-4">
        <Text className="text-center text-blue-600">Crear una cuenta</Text>
      </TouchableOpacity>
    </View>
  );
}
