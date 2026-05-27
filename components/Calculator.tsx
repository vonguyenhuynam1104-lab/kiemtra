import React, { useState } from 'react';
import {
  StyleSheet,
  Text,
  TextInput,
  TouchableOpacity,
  View,
  ScrollView,
  KeyboardAvoidingView,
  Platform,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';

export default function Calculator() {
  const [numA, setNumA] = useState<string>('');
  const [numB, setNumB] = useState<string>('');
  const [activeOp, setActiveOp] = useState<'add' | 'sub' | 'mul' | 'div' | null>(null);

  // Chuyển đổi chuỗi nhập vào thành số thực
  const a = numA !== '' ? parseFloat(numA) : NaN;
  const b = numB !== '' ? parseFloat(numB) : NaN;

  const isReady = !isNaN(a) && !isNaN(b);

  // Định dạng số hiển thị cho đẹp
  const formatNumber = (num: number): string => {
    if (Number.isInteger(num)) {
      return num.toString();
    }
    // Giới hạn tối đa 4 chữ số thập phân cho gọn
    return parseFloat(num.toFixed(4)).toString();
  };

  // Tính kết quả dựa trên phép toán đang chọn
  const getOpResult = () => {
    if (!isReady || !activeOp) return null;
    switch (activeOp) {
      case 'add':
        return {
          label: 'Phép Cộng (+)',
          equation: `${formatNumber(a)} + ${formatNumber(b)}`,
          value: formatNumber(a + b),
          color: '#10B981', // Emerald 500
          bgColor: '#ECFDF5', // Emerald 50
          borderColor: '#A7F3D0',
        };
      case 'sub':
        return {
          label: 'Phép Trừ (-)',
          equation: `${formatNumber(a)} - ${formatNumber(b)}`,
          value: formatNumber(a - b),
          color: '#F59E0B', // Amber 500
          bgColor: '#FFFBEB', // Amber 50
          borderColor: '#FDE68A',
        };
      case 'mul':
        return {
          label: 'Phép Nhân (×)',
          equation: `${formatNumber(a)} × ${formatNumber(b)}`,
          value: formatNumber(a * b),
          color: '#6366F1', // Indigo 500
          bgColor: '#EEF2F6', // Slate/Indigo light
          borderColor: '#C7D2FE',
        };
      case 'div':
        if (b === 0) {
          return {
            label: 'Phép Chia (÷)',
            equation: `${formatNumber(a)} ÷ 0`,
            value: 'Lỗi chia cho 0',
            isError: true,
            color: '#EF4444', // Red 500
            bgColor: '#FEF2F2', // Red 50
            borderColor: '#FCA5A5',
          };
        }
        return {
          label: 'Phép Chia (÷)',
          equation: `${formatNumber(a)} ÷ ${formatNumber(b)}`,
          value: formatNumber(a / b),
          color: '#0EA5E9', // Sky 500
          bgColor: '#F0F9FF', // Sky 50
          borderColor: '#BAE6FD',
        };
      default:
        return null;
    }
  };

  const currentResult = getOpResult();

  // So sánh hai số
  const isGreater = isReady && a > b;
  const isLess = isReady && a < b;
  const isEqual = isReady && a === b;

  // Reset dữ liệu
  const handleReset = () => {
    setNumA('');
    setNumB('');
    setActiveOp(null);
  };

  return (
    <KeyboardAvoidingView
      behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
      style={styles.keyboardContainer}
    >
      <ScrollView contentContainerStyle={styles.scrollContainer} keyboardShouldPersistTaps="handled">
        <View style={styles.card}>
          <View style={styles.header}>
            <View style={styles.iconWrapper}>
              <Ionicons name="calculator" size={28} color="#FFFFFF" />
            </View>
            <View style={styles.headerTextContainer}>
              <Text style={styles.headerTitle}>Máy Tính Song Hành</Text>
              <Text style={styles.headerSubtitle}>Nhập a, b và chọn phép tính phù hợp</Text>
            </View>
          </View>

          {/* Form Nhập Số */}
          <View style={styles.inputSection}>
            <View style={styles.inputGroup}>
              <Text style={styles.inputLabel}>
                Số <Text style={{ color: '#4F46E5', fontWeight: '800' }}>a</Text>
              </Text>
              <View style={styles.textInputWrapper}>
                <Ionicons name="create-outline" size={20} color="#94A3B8" style={styles.inputIcon} />
                <TextInput
                  style={styles.textInput}
                  placeholder="Nhập số a..."
                  placeholderTextColor="#94A3B8"
                  value={numA}
                  onChangeText={(val) => {
                    setNumA(val.replace(/[^0-9.-]/g, ''));
                  }}
                  keyboardType="numeric"
                />
              </View>
            </View>

            <View style={styles.inputGroup}>
              <Text style={styles.inputLabel}>
                Số <Text style={{ color: '#0EA5E9', fontWeight: '800' }}>b</Text>
              </Text>
              <View style={styles.textInputWrapper}>
                <Ionicons name="create-outline" size={20} color="#94A3B8" style={styles.inputIcon} />
                <TextInput
                  style={styles.textInput}
                  placeholder="Nhập số b..."
                  placeholderTextColor="#94A3B8"
                  value={numB}
                  onChangeText={(val) => {
                    setNumB(val.replace(/[^0-9.-]/g, ''));
                  }}
                  keyboardType="numeric"
                />
              </View>
            </View>
          </View>

          {/* RADIO OPTIONS SELECTOR (QUAY LẠI DẠNG RADIO CHUYÊN NGHIỆP) */}
          <Text style={styles.opSectionTitle}>Chọn Phép Tính:</Text>
          <View style={styles.radioGroup}>
            {/* Phép Cộng */}
            <TouchableOpacity
              style={[styles.radioItem, activeOp === 'add' && styles.radioItemActiveAdd]}
              onPress={() => setActiveOp('add')}
              activeOpacity={0.7}
            >
              <View style={styles.radioLabelGroup}>
                <View style={[styles.radioOuterCircle, activeOp === 'add' && { borderColor: '#10B981' }]}>
                  {activeOp === 'add' && <View style={[styles.radioInnerCircle, { backgroundColor: '#10B981' }]} />}
                </View>
                <View style={[styles.optionIconContainer, { backgroundColor: '#ECFDF5' }]}>
                  <Ionicons name="add" size={18} color="#10B981" />
                </View>
                <Text style={[styles.radioText, activeOp === 'add' && styles.radioTextActiveAdd]}>
                  Phép Cộng (+)
                </Text>
              </View>
            </TouchableOpacity>

            {/* Phép Trừ */}
            <TouchableOpacity
              style={[styles.radioItem, activeOp === 'sub' && styles.radioItemActiveSub]}
              onPress={() => setActiveOp('sub')}
              activeOpacity={0.7}
            >
              <View style={styles.radioLabelGroup}>
                <View style={[styles.radioOuterCircle, activeOp === 'sub' && { borderColor: '#F59E0B' }]}>
                  {activeOp === 'sub' && <View style={[styles.radioInnerCircle, { backgroundColor: '#F59E0B' }]} />}
                </View>
                <View style={[styles.optionIconContainer, { backgroundColor: '#FFFBEB' }]}>
                  <Ionicons name="remove" size={18} color="#F59E0B" />
                </View>
                <Text style={[styles.radioText, activeOp === 'sub' && styles.radioTextActiveSub]}>
                  Phép Trừ (-)
                </Text>
              </View>
            </TouchableOpacity>

            {/* Phép Nhân */}
            <TouchableOpacity
              style={[styles.radioItem, activeOp === 'mul' && styles.radioItemActiveMul]}
              onPress={() => setActiveOp('mul')}
              activeOpacity={0.7}
            >
              <View style={styles.radioLabelGroup}>
                <View style={[styles.radioOuterCircle, activeOp === 'mul' && { borderColor: '#6366F1' }]}>
                  {activeOp === 'mul' && <View style={[styles.radioInnerCircle, { backgroundColor: '#6366F1' }]} />}
                </View>
                <View style={[styles.optionIconContainer, { backgroundColor: '#EEF2F6' }]}>
                  <Ionicons name="close" size={18} color="#6366F1" />
                </View>
                <Text style={[styles.radioText, activeOp === 'mul' && styles.radioTextActiveMul]}>
                  Phép Nhân (×)
                </Text>
              </View>
            </TouchableOpacity>

            {/* Phép Chia */}
            <TouchableOpacity
              style={[styles.radioItem, activeOp === 'div' && styles.radioItemActiveDiv]}
              onPress={() => setActiveOp('div')}
              activeOpacity={0.7}
            >
              <View style={styles.radioLabelGroup}>
                <View style={[styles.radioOuterCircle, activeOp === 'div' && { borderColor: '#0EA5E9' }]}>
                  {activeOp === 'div' && <View style={[styles.radioInnerCircle, { backgroundColor: '#0EA5E9' }]} />}
                </View>
                <View style={[styles.optionIconContainer, { backgroundColor: '#F0F9FF' }]}>
                  <Text style={{ fontSize: 18, color: '#0EA5E9', fontWeight: '800', lineHeight: 18 }}>÷</Text>
                </View>
                <Text style={[styles.radioText, activeOp === 'div' && styles.radioTextActiveDiv]}>
                  Phép Chia (÷)
                </Text>
              </View>
            </TouchableOpacity>
          </View>

          {/* Nút Tiện Ích */}
          <View style={styles.buttonRow}>
            <TouchableOpacity style={styles.btnReset} onPress={handleReset} activeOpacity={0.8}>
              <Ionicons name="refresh" size={18} color="#EF4444" style={{ marginRight: 6 }} />
              <Text style={styles.btnResetText}>Xóa Trắng</Text>
            </TouchableOpacity>
          </View>
        </View>

        {/* Khối kết quả */}
        {isReady && activeOp && currentResult ? (
          <View style={styles.resultsContainer}>
            {/* Kết Quả Phép Tính đã chọn */}
            <View style={[styles.resultsCard, { borderLeftWidth: 6, borderLeftColor: currentResult.color }]}>
              <View style={styles.sectionHeader}>
                <Ionicons name="checkmark-circle-outline" size={22} color={currentResult.color} />
                <Text style={[styles.sectionTitle, { color: currentResult.color }]}>
                  Kết Quả Đang Chọn
                </Text>
              </View>

              <View style={[styles.mainResultDisplay, { backgroundColor: currentResult.bgColor, borderColor: currentResult.borderColor }]}>
                <Text style={styles.displayLabel}>{currentResult.label}</Text>
                <Text style={styles.displayEquation}>{currentResult.equation}</Text>
                <Text style={[styles.displayValue, { color: currentResult.color }, currentResult.isError && { fontSize: 24 }]}>
                  {currentResult.value}
                </Text>
              </View>
            </View>

            {/* Kết Quả So Sánh */}
            <View style={styles.resultsCard}>
              <View style={styles.sectionHeader}>
                <Ionicons name="git-compare-outline" size={20} color="#0EA5E9" />
                <Text style={styles.sectionTitle}>Kết Quả So Sánh</Text>
              </View>

              {/* Tóm tắt bằng lời */}
              <View style={styles.summaryBox}>
                <Ionicons name="bulb" size={20} color="#F59E0B" style={{ marginRight: 10 }} />
                <Text style={styles.summaryText}>
                  {isGreater && (
                    <>Số <Text style={styles.boldText}>a ({formatNumber(a)})</Text> lớn hơn số <Text style={styles.boldText}>b ({formatNumber(b)})</Text></>
                  )}
                  {isLess && (
                    <>Số <Text style={styles.boldText}>a ({formatNumber(a)})</Text> nhỏ hơn số <Text style={styles.boldText}>b ({formatNumber(b)})</Text></>
                  )}
                  {isEqual && (
                    <>Số <Text style={styles.boldText}>a ({formatNumber(a)})</Text> bằng số <Text style={styles.boldText}>b ({formatNumber(b)})</Text></>
                  )}
                </Text>
              </View>

              <View style={styles.comparisonList}>
                {/* a > b */}
                <View style={[styles.comparisonRow, isGreater && styles.activeCompareRow]}>
                  <View style={styles.compareLabelGroup}>
                    <Text style={[styles.compareMathText, isGreater && styles.activeCompareText]}>a &gt; b</Text>
                    <Text style={styles.compareDescText}>{formatNumber(a)} &gt; {formatNumber(b)}</Text>
                  </View>
                  <View style={[styles.statusBadge, isGreater ? styles.badgeTrue : styles.badgeFalse]}>
                    <Text style={[styles.badgeText, isGreater ? styles.badgeTextTrue : styles.badgeTextFalse]}>
                      {isGreater ? 'Đúng' : 'Sai'}
                    </Text>
                  </View>
                </View>

                {/* a < b */}
                <View style={[styles.comparisonRow, isLess && styles.activeCompareRow]}>
                  <View style={styles.compareLabelGroup}>
                    <Text style={[styles.compareMathText, isLess && styles.activeCompareText]}>a &lt; b</Text>
                    <Text style={styles.compareDescText}>{formatNumber(a)} &lt; {formatNumber(b)}</Text>
                  </View>
                  <View style={[styles.statusBadge, isLess ? styles.badgeTrue : styles.badgeFalse]}>
                    <Text style={[styles.badgeText, isLess ? styles.badgeTextTrue : styles.badgeTextFalse]}>
                      {isLess ? 'Đúng' : 'Sai'}
                    </Text>
                  </View>
                </View>

                {/* a = b */}
                <View style={[styles.comparisonRow, isEqual && styles.activeCompareRow]}>
                  <View style={styles.compareLabelGroup}>
                    <Text style={[styles.compareMathText, isEqual && styles.activeCompareText]}>a == b</Text>
                    <Text style={styles.compareDescText}>{formatNumber(a)} == {formatNumber(b)}</Text>
                  </View>
                  <View style={[styles.statusBadge, isEqual ? styles.badgeTrue : styles.badgeFalse]}>
                    <Text style={[styles.badgeText, isEqual ? styles.badgeTextTrue : styles.badgeTextFalse]}>
                      {isEqual ? 'Đúng' : 'Sai'}
                    </Text>
                  </View>
                </View>
              </View>
            </View>
          </View>
        ) : (
          <View style={styles.placeholderCard}>
            <Ionicons name="information-circle-outline" size={48} color="#94A3B8" />
            <Text style={styles.placeholderTitle}>Đang chờ phép tính</Text>
            <Text style={styles.placeholderSubtitle}>
              {!activeOp
                ? 'Vui lòng nhấn chọn một phép tính ở bảng các tùy chọn dạng Radio.'
                : 'Vui lòng nhập cả số a và số b để hiển thị kết quả.'}
            </Text>
          </View>
        )}
      </ScrollView>
    </KeyboardAvoidingView>
  );
}

const styles = StyleSheet.create({
  keyboardContainer: {
    flex: 1,
    backgroundColor: '#F1F5F9', // Slate 100
  },
  scrollContainer: {
    paddingVertical: 24,
    paddingHorizontal: 16,
    alignItems: 'center',
  },
  card: {
    width: '100%',
    maxWidth: 450,
    backgroundColor: '#FFFFFF',
    borderRadius: 24,
    padding: 24,
    marginBottom: 20,
    // Shadow mượt mà chuẩn premium
    shadowColor: '#0F172A',
    shadowOffset: { width: 0, height: 12 },
    shadowOpacity: 0.08,
    shadowRadius: 20,
    elevation: 4,
  },
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    marginBottom: 24,
  },
  iconWrapper: {
    width: 50,
    height: 50,
    borderRadius: 16,
    backgroundColor: '#4F46E5', // Indigo 600
    justifyContent: 'center',
    alignItems: 'center',
    shadowColor: '#4F46E5',
    shadowOffset: { width: 0, height: 6 },
    shadowOpacity: 0.3,
    shadowRadius: 10,
    elevation: 3,
  },
  headerTextContainer: {
    marginLeft: 16,
    flex: 1,
  },
  headerTitle: {
    fontSize: 20,
    fontWeight: '800',
    color: '#0F172A',
  },
  headerSubtitle: {
    fontSize: 13,
    color: '#64748B',
    marginTop: 2,
  },
  inputSection: {
    marginBottom: 16,
  },
  inputGroup: {
    marginBottom: 16,
  },
  inputLabel: {
    fontSize: 14,
    fontWeight: '700',
    color: '#334155',
    marginBottom: 8,
  },
  textInputWrapper: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#F8FAFC',
    borderWidth: 1,
    borderColor: '#E2E8F0',
    borderRadius: 14,
    paddingHorizontal: 14,
  },
  inputIcon: {
    marginRight: 10,
  },
  textInput: {
    flex: 1,
    height: 48,
    fontSize: 16,
    color: '#0F172A',
    fontWeight: '600',
  },
  opSectionTitle: {
    fontSize: 14,
    fontWeight: '700',
    color: '#334155',
    marginBottom: 12,
  },
  radioGroup: {
    gap: 10,
    marginBottom: 20,
  },
  radioItem: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    backgroundColor: '#F8FAFC',
    borderWidth: 1.5,
    borderColor: '#E2E8F0',
    borderRadius: 14,
    height: 52,
    paddingHorizontal: 16,
  },
  radioItemActiveAdd: {
    borderColor: '#10B981',
    backgroundColor: '#ECFDF5',
  },
  radioItemActiveSub: {
    borderColor: '#F59E0B',
    backgroundColor: '#FFFBEB',
  },
  radioItemActiveMul: {
    borderColor: '#6366F1',
    backgroundColor: '#EEF2F6',
  },
  radioItemActiveDiv: {
    borderColor: '#0EA5E9',
    backgroundColor: '#F0F9FF',
  },
  radioLabelGroup: {
    flexDirection: 'row',
    alignItems: 'center',
    flex: 1,
  },
  radioOuterCircle: {
    width: 20,
    height: 20,
    borderRadius: 10,
    borderWidth: 2,
    borderColor: '#CBD5E1',
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 12,
  },
  radioInnerCircle: {
    width: 10,
    height: 10,
    borderRadius: 5,
  },
  radioText: {
    fontSize: 15,
    fontWeight: '600',
    color: '#475569',
  },
  radioTextActiveAdd: {
    color: '#065F46',
    fontWeight: '800',
  },
  radioTextActiveSub: {
    color: '#B45309',
    fontWeight: '800',
  },
  radioTextActiveMul: {
    color: '#4F46E5',
    fontWeight: '800',
  },
  radioTextActiveDiv: {
    color: '#0369A1',
    fontWeight: '800',
  },
  optionIconContainer: {
    width: 32,
    height: 32,
    borderRadius: 8,
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 12,
  },
  buttonRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    gap: 12,
    borderTopWidth: 1,
    borderTopColor: '#F1F5F9',
    paddingTop: 16,
  },
  btnReset: {
    flex: 1,
    flexDirection: 'row',
    height: 46,
    borderRadius: 12,
    backgroundColor: '#FEF2F2',
    justifyContent: 'center',
    alignItems: 'center',
    borderWidth: 1,
    borderColor: '#FEE2E2',
  },
  btnResetText: {
    color: '#EF4444',
    fontSize: 14,
    fontWeight: '700',
  },
  placeholderCard: {
    width: '100%',
    maxWidth: 450,
    backgroundColor: '#FFFFFF',
    borderRadius: 24,
    padding: 30,
    alignItems: 'center',
    justifyContent: 'center',
    borderWidth: 2,
    borderColor: '#E2E8F0',
    borderStyle: 'dashed',
  },
  placeholderTitle: {
    fontSize: 16,
    fontWeight: '700',
    color: '#475569',
    marginTop: 12,
    marginBottom: 6,
  },
  placeholderSubtitle: {
    fontSize: 13,
    color: '#94A3B8',
    textAlign: 'center',
    lineHeight: 18,
  },
  resultsContainer: {
    width: '100%',
    maxWidth: 450,
  },
  resultsCard: {
    width: '100%',
    backgroundColor: '#FFFFFF',
    borderRadius: 24,
    padding: 20,
    marginBottom: 16,
    shadowColor: '#0F172A',
    shadowOffset: { width: 0, height: 12 },
    shadowOpacity: 0.05,
    shadowRadius: 20,
    elevation: 3,
  },
  sectionHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    marginBottom: 14,
    borderBottomWidth: 1,
    borderBottomColor: '#F1F5F9',
    paddingBottom: 8,
  },
  sectionTitle: {
    fontSize: 15,
    fontWeight: '800',
    marginLeft: 8,
  },
  mainResultDisplay: {
    borderRadius: 16,
    padding: 20,
    alignItems: 'center',
    borderWidth: 1,
  },
  displayLabel: {
    fontSize: 11,
    fontWeight: '700',
    color: '#64748B',
    textTransform: 'uppercase',
    letterSpacing: 0.5,
  },
  displayEquation: {
    fontSize: 16,
    color: '#334155',
    fontWeight: '600',
    marginVertical: 6,
  },
  displayValue: {
    fontSize: 34,
    fontWeight: '900',
  },
  summaryBox: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#FFFBEB', // Amber 50
    borderRadius: 14,
    paddingVertical: 12,
    paddingHorizontal: 16,
    marginBottom: 16,
    borderWidth: 1,
    borderColor: '#FEF3C7',
  },
  summaryText: {
    fontSize: 14,
    color: '#B45309', // Amber 700
    flex: 1,
    lineHeight: 20,
  },
  boldText: {
    fontWeight: '800',
  },
  comparisonList: {
    gap: 10,
  },
  comparisonRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingVertical: 12,
    paddingHorizontal: 16,
    backgroundColor: '#F8FAFC',
    borderRadius: 14,
    borderWidth: 1,
    borderColor: '#E2E8F0',
  },
  activeCompareRow: {
    backgroundColor: '#EFF6FF', // Blue 50
    borderColor: '#BFDBFE',
  },
  compareLabelGroup: {
    flex: 1,
  },
  compareMathText: {
    fontSize: 16,
    fontWeight: '800',
    color: '#475569',
  },
  activeCompareText: {
    color: '#1D4ED8', // Blue 700
  },
  compareDescText: {
    fontSize: 12,
    color: '#94A3B8',
    marginTop: 2,
  },
  statusBadge: {
    paddingVertical: 6,
    paddingHorizontal: 12,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
  },
  badgeTrue: {
    backgroundColor: '#D1FAE5', // Green 100
  },
  badgeFalse: {
    backgroundColor: '#FEE2E2', // Red 100
  },
  badgeText: {
    fontSize: 12,
    fontWeight: '800',
  },
  badgeTextTrue: {
    color: '#065F46', // Green 800
  },
  badgeTextFalse: {
    color: '#991B1B', // Red 800
  },
});
