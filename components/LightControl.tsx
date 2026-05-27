import React from 'react';
import { View, Text, TouchableOpacity, StyleSheet } from 'react-native';

interface LightControlProps {
  isOn: boolean;
  brightness: number;
  onToggle: () => void;
  onIncrease: () => void;
  onDecrease: () => void;
}

export default function LightControl({
  isOn, brightness, onToggle, onIncrease, onDecrease,
}: LightControlProps) {
  const canDec = isOn && brightness > 0;
  const canInc = isOn && brightness < 100;

  return (
    <View style={s.card}>
      <Text style={s.cardLabel}>COMPONENT CON</Text>

      {/* ── Bóng đèn ── */}
      <View style={s.bulbRow}>
        {/* Vòng sáng ngoài */}
        <View style={[s.glow, {
          opacity: isOn ? 0.18 + (brightness / 100) * 0.52 : 0,
        }]} />
        {/* Thân đèn */}
        <View style={[s.bulb, isOn ? s.bulbOn : s.bulbOff]}>
          <Text style={s.bulbIcon}>{isOn ? '💡' : '🔌'}</Text>
        </View>
      </View>

      <Text style={[s.bulbStatus, isOn ? s.green : s.red]}>
        {isOn ? `Đang sáng · ${brightness}%` : 'Đèn đang tắt'}
      </Text>

      {/* ── Thông tin nhận từ cha ── */}
      <View style={s.infoBox}>
        <Text style={s.infoTitle}>Nhận từ Component Cha</Text>
        <View style={s.infoRow}>
          <Text style={s.infoKey}>Trạng thái nhận được</Text>
          <Text style={[s.infoVal, isOn ? s.green : s.red]}>
            {isOn ? 'BẬT' : 'TẮT'}
          </Text>
        </View>
        <View style={s.sep} />
        <View style={s.infoRow}>
          <Text style={s.infoKey}>Độ sáng nhận được</Text>
          <Text style={s.infoVal}>{brightness}%</Text>
        </View>
        {/* Bar */}
        <View style={s.bar}>
          <View style={[s.barFill, {
            width: `${brightness}%` as any,
            backgroundColor: isOn ? '#FBBF24' : '#374151',
          }]} />
        </View>
      </View>

      {/* ── Nút bật/tắt ── */}
      <TouchableOpacity
        style={[s.toggleBtn, isOn ? s.btnRed : s.btnGreen]}
        onPress={onToggle} activeOpacity={0.8}
      >
        <Text style={s.toggleText}>{isOn ? '⏻  Tắt đèn' : '⏻  Bật đèn'}</Text>
      </TouchableOpacity>

      {/* ── Tăng / Giảm ── */}
      <View style={s.adjRow}>
        <TouchableOpacity
          style={[s.adjBtn, s.btnPurple, !canDec && s.disabled]}
          onPress={onDecrease} disabled={!canDec} activeOpacity={0.8}
        >
          <Text style={s.adjIcon}>−</Text>
          <Text style={s.adjLabel}>Giảm sáng</Text>
        </TouchableOpacity>

        <View style={s.adjCenter}>
          <Text style={[s.bigNum, isOn ? s.yellow : s.muted]}>{brightness}</Text>
          <Text style={s.pct}>%</Text>
        </View>

        <TouchableOpacity
          style={[s.adjBtn, s.btnAmber, !canInc && s.disabled]}
          onPress={onIncrease} disabled={!canInc} activeOpacity={0.8}
        >
          <Text style={s.adjIcon}>+</Text>
          <Text style={s.adjLabel}>Tăng sáng</Text>
        </TouchableOpacity>
      </View>

      {/* ── Cảnh báo ── */}
      {!isOn && (
        <View style={s.warn}>
          <Text style={s.warnText}>⚠️  Bật đèn để điều chỉnh độ sáng</Text>
        </View>
      )}
    </View>
  );
}

const s = StyleSheet.create({
  card: {
    backgroundColor: '#1F2937', borderRadius: 16, padding: 16,
    borderWidth: 1, borderColor: '#374151',
  },
  cardLabel: {
    fontSize: 10, fontWeight: '700', color: '#4B5563',
    letterSpacing: 1.5, marginBottom: 14, fontFamily: 'monospace',
    textAlign: 'center',
  },

  // Bóng đèn
  bulbRow: { alignItems: 'center', justifyContent: 'center', marginBottom: 6 },
  glow: {
    position: 'absolute',
    width: 120, height: 120, borderRadius: 60,
    backgroundColor: '#FDE68A',
  },
  bulb: {
    width: 80, height: 80, borderRadius: 40,
    alignItems: 'center', justifyContent: 'center',
  },
  bulbOn:  { backgroundColor: '#FEF3C7' },
  bulbOff: { backgroundColor: '#27272A', borderWidth: 1, borderColor: '#3F3F46' },
  bulbIcon: { fontSize: 38 },
  bulbStatus: {
    textAlign: 'center', fontSize: 13, fontWeight: '600',
    marginBottom: 14,
  },

  // Info box
  infoBox: {
    backgroundColor: '#111827', borderRadius: 12, padding: 12,
    marginBottom: 12, borderWidth: 1, borderColor: '#1F2937',
  },
  infoTitle: {
    fontSize: 10, color: '#6366F1', fontWeight: '700',
    letterSpacing: 0.8, marginBottom: 10,
  },
  infoRow: {
    flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center',
  },
  infoKey:  { fontSize: 13, color: '#6B7280' },
  infoVal:  { fontSize: 13, fontWeight: '700', color: '#F9FAFB' },
  sep:      { height: 1, backgroundColor: '#1F2937', marginVertical: 8 },
  bar:      { height: 6, backgroundColor: '#1F2937', borderRadius: 3, overflow: 'hidden', marginTop: 10 },
  barFill:  { height: '100%', borderRadius: 3 },

  // Toggle
  toggleBtn: {
    paddingVertical: 14, borderRadius: 14,
    alignItems: 'center', marginBottom: 10,
  },
  btnGreen: { backgroundColor: '#16A34A' },
  btnRed:   { backgroundColor: '#DC2626' },
  toggleText: { fontSize: 15, fontWeight: '700', color: '#fff' },

  // Adj row
  adjRow: { flexDirection: 'row', alignItems: 'center', gap: 8, marginBottom: 10 },
  adjBtn: {
    flex: 1, paddingVertical: 13, borderRadius: 14,
    alignItems: 'center', gap: 2,
  },
  btnPurple: { backgroundColor: '#7C3AED' },
  btnAmber:  { backgroundColor: '#D97706' },
  disabled:  { backgroundColor: '#27272A', opacity: 0.4 },
  adjIcon:   { fontSize: 20, color: '#fff', fontWeight: '800', lineHeight: 24 },
  adjLabel:  { fontSize: 11, color: '#fff', fontWeight: '600' },

  adjCenter: { width: 64, alignItems: 'center' },
  bigNum:    { fontSize: 30, fontWeight: '800', lineHeight: 34 },
  yellow:    { color: '#FBBF24' },
  muted:     { color: '#374151' },
  pct:       { fontSize: 12, color: '#6B7280', fontWeight: '600' },

  // Colors
  green: { color: '#22C55E' },
  red:   { color: '#EF4444' },

  // Warn
  warn: {
    backgroundColor: '#1C1207', borderRadius: 10, padding: 10,
    borderWidth: 1, borderColor: '#78350F', alignItems: 'center',
  },
  warnText: { fontSize: 12, color: '#FCD34D', fontWeight: '600' },
});
