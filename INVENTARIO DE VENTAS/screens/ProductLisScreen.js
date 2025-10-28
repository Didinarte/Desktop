import React, { useEffect, useState } from "react";
import { View, Text, FlatList, TouchableOpacity } from "react-native";
import API from "../api/api";

export default function ProductListScreen({ navigation }) {
  const [productos, setProductos] = useState([]);

  const cargar = async () => {
    const res = await API.get("/productos");
    setProductos(res.data);
  };

  useEffect(() => {
    const unsubscribe = navigation.addListener("focus", cargar);
    return unsubscribe;
  }, [navigation]);

  return (
    <View className="flex-1 bg-gray-100 p-4">
      <Text className="text-2xl font-bold mb-3">📦 Inventario</Text>

      <FlatList
        data={productos}
        keyExtractor={(item) => item.id.toString()}
        renderItem={({ item }) => (
          <View className="bg-white p-3 mb-2 rounded shadow">
            <Text className="text-lg font-bold">{item.nombre}</Text>
            <Text>Categoría: {item.categoria}</Text>
            <Text>Cantidad: {item.cantidad}</Text>
            <Text>Precio: ${item.precio}</Text>
          </View>
        )}
      />

      <TouchableOpacity
        onPress={() => navigation.navigate("AgregarProducto")}
        className="bg-blue-600 py-3 rounded mt-3"
      >
        <Text className="text-white text-center font-bold">+ Agregar Producto</Text>
      </TouchableOpacity>
    </View>
  );
}
