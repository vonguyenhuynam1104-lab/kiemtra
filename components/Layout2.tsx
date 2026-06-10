
import React from 'react';
import { View, Text, StyleSheet } from 'react-native';

/**
 * Bài 2: Thiết kế layout gồm 3 vùng bằng nhau theo hướng ngang (row)
 *
 * - Đặt flexDirection: 'row' để xếp các vùng theo chiều ngang
 * - Dùng flex: 1 cho mỗi vùng để chia đều chiều rộng
 */
export default function Layout2() {
  return (
    <View style={styles.container}>
      {/* Vùng 1 */}
      <View style={[styles.section, styles.section1]}>
        <Text style={styles.label}>Vùng 1</Text>
        <Text style={styles.desc}>flex: 1{'\n'}row</Text>
      </View>

      {/* Vùng 2 */}
      <View style={[styles.section, styles.section2]}>
        <Text style={styles.label}>Vùng 2</Text>
        <Text style={styles.desc}>flex: 1{'\n'}row</Text>
      </View>

      {/* Vùng 3 */}
      <View style={[styles.section, styles.section3]}>
        <Text style={styles.label}>Vùng 3</Text>
        <Text style={styles.desc}>flex: 1{'\n'}row</Text>
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    flexDirection: 'row', // Hướng ngang
    backgroundColor: '#0f0f1a',
    padding: 8,
  },
  section: {
    flex: 1, // Mỗi vùng chiếm 1/3 chiều rộng
    justifyContent: 'center',
    alignItems: 'center',
    margin: 8,
    borderRadius: 12,
  },
  section1: {
    backgroundColor: '#7c3aed',
    shadowColor: '#7c3aed',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.5,
    shadowRadius: 10,
    elevation: 8,
  },
  section2: {
    backgroundColor: '#db2777',
    shadowColor: '#db2777',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.5,
    shadowRadius: 10,
    elevation: 8,
  },
  section3: {
    backgroundColor: '#059669',
    shadowColor: '#059669',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.5,
    shadowRadius: 10,
    elevation: 8,
  },
  label: {
    fontSize: 20,
    fontWeight: '800',
    color: '#ffffff',
    marginBottom: 6,
    letterSpacing: 1,
  },
  desc: {
    fontSize: 12,
    color: 'rgba(255,255,255,0.75)',
    textAlign: 'center',
  },
});
