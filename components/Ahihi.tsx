import React, { useState } from 'react';
import { Alert, StyleSheet, Text, TextInput, TouchableOpacity, View, ScrollView } from 'react-native';

// Component Con (nhận props từ Cha và truyền callback ngược lại)
type ChildProps = {
  nameFromFather: string;
  ageFromFather: string;
  onUpdateFatherData: (newName: string, newAge: string) => void;
};

const ConComponent = ({ nameFromFather, ageFromFather, onUpdateFatherData }: ChildProps) => {
  const [newChildName, setNewChildName] = useState('');
  const [newChildAge, setNewChildAge] = useState('');

  const handleSendToParent = () => {
    if (!newChildName.trim() || !newChildAge.trim()) {
      Alert.alert('Thông báo', 'Vui lòng nhập đầy đủ thông tin mới cho cha!');
      return;
    }
    onUpdateFatherData(newChildName, newChildAge);
    // Xóa trắng input sau khi truyền dữ liệu thành công
    setNewChildName('');
    setNewChildAge('');
    Alert.alert('Thông báo', 'Đã truyền dữ liệu thành công lên cha!');
  };

  return (
    <View style={styles.childContainer}>
      <Text style={styles.childTitle}>Con</Text>
      
      {/* Hiển thị dữ liệu nhận từ cha */}
      <View style={styles.displayBox}>
        <Text style={styles.displayLabel}>Tên nhận từ Cha:</Text>
        <Text style={styles.displayText}>{nameFromFather || '(Trống)'}</Text>
      </View>
      <View style={styles.displayBox}>
        <Text style={styles.displayLabel}>Tuổi nhận từ Cha:</Text>
        <Text style={styles.displayText}>{ageFromFather || '(Trống)'}</Text>
      </View>

      {/* Nhập dữ liệu mới để truyền lên cha */}
      <TextInput
        style={styles.textInput}
        placeholder="Nhập tên mới gửi cho cha..."
        placeholderTextColor="#94A3B8"
        value={newChildName}
        onChangeText={setNewChildName}
      />
      <TextInput
        style={styles.textInput}
        placeholder="Nhập tuổi mới gửi cho cha..."
        placeholderTextColor="#94A3B8"
        value={newChildAge}
        onChangeText={setNewChildAge}
        keyboardType="numeric"
      />

      {/* Nút bấm truyền dữ liệu */}
      <TouchableOpacity style={styles.childButton} onPress={handleSendToParent} activeOpacity={0.8}>
        <Text style={styles.buttonText}>Truyền dữ liệu lên Cha</Text>
      </TouchableOpacity>
    </View>
  );
};

// Component Cha (Component chính được export)
const Ahihi = () => {
  const [name, setName] = useState('');
  const [age, setAge] = useState('');

  const handlePrintResult = () => {
    if (!name.trim() || !age.trim()) {
      Alert.alert('Thông báo', 'Vui lòng nhập đầy đủ tên và tuổi!');
      return;
    }
    Alert.alert('Kết quả hiện tại của Cha', `Tên: ${name}\nTuổi: ${age}`);
  };

  const handleUpdateFromChild = (newName: string, newAge: string) => {
    setName(newName);
    setAge(newAge);
  };

  return (
    <ScrollView contentContainerStyle={styles.container} keyboardShouldPersistTaps="handled">
      <View style={styles.mobileWrapper}>
        {/* Phần của Cha */}
        <View style={styles.fatherSection}>
          <Text style={styles.fatherTitle}>Cha</Text>
          
          <TextInput
            style={styles.textInput}
            placeholder="Nhập tên của cha..."
            placeholderTextColor="#94A3B8"
            value={name}
            onChangeText={setName}
          />
          <TextInput
            style={styles.textInput}
            placeholder="Nhập tuổi của cha..."
            placeholderTextColor="#94A3B8"
            value={age}
            onChangeText={setAge}
            keyboardType="numeric"
          />

          <TouchableOpacity style={styles.fatherButton} onPress={handlePrintResult} activeOpacity={0.8}>
            <Text style={styles.buttonText}>In Kết Quả</Text>
          </TouchableOpacity>
        </View>

        {/* Phần của Con */}
        <ConComponent
          nameFromFather={name}
          ageFromFather={age}
          onUpdateFatherData={handleUpdateFromChild}
        />
      </View>
    </ScrollView>
  );
};

export default Ahihi;

const styles = StyleSheet.create({
  container: {
    flexGrow: 1,
    paddingVertical: 30,
    paddingHorizontal: 16,
    backgroundColor: '#F1F5F9', // Màu nền xám nhạt tinh tế (Slate 100)
    alignItems: 'center',
    justifyContent: 'center',
  },
  mobileWrapper: {
    width: '100%',
    maxWidth: 420, // Giới hạn kích thước như màn hình điện thoại
    alignSelf: 'center',
  },
  fatherSection: {
    width: '100%',
    backgroundColor: '#FFFFFF',
    borderRadius: 20,
    padding: 24,
    marginBottom: 20,
    // Hiệu ứng đổ bóng mượt mà, cao cấp
    shadowColor: '#0F172A',
    shadowOffset: { width: 0, height: 10 },
    shadowOpacity: 0.05,
    shadowRadius: 15,
    elevation: 3,
  },
  fatherTitle: {
    fontSize: 22,
    fontWeight: '800',
    color: '#0F172A', // Màu Slate 900
    marginBottom: 20,
    textAlign: 'center',
    letterSpacing: 0.5,
  },
  childContainer: {
    width: '100%',
    backgroundColor: '#FFFFFF',
    borderRadius: 20,
    padding: 24,
    // Hiệu ứng đổ bóng mượt mà, cao cấp
    shadowColor: '#0F172A',
    shadowOffset: { width: 0, height: 10 },
    shadowOpacity: 0.05,
    shadowRadius: 15,
    elevation: 3,
  },
  childTitle: {
    fontSize: 22,
    fontWeight: '800',
    color: '#0F172A',
    marginBottom: 20,
    textAlign: 'center',
    letterSpacing: 0.5,
  },
  displayBox: {
    width: '100%',
    backgroundColor: '#F8FAFC', // Slate 50
    borderRadius: 12,
    paddingVertical: 12,
    paddingHorizontal: 16,
    marginBottom: 12,
    borderLeftWidth: 4,
    borderLeftColor: '#4F46E5', // Accent màu Indigo cho dữ liệu từ Cha
  },
  displayLabel: {
    fontSize: 12,
    fontWeight: '600',
    color: '#64748B', // Slate 500
    textTransform: 'uppercase',
    marginBottom: 4,
    letterSpacing: 0.5,
  },
  displayText: {
    fontSize: 16,
    fontWeight: '700',
    color: '#1E293B', // Slate 800
  },
  textInput: {
    width: '100%',
    height: 50,
    backgroundColor: '#F8FAFC',
    borderWidth: 1,
    borderColor: '#E2E8F0', // Slate 200
    borderRadius: 12,
    paddingHorizontal: 16,
    fontSize: 15,
    color: '#0F172A',
    marginBottom: 14,
  },
  fatherButton: {
    width: '100%',
    backgroundColor: '#4F46E5', // Indigo 600
    height: 50,
    borderRadius: 12,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: 6,
    shadowColor: '#4F46E5',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.2,
    shadowRadius: 8,
    elevation: 2,
  },
  childButton: {
    width: '100%',
    backgroundColor: '#0F172A', // Slate 900 cực kỳ chuyên nghiệp
    height: 50,
    borderRadius: 12,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: 6,
    shadowColor: '#0F172A',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.2,
    shadowRadius: 8,
    elevation: 2,
  },
  buttonText: {
    color: '#FFFFFF',
    fontSize: 16,
    fontWeight: '700',
    letterSpacing: 0.3,
  },
});
