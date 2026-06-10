import React from 'react';
import {
  StyleSheet,
  Text,
  View,
  ScrollView,
  TouchableOpacity,
  SafeAreaView,
  StatusBar,
  Platform,
} from 'react-native';
import { useRouter } from 'expo-router';
import { Ionicons } from '@expo/vector-icons';
import { useColorScheme } from '@/hooks/use-color-scheme';

interface NavigationItem {
  id: string;
  title: string;
  description: string;
  route: string;
  icon: keyof typeof Ionicons.glyphMap;
  tag: string;
  color: string;
  bgColor: string;
}

export default function DashboardScreen() {
  const router = useRouter();
  const colorScheme = useColorScheme();
  const isDark = colorScheme === 'dark';

  const menuItems: NavigationItem[] = [
    {
      id: 'sqlite',
      title: 'Quản Lý Cửa Hàng (SQLite)',
      description: 'Quản lý sản phẩm & danh mục liên kết khóa ngoại. Hỗ trợ CRUD, tìm kiếm và lọc khoảng giá.',
      route: '/sqlite',
      icon: 'server-outline',
      tag: 'SQLite DB / JOIN',
      color: '#4F46E5', // Indigo 600
      bgColor: '#EEF2FF', // Indigo 50
    },
    {
      id: 'calculator',
      title: 'Máy Tính Song Hành',
      description: 'Thực hiện phép toán cộng, trừ, nhân, chia. Tự động so sánh hai số a và b trực quan.',
      route: '/calculator',
      icon: 'calculator-outline',
      tag: 'Logic / Math',
      color: '#10B981', // Emerald 500
      bgColor: '#ECFDF5', // Emerald 50
    },
    {
      id: 'light',
      title: 'Điều Khiển Đèn Thông Minh',
      description: 'Đồng bộ hóa dữ liệu trạng thái Bật/Tắt và độ sáng giữa Component Cha và Con.',
      route: '/light',
      icon: 'bulb-outline',
      tag: 'State / Callback Props',
      color: '#F59E0B', // Amber 500
      bgColor: '#FFFBEB', // Amber 50
    },
    {
      id: 'layout',
      title: 'Thiết Kế Layout UI',
      description: 'Trực quan hóa layout hàng dọc, hàng ngang, giao diện website và dạng ô lưới Grid.',
      route: '/layout-demo',
      icon: 'color-palette-outline',
      tag: 'Layout / Flexbox',
      color: '#8B5CF6', // Violet 500
      bgColor: '#F5F3FF', // Violet 50
    },
    {
      id: 'ahihi',
      title: 'Truyền Dữ Liệu Cha-Con',
      description: 'Mô phỏng truyền dữ liệu 2 chiều giữa Cha và Con qua State & Callback function.',
      route: '/ahihi',
      icon: 'swap-horizontal-outline',
      tag: 'State / Inputs',
      color: '#0EA5E9', // Sky 500
      bgColor: '#F0F9FF', // Sky 50
    },
    {
      id: 'bai1',
      title: 'Bài Tập 1 (Hello Card)',
      description: 'Giao diện chào mừng tối giản với phong cách Slate màu sẫm và bo góc Card mềm mại.',
      route: '/bai1',
      icon: 'card-outline',
      tag: 'UI / Shadow',
      color: '#64748B', // Slate 500
      bgColor: '#F8FAFC', // Slate 50
    },
    {
      id: 'bai2',
      title: 'Bài Tập 2 (Props Greeting)',
      description: 'Chào mừng người dùng theo Props truyền vào và hiển thị Alert phản hồi nhanh.',
      route: '/bai2',
      icon: 'chatbubble-ellipses-outline',
      tag: 'Props / Alert',
      color: '#EC4899', // Pink 500
      bgColor: '#FDF2F8', // Pink 50
    },
  ];

  return (
    <SafeAreaView style={[styles.safeArea, isDark && styles.safeAreaDark]}>
      <StatusBar barStyle={isDark ? 'light-content' : 'dark-content'} />
      <ScrollView contentContainerStyle={styles.container} showsVerticalScrollIndicator={false}>
        
        {/* Header Section */}
        <View style={styles.header}>
          <View style={styles.headerTitleContainer}>
            <Text style={[styles.welcomeText, isDark && styles.textWhite]}>Xin chào 👋</Text>
            <Text style={[styles.userNameText, isDark && styles.textSky]}>Huy Nam</Text>
          </View>
          <View style={[styles.avatarContainer, isDark && styles.avatarContainerDark]}>
            <Text style={styles.avatarText}>HN</Text>
          </View>
        </View>

        {/* Dashboard Title & Stats */}
        <View style={[styles.heroCard, isDark && styles.heroCardDark]}>
          <View style={styles.heroLeft}>
            <Text style={styles.heroTitle}>Bảng Điều Hướng</Text>
            <Text style={styles.heroSubtitle}>Trung tâm quản lý các bài tập ứng dụng</Text>
            <View style={styles.badgeRow}>
              <View style={styles.heroBadge}>
                <Ionicons name="apps" size={12} color="#fff" />
                <Text style={styles.heroBadgeText}>{menuItems.length} Bài Tập</Text>
              </View>
              <View style={[styles.heroBadge, { backgroundColor: 'rgba(255,255,255,0.2)' }]}>
                <Ionicons name="checkmark-circle" size={12} color="#fff" />
                <Text style={styles.heroBadgeText}>Hoàn Thành</Text>
              </View>
            </View>
          </View>
          <View style={styles.heroRight}>
            <Ionicons name="compass" size={70} color="rgba(255, 255, 255, 0.25)" />
          </View>
        </View>

        {/* List Section Title */}
        <Text style={[styles.sectionTitle, isDark && styles.textWhite]}>
          Danh sách chức năng & Bài tập
        </Text>

        {/* List of Cards */}
        <View style={styles.gridContainer}>
          {menuItems.map((item) => {
            const itemBgColor = isDark ? '#1E293B' : '#FFFFFF';
            const itemBorderColor = isDark ? '#334155' : '#E2E8F0';
            const itemTagBg = isDark ? 'rgba(255,255,255,0.05)' : item.bgColor;
            const itemTagText = isDark ? '#94A3B8' : item.color;

            return (
              <TouchableOpacity
                key={item.id}
                style={[
                  styles.card,
                  {
                    backgroundColor: itemBgColor,
                    borderColor: itemBorderColor,
                  },
                ]}
                onPress={() => router.push(item.route as any)}
                activeOpacity={0.7}
              >
                {/* Left Side Icon Container */}
                <View
                  style={[
                    styles.iconContainer,
                    {
                      backgroundColor: isDark ? 'rgba(255, 255, 255, 0.05)' : item.bgColor,
                    },
                  ]}
                >
                  <Ionicons name={item.icon} size={24} color={item.color} />
                </View>

                {/* Card Content */}
                <View style={styles.cardContent}>
                  <View style={styles.cardHeader}>
                    <Text style={[styles.cardTitle, isDark && styles.textWhite]}>
                      {item.title}
                    </Text>
                    <Ionicons
                      name="chevron-forward"
                      size={16}
                      color={isDark ? '#475569' : '#94A3B8'}
                    />
                  </View>
                  <Text style={styles.cardDescription} numberOfLines={2}>
                    {item.description}
                  </Text>
                  
                  {/* Tag Indicator */}
                  <View style={[styles.tagContainer, { backgroundColor: itemTagBg }]}>
                    <Text style={[styles.tagText, { color: itemTagText }]}>
                      {item.tag}
                    </Text>
                  </View>
                </View>
              </TouchableOpacity>
            );
          })}
        </View>

        {/* Footer info */}
        <View style={styles.footer}>
          <Text style={styles.footerText}>Học phần Lập trình React Native</Text>
          <Text style={styles.footerVersion}>Phiên bản 1.0.0 • Lab Kiểm Tra</Text>
        </View>

      </ScrollView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: '#F8FAFC', // Light background
  },
  safeAreaDark: {
    backgroundColor: '#0F172A', // Dark Slate 900
  },
  container: {
    padding: 20,
    paddingBottom: 40,
  },
  header: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 20,
    marginTop: Platform.OS === 'ios' ? 10 : 20,
  },
  headerTitleContainer: {
    flexDirection: 'column',
  },
  welcomeText: {
    fontSize: 16,
    color: '#64748B',
    fontWeight: '500',
  },
  userNameText: {
    fontSize: 26,
    fontWeight: '900',
    color: '#0F172A',
    letterSpacing: -0.5,
  },
  textWhite: {
    color: '#FFFFFF',
  },
  textSky: {
    color: '#38BDF8',
  },
  avatarContainer: {
    width: 48,
    height: 48,
    borderRadius: 24,
    backgroundColor: '#4F46E5',
    justifyContent: 'center',
    alignItems: 'center',
    shadowColor: '#4F46E5',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.25,
    shadowRadius: 6,
    elevation: 4,
  },
  avatarContainerDark: {
    backgroundColor: '#38BDF8',
    shadowColor: '#38BDF8',
  },
  avatarText: {
    color: '#FFFFFF',
    fontWeight: '700',
    fontSize: 16,
  },
  heroCard: {
    backgroundColor: '#4F46E5', // Indigo 600
    borderRadius: 24,
    padding: 24,
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 28,
    shadowColor: '#4F46E5',
    shadowOffset: { width: 0, height: 10 },
    shadowOpacity: 0.3,
    shadowRadius: 15,
    elevation: 8,
  },
  heroCardDark: {
    backgroundColor: '#1E1B4B', // Deep indigo dark
    shadowColor: '#000000',
    borderWidth: 1,
    borderColor: 'rgba(99, 102, 241, 0.2)',
  },
  heroLeft: {
    flex: 1,
  },
  heroTitle: {
    color: '#FFFFFF',
    fontSize: 22,
    fontWeight: '800',
  },
  heroSubtitle: {
    color: 'rgba(255,255,255,0.8)',
    fontSize: 13,
    marginTop: 4,
    marginBottom: 16,
  },
  badgeRow: {
    flexDirection: 'row',
    gap: 8,
  },
  heroBadge: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: 'rgba(255,255,255,0.15)',
    paddingVertical: 4,
    paddingHorizontal: 8,
    borderRadius: 8,
    gap: 4,
  },
  heroBadgeText: {
    color: '#FFFFFF',
    fontSize: 10,
    fontWeight: '700',
  },
  heroRight: {
    marginLeft: 10,
  },
  sectionTitle: {
    fontSize: 16,
    fontWeight: '800',
    color: '#334155',
    marginBottom: 16,
    textTransform: 'uppercase',
    letterSpacing: 0.5,
  },
  gridContainer: {
    gap: 14,
  },
  card: {
    flexDirection: 'row',
    borderRadius: 20,
    borderWidth: 1,
    padding: 14,
    alignItems: 'center',
    shadowColor: '#000000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.02,
    shadowRadius: 4,
    elevation: 1,
  },
  iconContainer: {
    width: 50,
    height: 50,
    borderRadius: 14,
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 14,
  },
  cardContent: {
    flex: 1,
  },
  cardHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  cardTitle: {
    fontSize: 16,
    fontWeight: '700',
    color: '#1E293B',
    flex: 1,
    paddingRight: 6,
  },
  cardDescription: {
    fontSize: 12,
    color: '#64748B',
    marginTop: 4,
    lineHeight: 16,
  },
  tagContainer: {
    alignSelf: 'flex-start',
    paddingVertical: 2,
    paddingHorizontal: 8,
    borderRadius: 6,
    marginTop: 8,
  },
  tagText: {
    fontSize: 10,
    fontWeight: '700',
  },
  footer: {
    marginTop: 40,
    alignItems: 'center',
    justifyContent: 'center',
  },
  footerText: {
    fontSize: 12,
    color: '#94A3B8',
    fontWeight: '500',
  },
  footerVersion: {
    fontSize: 10,
    color: '#CBD5E1',
    marginTop: 2,
  },
});
