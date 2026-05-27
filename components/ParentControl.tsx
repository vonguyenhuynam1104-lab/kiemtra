import React, { useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  StatusBar,
  SafeAreaView,
} from 'react-native';
import LightControl from './LightControl';

export default function ParentControl() {
  const [isOn, setIsOn] = useState<boolean>(false);
  const [brightness, setBrightness] = useState<number>(50);

  const handleToggle   = () => setIsOn(p => !p);
  const handleIncrease = () => setBrightness(p => Math.min(p + 10, 100));
  const handleDecrease = () => setBrightness(p => Math.max(p - 10, 0));

  return (
    <SafeAreaView style={s.safe}>
      <StatusBar barStyle="light-content" backgroundColor="#111827" />

      {/* ── App header ── */}
      <View style={s.header}>
        <Text style={s.headerTitle}>💡 Light Control</Text>
        <View style={[s.dot, isOn ? s.dotOn : s.dotOff]} />
      </View>

      <ScrollView contentContainerStyle={s.body} showsVerticalScrollIndicator={false}>

        {/* ══ COMPONENT CHA ══ */}
        <View style={s.card}>
          <Text style={s.cardLabel}>COMPONENT CHA</Text>

          <View style={s.row}>
            <Text style={s.rowKey}>Trạng thái đèn</Text>
            <Text style={[s.rowVal, isOn ? s.green : s.red]}>
              {isOn ? '● BẬT' : '● TẮT'}
            </Text>
          </View>

          <View style={s.row}>
            <Text style={s.rowKey}>Độ sáng hiện tại</Text>
            <Text style={s.rowVal}>{brightness}%</Text>
          </View>

          {/* mini bar */}
          <View style={s.bar}>
            <View style={[s.barFill, {
              width: `${brightness}%` as any,
              backgroundColor: isOn ? '#FBBF24' : '#374151',
            }]} />
          </View>
        </View>

        {/* ══ COMPONENT CON ══ */}
        <LightControl
          isOn={isOn}
          brightness={brightness}
          onToggle={handleToggle}
          onIncrease={handleIncrease}
          onDecrease={handleDecrease}
        />

      </ScrollView>
    </SafeAreaView>
  );
}

const s = StyleSheet.create({
  safe: { flex: 1, backgroundColor: '#111827' },

  // header
  header: {
    flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between',
    paddingHorizontal: 20, paddingVertical: 14,
    borderBottomWidth: 1, borderColor: '#1F2937',
  },
  headerTitle: { fontSize: 18, fontWeight: '800', color: '#F9FAFB' },
  dot: { width: 10, height: 10, borderRadius: 5 },
  dotOn:  { backgroundColor: '#22C55E' },
  dotOff: { backgroundColor: '#EF4444' },

  body: { padding: 16, gap: 12, paddingBottom: 32 },

  // card
  card: {
    backgroundColor: '#1F2937', borderRadius: 16, padding: 16,
    borderWidth: 1, borderColor: '#374151',
  },
  cardLabel: {
    fontSize: 10, fontWeight: '700', color: '#4B5563',
    letterSpacing: 1.5, marginBottom: 12, fontFamily: 'monospace',
  },
  row: {
    flexDirection: 'row', justifyContent: 'space-between',
    alignItems: 'center', marginBottom: 8,
  },
  rowKey: { fontSize: 14, color: '#9CA3AF' },
  rowVal: { fontSize: 14, fontWeight: '700', color: '#F9FAFB' },
  green:  { color: '#22C55E' },
  red:    { color: '#EF4444' },

  bar: {
    height: 6, backgroundColor: '#374151',
    borderRadius: 3, overflow: 'hidden', marginTop: 4,
  },
  barFill: { height: '100%', borderRadius: 3 },
});
