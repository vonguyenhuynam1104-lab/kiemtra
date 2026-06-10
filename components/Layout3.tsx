import React from 'react';
import { View, Text, StyleSheet, Image } from 'react-native';

export default function Layout3() {
  return (
    <View style={styles.container}>
      {/* HEADER: gồm logo và banner */}
      <View style={styles.header}>
        <View style={styles.logo}>
          {/* Logo được truyền vào vùng logo */}
          <Image 
            source={require('../assets/images/logo.png')} 
            style={styles.imageContain} 
          />
        </View>
        <View style={styles.banner}>
          {/* Ảnh banner được truyền vào vùng banner */}
          <Image 
            source={require('../assets/images/banner.png')} 
            style={styles.imageCover} 
          />
        </View>
      </View>

      {/* BODY: gồm sidebar và content */}
      <View style={styles.body}>
        <View style={styles.sidebar}>
          <Text style={styles.textDark}>Sidebar</Text>
        </View>
        <View style={styles.content}>
          <Text style={styles.textDark}>Content</Text>
        </View>
      </View>

      {/* FOOTER: Chính sách bảo mật và mạng xã hội */}
      <View style={styles.footer}>
        <View style={styles.socialIcons}>
          <Text style={styles.icon}>🌐</Text>
          <Text style={styles.icon}>📘</Text>
          <Text style={styles.icon}>📸</Text>
          <Text style={styles.icon}>▶️</Text>
        </View>
        <Text style={styles.policyText}>Chính sách bảo mật</Text>
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    flexDirection: 'column', // Hướng dọc từ trên xuống (Header -> Body -> Footer)
  },
  
  /* --- HEADER --- */
  header: {
    flex: 2, // Tỉ lệ chiều cao của Header
    flexDirection: 'row', // Logo và Banner nằm ngang
  },
  logo: {
    flex: 2, // Tỉ lệ chiều rộng của Logo
    backgroundColor: '#897cae',
    justifyContent: 'center',
    alignItems: 'center',
    padding: 10,
  },
  banner: {
    flex: 5, // Tỉ lệ chiều rộng của Banner
    backgroundColor: '#5d7639',
  },
  imageContain: {
    width: '100%',
    height: '100%',
    resizeMode: 'contain',
  },
  imageCover: {
    width: '100%',
    height: '100%',
    resizeMode: 'cover',
  },

  /* --- BODY --- */
  body: {
    flex: 6, // Tỉ lệ chiều cao của Body
    flexDirection: 'row', // Sidebar và Content nằm ngang
  },
  sidebar: {
    flex: 2, // Tỉ lệ chiều rộng của Sidebar
    backgroundColor: '#0cc2e2',
    justifyContent: 'center',
    alignItems: 'center',
  },
  content: {
    flex: 5, // Tỉ lệ chiều rộng của Content
    backgroundColor: '#d1ef28',
    justifyContent: 'center',
    alignItems: 'center',
  },

  /* --- FOOTER --- */
  footer: {
    flex: 1.5, // Tỉ lệ chiều cao của Footer
    backgroundColor: '#ff6b6b',
    flexDirection: 'column', // Xếp icon và chữ dọc
    justifyContent: 'center',
    alignItems: 'center',
  },
  textDark: {
    fontSize: 22,
    fontWeight: 'bold',
    color: '#333333',
  },
  socialIcons: {
    flexDirection: 'row',
    marginBottom: 8,
  },
  icon: {
    fontSize: 28,
    marginHorizontal: 12,
  },
  policyText: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#ffffff',
    textDecorationLine: 'underline',
  }
});
