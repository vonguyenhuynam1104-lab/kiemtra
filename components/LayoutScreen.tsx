import React, { useState } from 'react';
import {
  View,
  Text,
  TouchableOpacity,
  StyleSheet,
  SafeAreaView,
  StatusBar,
  ScrollView,
} from 'react-native';
import Layout1 from '@/components/Layout1';
import Layout2 from '@/components/Layout2';
import Layout3 from '@/components/Layout3';
import ShopLayout1 from '@/components/ShopLayout1';
import ShopLayout2 from '@/components/ShopLayout2';

/**
 * Màn hình chính - Bài thực hành thiết kế Layout trong React Native
 */
export default function LayoutScreen() {
  const [activeTab, setActiveTab] = useState<1 | 2 | 3 | 4 | 5>(3); // Default to Layout 3

  const tabs = [
    { id: 1, label: 'Bài 1', sublabel: 'Dọc' },
    { id: 2, label: 'Bài 2', sublabel: 'Ngang' },
    { id: 3, label: 'Bài 3', sublabel: 'Full' },
    { id: 4, label: 'Shop 1', sublabel: 'Mảng' },
    { id: 5, label: 'Shop 2', sublabel: 'Props' },
  ];

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="light-content" backgroundColor="#0f0f1a" />

      {/* Tab Bar */}
      <View style={styles.tabBar}>
        <Text style={styles.tabBarTitle}>🎨 Thiết kế Layout - React Native</Text>
        <ScrollView horizontal showsHorizontalScrollIndicator={false} contentContainerStyle={styles.tabRow}>
          {tabs.map((tab) => (
            <TouchableOpacity
              key={tab.id}
              style={[styles.tab, activeTab === tab.id && styles.tabActive]}
              onPress={() => setActiveTab(tab.id as 1 | 2 | 3 | 4 | 5)}
              activeOpacity={0.7}
            >
              <Text
                style={[
                  styles.tabLabel,
                  activeTab === tab.id && styles.tabLabelActive,
                ]}
              >
                {tab.label}
              </Text>
              <Text
                style={[
                  styles.tabSublabel,
                  activeTab === tab.id && styles.tabSublabelActive,
                ]}
              >
                {tab.sublabel}
              </Text>
            </TouchableOpacity>
          ))}
        </ScrollView>
      </View>

      {/* Content Area */}
      <View style={styles.content}>
        {activeTab === 1 && <Layout1 />}
        {activeTab === 2 && <Layout2 />}
        {activeTab === 3 && <Layout3 />}
        {activeTab === 4 && <ShopLayout1 />}
        {activeTab === 5 && <ShopLayout2 />}
      </View>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: '#0f0f1a',
  },
  tabBar: {
    backgroundColor: '#12122a',
    paddingTop: 10,
    paddingBottom: 8,
    borderBottomWidth: 1,
    borderBottomColor: 'rgba(108,60,225,0.4)',
  },
  tabBarTitle: {
    color: '#c4b5fd',
    fontSize: 13,
    fontWeight: '700',
    letterSpacing: 0.5,
    marginBottom: 8,
    textAlign: 'center',
  },
  tabRow: {
    flexDirection: 'row',
    gap: 8,
    paddingHorizontal: 12,
  },
  tab: {
    paddingVertical: 8,
    paddingHorizontal: 16,
    borderRadius: 10,
    backgroundColor: 'rgba(255,255,255,0.05)',
    alignItems: 'center',
    borderWidth: 1,
    borderColor: 'rgba(108,60,225,0.2)',
    minWidth: 80,
  },
  tabActive: {
    backgroundColor: '#6c3ce1',
    borderColor: '#6c3ce1',
    shadowColor: '#6c3ce1',
    shadowOffset: { width: 0, height: 3 },
    shadowOpacity: 0.5,
    shadowRadius: 8,
    elevation: 6,
  },
  tabLabel: {
    color: 'rgba(255,255,255,0.5)',
    fontSize: 14,
    fontWeight: '700',
  },
  tabLabelActive: {
    color: '#ffffff',
  },
  tabSublabel: {
    color: 'rgba(255,255,255,0.3)',
    fontSize: 10,
    textAlign: 'center',
    marginTop: 2,
  },
  tabSublabelActive: {
    color: 'rgba(255,255,255,0.8)',
  },
  content: {
    flex: 1,
  },
});
