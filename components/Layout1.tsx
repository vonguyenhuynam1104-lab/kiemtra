
import React from 'react';
import { View, Text, StyleSheet } from 'react-native';

/**
 * Bài 1: Thiết kế layout gồm 3 vùng bằng nhau theo hướng mặc định (dọc - column)
 * 
 * - Hướng mặc định của Flexbox trong RN là column (dọc)
 * - Dùng flex: 1 cho mỗi vùng để chia đều không gian
 */
export default function Layout1() {
  return (
    <View style={styles.container}>
      {/* Vùng 1 */}
      <View style={[styles.section, styles.section1]}>
        <Text style={styles.label}>Vùng 1</Text>
        <Text style={styles.desc}>flex: 1 | flexDirection: column (mặc định)</Text>
      </View>

      {/* Vùng 2 */}
      <View style={[styles.section, styles.section2]}>
        <Text style={styles.label}>Vùng 2</Text>
        <Text style={styles.desc}>flex: 1 | Chiều cao bằng nhau</Text>
      </View>

      {/* Vùng 3 */}
      <View style={[styles.section, styles.section3]}>
        <Text style={styles.label}>Vùng 3</Text>
        <Text style={styles.desc}>flex: 1 | Ba vùng chia đều màn hình</Text>
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    flexDirection: 'column', // Hướng dọc (mặc định)
    backgroundColor: '#0f0f1a',
  },
  section: {
    flex: 1, // Mỗi vùng chiếm 1/3 không gian
    justifyContent: 'center',
    alignItems: 'center',
    margin: 8,
    borderRadius: 12,
  },
  section1: {
    backgroundColor: '#6c3ce1',
    shadowColor: '#6c3ce1',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.5,
    shadowRadius: 10,
    elevation: 8,
  },
  section2: {
    backgroundColor: '#2563eb',
    shadowColor: '#2563eb',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.5,
    shadowRadius: 10,
    elevation: 8,
  },
  section3: {
    backgroundColor: '#0891b2',
    shadowColor: '#0891b2',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.5,
    shadowRadius: 10,
    elevation: 8,
  },
  label: {
    fontSize: 24,
    fontWeight: '800',
    color: '#ffffff',
    marginBottom: 8,
    letterSpacing: 1,
  },
  desc: {
    fontSize: 13,
    color: 'rgba(255,255,255,0.75)',
    textAlign: 'center',
    paddingHorizontal: 20,
  },
});
