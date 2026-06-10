import React from 'react';
import { View, Text, StyleSheet, ScrollView, Alert } from 'react-native';
import ProductCard from './ProductCard';

const productsData = [
  { id: '1', name: 'Tai nghe Bluetooth', price: '1.500.000đ', image: 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&q=80' },
  { id: '2', name: 'Đồng hồ thông minh', price: '3.200.000đ', image: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500&q=80' },
  { id: '3', name: 'Bàn phím cơ', price: '2.100.000đ', image: 'https://images.unsplash.com/photo-1595225476474-87563907a212?w=500&q=80' },
  { id: '4', name: 'Chuột Gaming', price: '850.000đ', image: 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=500&q=80' },
  { id: '5', name: 'Loa Bluetooth Sony', price: '2.400.000đ', image: 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=500&q=80' },
  { id: '6', name: 'Sạc dự phòng 20W', price: '450.000đ', image: 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=500&q=80' }
];

export default function ShopLayout2() {
  const handleBuy = (productName: string) => {
    Alert.alert('Thành công', `Bạn đã chọn mua: ${productName}`);
  };

  return (
    <View style={styles.container}>
      <Text style={styles.headerTitle}>🛍️ Cách 2: Dùng Component (Props)</Text>
      <ScrollView showsVerticalScrollIndicator={false} contentContainerStyle={styles.grid}>
        {productsData.map(product => (
          <ProductCard
            key={product.id}
            name={product.name}
            price={product.price}
            image={product.image}
            onPressBuy={() => handleBuy(product.name)}
          />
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
  }
});
