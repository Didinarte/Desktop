import React, { useState } from "react";
import { View, TextInput, Text, TouchableOpacity } from "react-native";
import API from "../api/api";

export default function AddProductScreen({ navigation }) {
  const [nombre, setNombre] = useState("");
  const [categoria, setCategoria] = useState("");
  const [cantidad, setCantidad] = useState("");
  const [precio, setPrecio] = useState("");

  const handleAdd = async () => {
    try {
      await API.post("/productos", { nombre, categoria, cantidad, precio });
      alert("Producto agregado");
      navigation.goBack();
    } catch (error) {
      alert("Error al guardar producto");
    }
  };

  return (
    <View className="flex-1 justify-center px-6 bg-white">
      <Text className="text-2xl font-bold text-center mb-6">Nuevo Producto</Text>
      <TextInput className="border rounded p-3 mb-3" placeholder="Nombre" value={nombre} onChangeText={setNombre} />
      <TextInput className="border rounded p-3 mb-3" placeholder="Categoría" value={categoria} onChangeText={setCategoria} />
      <TextInput className="border rounded p-3 mb-3" placeholder="Cantidad" keyboardType="numeric" value={cantidad} onChangeText={setCantidad} />
      <TextInput className="border rounded p-3 mb-3" placeholder="Precio" keyboardType="numeric" value={precio} onChangeText={setPrecio} />
      <TouchableOpacity onPress={handleAdd} className="bg-green-600 py-3 rounded">
        <Text className="text-white text-center font-bold">Guardar</Text>
      </TouchableOpacity>
    </View>
  );
}
