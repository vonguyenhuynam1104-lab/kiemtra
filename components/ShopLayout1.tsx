import React from 'react';
import { View, Text, StyleSheet, Image, TouchableOpacity, ScrollView } from 'react-native';

const products = [
  { id: '1', name: 'Tai nghe Bluetooth', price: '1.500.000đ', image: 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&q=80' },
  { id: '2', name: 'Đồng hồ thông minh', price: '3.200.000đ', image: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500&q=80' },
  { id: '3', name: 'Bàn phím cơ', price: '2.100.000đ', image: 'https://images.unsplash.com/photo-1595225476474-87563907a212?w=500&q=80' },
  { id: '4', name: 'Chuột Gaming', price: '850.000đ', image: 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=500&q=80' },
  { id: '5', name: 'Loa Bluetooth Sony', price: '2.400.000đ', image: 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=500&q=80' },
  { id: '6', name: 'Sạc dự phòng 20W', price: '450.000đ', image: 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=500&q=80' }
];

export default function ShopLayout1() {
  return (
    <View style={styles.container}>
      <Text style={styles.headerTitle}>🛍️ Cách 1: Dùng Mảng (Map)</Text>
      <ScrollView showsVerticalScrollIndicator={false} contentContainerStyle={styles.grid}>
        {products.map(product => (
          <View key={product.id} style={styles.card}>
            <Image source={{ uri: product.image }} style={styles.image} />
            <Text style={styles.name} numberOfLines={1}>{product.name}</Text>
            <Text style={styles.price}>{product.price}</Text>
            <TouchableOpacity style={styles.button} activeOpacity={0.8}>
              <Text style={styles.buttonText}>Mua ngay</Text>
            </TouchableOpacity>
          </View>
        ))}
      </ScrollView>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#0f0f1a',
    paddingTop: 16,
  },
  headerTitle: {
    fontSize: 20,
    fontWeight: '800',
    color: '#ffffff',
    marginLeft: 16,
    marginBottom: 16,
    letterSpacing: 0.5,
  },
  grid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    justifyContent: 'space-between',
    paddingHorizontal: 16,
    paddingBottom: 24,
  },
  card: {
    width: '48%',
    backgroundColor: '#1a1a2e',
    borderRadius: 16,
    padding: 12,
    marginBottom: 16,
    borderWidth: 1,
    borderColor: 'rgba(108,60,225,0.2)',
    shadowColor: '#6c3ce1',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.15,
    shadowRadius: 10,
    elevation: 5,
  },
  image: {
    width: '100%',
    height: 120,
    borderRadius: 12,
    marginBottom: 12,
    backgroundColor: '#0d0d22',
  },
  name: {
    color: '#ffffff',
    fontSize: 14,
    fontWeight: '700',
    marginBottom: 4,
  },
  price: {
    color: '#0cc2e2',
    fontSize: 15,
    fontWeight: '800',
    marginBottom: 12,
  },
  button: {
    backgroundColor: '#6c3ce1',
    borderRadius: 8,
    paddingVertical: 10,
    alignItems: 'center',
  },
  buttonText: {
    color: '#ffffff',
    fontSize: 13,
    fontWeight: '700',
    textTransform: 'uppercase',
  }
});
