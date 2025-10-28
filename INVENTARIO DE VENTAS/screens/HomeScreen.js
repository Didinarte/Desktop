import React, { useState } from 'react';
import { View, Text, FlatList, StyleSheet } from 'react-native';
import productsData from '../data/products.json';

export default function HomeScreen() {
  const [products, setProducts] = useState(productsData);

  return (
    <View style={styles.container}>
      <Text style={styles.title}>Inventario de Productos</Text>
      <FlatList
        data={products}
        keyExtractor={(item) => item.id.toString()}
        renderItem={({ item }) => (
          <Text>{item.name} - ${item.price} - Stock: {item.stock}</Text>
        )}
      />
    </View>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, padding: 20 },
  title: { fontSize: 22, fontWeight: 'bold', marginBottom: 10 },
});
