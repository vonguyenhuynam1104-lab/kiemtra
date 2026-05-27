import React from 'react';
import { StyleSheet, Text, View, SafeAreaView } from 'react-native';

export default function Bai1Screen() {
  return (
    <SafeAreaView style={styles.container}>
      <View style={styles.card}>
        <Text style={styles.greeting}>Hello,</Text>
        <Text style={styles.name}>Huy Nam</Text>
      </View>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#0F172A', // Slate 900
    justifyContent: 'center',
    alignItems: 'center',
  },
  card: {
    padding: 40,
    borderRadius: 24,
    backgroundColor: '#1E293B', // Slate 800
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 10 },
    shadowOpacity: 0.3,
    shadowRadius: 20,
    elevation: 10,
    alignItems: 'center',
    borderWidth: 1,
    borderColor: 'rgba(255, 255, 255, 0.1)',
  },
  greeting: {
    fontSize: 24,
    color: '#94A3B8', // Slate 400
    fontWeight: '300',
    letterSpacing: 1,
  },
  name: {
    fontSize: 48,
    color: '#38BDF8', // Sky 400
    fontWeight: '800',
    marginTop: 8,
  },
});
