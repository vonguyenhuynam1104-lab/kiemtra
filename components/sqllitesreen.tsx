import React, { useEffect, useRef, useState } from 'react';
import {
  View,
  Text,
  FlatList,
  StyleSheet,
  ActivityIndicator,
  Image,
  TouchableOpacity,
  Platform,
  Alert,
  Modal,
  TextInput,
  ScrollView,
  KeyboardAvoidingView,
  SafeAreaView,
  StatusBar,
  Dimensions,
} from 'react-native';

const SCREEN_WIDTH = Dimensions.get('window').width;
const BANNER_HEIGHT = 180;
import { Ionicons } from '@expo/vector-icons';
import {
  initDatabase,
  fetchCategories,
  fetchProducts,
  fetchUsers,
  getUserByCredentials,
  updateUser,
  deleteUser,
  createOrder,
  fetchAllOrders,
  fetchUserOrders,
  fetchOrderItems,
  updateOrderStatus,
  Category,
  Product,
  User,
  Order,
  OrderItem,
  addCategory,
  updateCategory,
  deleteCategory,
  addProduct,
  updateProduct,
  deleteProduct,
  searchProductsByNameOrCategory,
} from './database';

const randomImages = [
  'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400',
  'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400',
  'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400',
  'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=400',
  'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=400',
  'https://images.unsplash.com/photo-1560343090-f0409e92791a?w=400',
  'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400',
  'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400',
];

const bannerSlides = [
  {
    id: 1,
    image: 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=800',
    badge: '🔥 HOT DEAL',
    title: 'Thời Trang Hè 2025',
    subtitle: 'Giảm đến 50% toàn bộ sản phẩm',
    badgeColor: '#ef4444',
  },
  {
    id: 2,
    image: 'https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=800',
    badge: '✨ MỚI VỀ',
    title: 'Bộ Sưu Tập Mới',
    subtitle: 'Phong cách hiện đại – Chất lượng cao',
    badgeColor: '#8b5cf6',
  },
  {
    id: 3,
    image: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800',
    badge: '👟 TRENDING',
    title: 'Giày & Phụ Kiện',
    subtitle: 'Hàng nghìn mẫu giày hot nhất 2025',
    badgeColor: '#f59e0b',
  },
  {
    id: 4,
    image: 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=800',
    badge: '🎁 ƯU ĐÃI',
    title: 'Túi Xách Cao Cấp',
    subtitle: 'Miễn phí vận chuyển cho đơn từ 500k',
    badgeColor: '#10b981',
  },
];

export default function SqliteScreen() {
  // --- Khai báo các State quản lý phiên đăng nhập ---
  const [currentUser, setCurrentUser] = useState<User | null>(null);
  const [authMode, setAuthMode] = useState<'login' | 'register'>('login');
  const [usernameInput, setUsernameInput] = useState('');
  const [passwordInput, setPasswordInput] = useState('');
  const [confirmPasswordInput, setConfirmPasswordInput] = useState('');

  // --- States quản lý dữ liệu chính ---
  const [categories, setCategories] = useState<Category[]>([]);
  const [products, setProducts] = useState<Product[]>([]);
  const [users, setUsers] = useState<User[]>([]);
  const [orders, setOrders] = useState<Order[]>([]);
  const [loading, setLoading] = useState(true);

  // --- States quản lý tab hoạt động ---
  const [adminTab, setAdminTab] = useState<'products' | 'categories' | 'users' | 'orders'>('products');
  const [userTab, setUserTab] = useState<'shop' | 'cart' | 'history' | 'profile'>('shop');

  // --- States cho Giỏ hàng (Customer) ---
  const [cart, setCart] = useState<{ product: Product; quantity: number }[]>([]);
  const [checkoutFullName, setCheckoutFullName] = useState('');
  const [checkoutPhone, setCheckoutPhone] = useState('');
  const [checkoutAddress, setCheckoutAddress] = useState('');

  // --- States cho Hồ sơ cá nhân (Customer) ---
  const [profileFullName, setProfileFullName] = useState('');
  const [profilePhone, setProfilePhone] = useState('');
  const [profileAddress, setProfileAddress] = useState('');
  const [profilePassword, setProfilePassword] = useState('');

  // --- States cho CRUD Modals (Admin) ---
  const [modalVisible, setModalVisible] = useState(false);
  const [modalType, setModalType] = useState<'product' | 'category'>('product');
  const [modalMode, setModalMode] = useState<'add' | 'edit'>('add');
  const [selectedId, setSelectedId] = useState<number | null>(null);

  // States cho Form Product
  const [prodName, setProdName] = useState('');
  const [prodPrice, setProdPrice] = useState('');
  const [prodImg, setProdImg] = useState('');
  const [prodCategoryId, setProdCategoryId] = useState<number | null>(null);

  // States cho Form Category
  const [catName, setCatName] = useState('');

  // --- States cho Modal xem chi tiết Đơn hàng ---
  const [orderDetailVisible, setOrderDetailVisible] = useState(false);
  const [selectedOrder, setSelectedOrder] = useState<Order | null>(null);
  const [selectedOrderItems, setSelectedOrderItems] = useState<OrderItem[]>([]);
  const [updatingOrderStatusState, setUpdatingOrderStatusState] = useState(false);

  // --- States cho chức năng Tìm kiếm & Lọc Sản phẩm ---
  const [searchKeyword, setSearchKeyword] = useState('');
  const [searchResults, setSearchResults] = useState<Product[] | null>(null);
  const [isSearching, setIsSearching] = useState(false);

  type PriceRange = 'all' | 'under200' | '200to500' | '500to1000' | 'over1000';
  const [priceRange, setPriceRange] = useState<PriceRange>('all');

  // --- States & Refs cho Banner Carousel ---
  const [bannerIndex, setBannerIndex] = useState(0);
  const bannerScrollRef = useRef<ScrollView>(null);

  // --- State cho trang chi tiết sản phẩm ---
  const [selectedProduct, setSelectedProduct] = useState<Product | null>(null);
  const [productDetailVisible, setProductDetailVisible] = useState(false);
  const [detailQty, setDetailQty] = useState(1);

  const priceRanges: { key: PriceRange; label: string; min: number; max: number }[] = [
    { key: 'all',        label: 'Tất cả',     min: 0,       max: Infinity },
    { key: 'under200',  label: 'Dưới 200k',  min: 0,       max: 200000 },
    { key: '200to500',  label: '200k–500k',  min: 200000,  max: 500000 },
    { key: '500to1000', label: '500k–1tr',   min: 500000,  max: 1000000 },
    { key: 'over1000',  label: 'Trên 1tr',   min: 1000000, max: Infinity },
  ];

  // --- Auto-scroll Banner ---
  useEffect(() => {
    const timer = setInterval(() => {
      const nextIndex = (bannerIndex + 1) % bannerSlides.length;
      setBannerIndex(nextIndex);
      bannerScrollRef.current?.scrollTo({
        x: nextIndex * SCREEN_WIDTH,
        animated: true,
      });
    }, 3500);
    return () => clearInterval(timer);
  }, [bannerIndex]);

  // --- Hàm nạp toàn bộ dữ liệu ---
  const loadAllData = async () => {
    try {
      const cats = await fetchCategories();
      const prods = await fetchProducts();
      setCategories(cats);
      setProducts(prods);

      if (currentUser) {
        if (currentUser.role === 'admin') {
          const usrs = await fetchUsers();
          const ords = await fetchAllOrders();
          setUsers(usrs);
          setOrders(ords);
        } else {
          const ords = await fetchUserOrders(currentUser.id);
          setOrders(ords);
        }
      }
    } catch (error) {
      console.error('Lỗi tải dữ liệu SQLite:', error);
    } finally {
      setLoading(false);
    }
  };

  // Khởi tạo Database ban đầu
  useEffect(() => {
    initDatabase(() => {
      loadAllData();
    });
  }, [currentUser]);

  // Cập nhật thông tin checkout & profile khi đăng nhập
  useEffect(() => {
    if (currentUser) {
      setCheckoutFullName(currentUser.fullName || '');
      setCheckoutPhone(currentUser.phone || '');
      setCheckoutAddress(currentUser.address || '');

      setProfileFullName(currentUser.fullName || '');
      setProfilePhone(currentUser.phone || '');
      setProfileAddress(currentUser.address || '');
      setProfilePassword(currentUser.password || '');
    }
  }, [currentUser]);

  // --- XỬ LÝ ĐĂNG NHẬP / ĐĂNG KÝ ---
  const handleLogin = async () => {
    if (!usernameInput.trim() || !passwordInput.trim()) {
      Alert.alert('Lỗi', 'Vui lòng nhập tên tài khoản và mật khẩu.');
      return;
    }
    setLoading(true);
    const user = await getUserByCredentials(usernameInput.trim(), passwordInput.trim());
    if (user) {
      setCurrentUser(user);
      Alert.alert('Thành công', `Chào mừng ${user.fullName || user.username} trở lại!`);
      // Reset form
      setUsernameInput('');
      setPasswordInput('');
    } else {
      Alert.alert('Lỗi', 'Tài khoản hoặc mật khẩu không chính xác.');
      setLoading(false);
    }
  };

  const handleRegister = async () => {
    if (!usernameInput.trim() || !passwordInput.trim() || !confirmPasswordInput.trim()) {
      Alert.alert('Lỗi', 'Vui lòng điền đầy đủ thông tin.');
      return;
    }
    if (passwordInput !== confirmPasswordInput) {
      Alert.alert('Lỗi', 'Mật khẩu xác nhận không khớp.');
      return;
    }
    setLoading(true);
    // Thêm user mới mặc định vai trò 'user'
    const success = await loginRegisterUser(usernameInput.trim(), passwordInput.trim());
    if (success) {
      Alert.alert('Thành công', 'Đăng ký tài khoản thành công! Hãy đăng nhập.');
      setAuthMode('login');
      setPasswordInput('');
      setConfirmPasswordInput('');
    } else {
      Alert.alert('Lỗi', 'Tên tài khoản đã tồn tại hoặc xảy ra lỗi.');
    }
    setLoading(false);
  };

  const loginRegisterUser = async (user: string, pass: string): Promise<boolean> => {
    try {
      const { getDb } = require('./database');
      const db = await getDb();
      await db.runAsync(
        'INSERT INTO users (username, password, role, fullName, phone, address) VALUES (?, ?, ?, ?, ?, ?)',
        [user, pass, 'user', user, '', '']
      );
      return true;
    } catch (e) {
      return false;
    }
  };

  const handleLogout = () => {
    setCurrentUser(null);
    setCart([]);
    setAdminTab('products');
    setUserTab('shop');
    clearSearch();
  };

  // --- RESET & ĐÓNG MỞ FORM CRUD ---
  const resetProductForm = () => {
    setProdName('');
    setProdPrice('');
    setProdImg('');
    setProdCategoryId(categories.length > 0 ? categories[0].id : null);
  };

  const resetCategoryForm = () => {
    setCatName('');
  };

  const openAddProduct = () => {
    if (categories.length === 0) {
      Alert.alert('Thông báo', 'Bạn cần tạo ít nhất một danh mục trước khi thêm sản phẩm.');
      return;
    }
    setModalType('product');
    setModalMode('add');
    setSelectedId(null);
    resetProductForm();
    setModalVisible(true);
  };

  const openAddProductForCategory = (catId: number) => {
    setModalType('product');
    setModalMode('add');
    setSelectedId(null);
    resetProductForm();
    setProdCategoryId(catId);
    setModalVisible(true);
  };

  const openEditProduct = (item: Product) => {
    setModalType('product');
    setModalMode('edit');
    setSelectedId(item.id);
    setProdName(item.name);
    setProdPrice(item.price.toString());
    setProdImg(item.img);
    setProdCategoryId(item.categoryId);
    setModalVisible(true);
  };

  const openAddCategory = () => {
    setModalType('category');
    setModalMode('add');
    setSelectedId(null);
    resetCategoryForm();
    setModalVisible(true);
  };

  const openEditCategory = (item: Category) => {
    setModalType('category');
    setModalMode('edit');
    setSelectedId(item.id);
    setCatName(item.name);
    setModalVisible(true);
  };

  // --- HÀNH ĐỘNG CRUD ADMIN ---
  const handleSaveProduct = async () => {
    if (!prodName.trim()) {
      Alert.alert('Lỗi', 'Vui lòng nhập tên sản phẩm.');
      return;
    }
    const priceNum = parseFloat(prodPrice);
    if (isNaN(priceNum) || priceNum <= 0) {
      Alert.alert('Lỗi', 'Vui lòng nhập giá trị giá sản phẩm hợp lệ.');
      return;
    }
    if (!prodCategoryId) {
      Alert.alert('Lỗi', 'Vui lòng chọn danh mục cho sản phẩm.');
      return;
    }

    const finalImg = prodImg.trim() || 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?w=400';

    if (modalMode === 'add') {
      await addProduct({
        name: prodName,
        price: priceNum,
        img: finalImg,
        categoryId: prodCategoryId,
      });
      Alert.alert('Thành công', 'Đã thêm sản phẩm mới.');
    } else {
      if (selectedId !== null) {
        await updateProduct({
          id: selectedId,
          name: prodName,
          price: priceNum,
          img: finalImg,
          categoryId: prodCategoryId,
        });
        Alert.alert('Thành công', 'Đã cập nhật sản phẩm.');
      }
    }
    setModalVisible(false);
    loadAllData();
  };

  const handleSaveCategory = async () => {
    if (!catName.trim()) {
      Alert.alert('Lỗi', 'Vui lòng nhập tên danh mục.');
      return;
    }

    if (modalMode === 'add') {
      await addCategory(catName);
      Alert.alert('Thành công', 'Đã thêm danh mục mới.');
    } else {
      if (selectedId !== null) {
        await updateCategory({
          id: selectedId,
          name: catName,
        });
        Alert.alert('Thành công', 'Đã cập nhật danh mục.');
      }
    }
    setModalVisible(false);
    loadAllData();
  };

  const confirmDeleteProduct = (id: number) => {
    Alert.alert(
      'Xác nhận xóa',
      'Bạn có chắc chắn muốn xóa sản phẩm này không?',
      [
        { text: 'Hủy', style: 'cancel' },
        {
          text: 'Xóa',
          style: 'destructive',
          onPress: async () => {
            await deleteProduct(id);
            loadAllData();
          },
        },
      ]
    );
  };

  const confirmDeleteCategory = (id: number) => {
    Alert.alert(
      'Xác nhận xóa danh mục',
      'Lưu ý: Xóa danh mục này sẽ xóa tất cả sản phẩm thuộc danh mục đó! Bạn có chắc chắn muốn tiếp tục?',
      [
        { text: 'Hủy', style: 'cancel' },
        {
          text: 'Xóa toàn bộ',
          style: 'destructive',
          onPress: async () => {
            await deleteCategory(id);
            loadAllData();
          },
        },
      ]
    );
  };

  // --- QUẢN TRỊ USER (ADMIN) ---
  const toggleUserRole = async (user: User) => {
    if (user.id === currentUser?.id) {
      Alert.alert('Thông báo', 'Bạn không thể tự thay đổi vai trò quản trị của chính mình.');
      return;
    }
    const newRole = user.role === 'admin' ? 'user' : 'admin';
    try {
      const { getDb } = require('./database');
      const db = await getDb();
      await db.runAsync('UPDATE users SET role = ? WHERE id = ?', [newRole, user.id]);
      Alert.alert('Thành công', `Đã cập nhật vai trò của ${user.username} thành ${newRole}`);
      loadAllData();
    } catch (e) {
      Alert.alert('Lỗi', 'Không thể cập nhật vai trò người dùng.');
    }
  };

  const confirmDeleteUser = (user: User) => {
    if (user.id === currentUser?.id) {
      Alert.alert('Thông báo', 'Bạn không thể tự xóa tài khoản của chính mình.');
      return;
    }
    Alert.alert(
      'Xác nhận xóa user',
      `Bạn có chắc chắn muốn xóa người dùng "${user.username}" không? Toàn bộ lịch sử mua hàng liên quan cũng sẽ bị xóa.`,
      [
        { text: 'Hủy', style: 'cancel' },
        {
          text: 'Xóa',
          style: 'destructive',
          onPress: async () => {
            await deleteUser(user.id);
            loadAllData();
          },
        },
      ]
    );
  };

  // --- QUẢN TRỊ ĐƠN HÀNG (ADMIN) ---
  const handleUpdateOrderStatus = async (orderId: number, status: string) => {
    setUpdatingOrderStatusState(true);
    const success = await updateOrderStatus(orderId, status);
    if (success) {
      Alert.alert('Thành công', 'Đã cập nhật trạng thái đơn hàng.');
      // Update selected order in state modal
      if (selectedOrder) {
        setSelectedOrder({ ...selectedOrder, status });
      }
      loadAllData();
    } else {
      Alert.alert('Lỗi', 'Không thể cập nhật trạng thái đơn hàng.');
    }
    setUpdatingOrderStatusState(false);
  };

  const openOrderDetail = async (order: Order) => {
    setSelectedOrder(order);
    const items = await fetchOrderItems(order.id);
    setSelectedOrderItems(items);
    setOrderDetailVisible(true);
  };

  // --- CHỨC NĂNG NGƯỜI DÙNG (CUSTOMER) ---
  const addToCart = (product: Product) => {
    const existing = cart.find(item => item.product.id === product.id);
    if (existing) {
      setCart(cart.map(item =>
        item.product.id === product.id ? { ...item, quantity: item.quantity + 1 } : item
      ));
    } else {
      setCart([...cart, { product, quantity: 1 }]);
    }
    Alert.alert('Thành công', `Đã thêm "${product.name}" vào giỏ hàng.`);
  };

  const updateCartQuantity = (productId: number, change: number) => {
    const updated = cart.map(item => {
      if (item.product.id === productId) {
        const nextQty = item.quantity + change;
        return { ...item, quantity: nextQty };
      }
      return item;
    }).filter(item => item.quantity > 0);
    setCart(updated);
  };

  const removeFromCart = (productId: number) => {
    setCart(cart.filter(item => item.product.id !== productId));
  };

  const cartTotal = cart.reduce((sum, item) => sum + item.product.price * item.quantity, 0);

  const handleCheckout = async () => {
    if (cart.length === 0) {
      Alert.alert('Lỗi', 'Giỏ hàng đang trống.');
      return;
    }
    if (!checkoutFullName.trim() || !checkoutPhone.trim() || !checkoutAddress.trim()) {
      Alert.alert('Lỗi', 'Vui lòng điền đầy đủ thông tin giao hàng.');
      return;
    }
    if (!currentUser) return;

    setLoading(true);
    const itemsData = cart.map(item => ({
      productId: item.product.id,
      quantity: item.quantity,
      price: item.product.price,
    }));

    const success = await createOrder(
      currentUser.id,
      cartTotal,
      checkoutFullName.trim(),
      checkoutPhone.trim(),
      checkoutAddress.trim(),
      itemsData
    );

    if (success) {
      Alert.alert('Thành công', 'Đơn hàng của bạn đã được đặt thành công!');
      setCart([]);
      setUserTab('history');
      loadAllData();
    } else {
      Alert.alert('Lỗi', 'Có lỗi xảy ra khi tạo đơn hàng.');
      setLoading(false);
    }
  };

  const handleUpdateProfile = async () => {
    if (!profileFullName.trim() || !profilePassword.trim()) {
      Alert.alert('Lỗi', 'Tên và Mật khẩu không được để trống.');
      return;
    }
    if (!currentUser) return;

    setLoading(true);
    const updatedUser: User = {
      ...currentUser,
      password: profilePassword.trim(),
      fullName: profileFullName.trim(),
      phone: profilePhone.trim(),
      address: profileAddress.trim(),
    };

    await updateUser(updatedUser);
    setCurrentUser(updatedUser);
    Alert.alert('Thành công', 'Đã cập nhật thông tin cá nhân.');
    setLoading(false);
  };

  // --- TÌM KIẾM & LỌC ---
  const handleSearch = async (text: string) => {
    setSearchKeyword(text);
    if (text.trim() === '') {
      setSearchResults(null);
      return;
    }
    setIsSearching(true);
    try {
      const results = await searchProductsByNameOrCategory(text.trim());
      setSearchResults(results);
    } catch (error) {
      console.error('Lỗi tìm kiếm:', error);
    } finally {
      setIsSearching(false);
    }
  };

  const clearSearch = () => {
    setSearchKeyword('');
    setSearchResults(null);
    setPriceRange('all');
  };

  const baseList = searchResults !== null ? searchResults : products;
  const activePriceRange = priceRanges.find(r => r.key === priceRange)!;
  const displayedProducts = priceRange === 'all'
    ? baseList
    : baseList.filter(p => p.price >= activePriceRange.min && p.price < activePriceRange.max);

  const setRandomProductImage = () => {
    const randomIndex = Math.floor(Math.random() * randomImages.length);
    setProdImg(randomImages[randomIndex]);
  };

  // --- GIAO DIỆN ĐĂNG NHẬP / ĐĂNG KÝ ---
  if (!currentUser) {
    return (
      <SafeAreaView style={styles.authSafeArea}>
        <StatusBar barStyle="light-content" />
        <KeyboardAvoidingView
          behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
          style={styles.authContainer}
        >
          <View style={styles.authCard}>
            <View style={styles.authLogoContainer}>
              <Ionicons name="cart" size={48} color="#fff" />
            </View>
            <Text style={styles.authTitle}>Huy Nam Store</Text>
            <Text style={styles.authSubtitle}>Hệ thống mua sắm SQLite & Expo Router</Text>

            <View style={styles.authTabRow}>
              <TouchableOpacity
                style={[styles.authTabButton, authMode === 'login' && styles.authTabButtonActive]}
                onPress={() => setAuthMode('login')}
              >
                <Text style={[styles.authTabText, authMode === 'login' && styles.authTabTextActive]}>Đăng nhập</Text>
              </TouchableOpacity>
              <TouchableOpacity
                style={[styles.authTabButton, authMode === 'register' && styles.authTabButtonActive]}
                onPress={() => setAuthMode('register')}
              >
                <Text style={[styles.authTabText, authMode === 'register' && styles.authTabTextActive]}>Đăng ký</Text>
              </TouchableOpacity>
            </View>

            <TextInput
              style={styles.authInput}
              placeholder="Tên tài khoản (Tài khoản mẫu: admin hoặc user)"
              placeholderTextColor="#94a3b8"
              value={usernameInput}
              onChangeText={setUsernameInput}
              autoCapitalize="none"
            />
            <TextInput
              style={styles.authInput}
              placeholder="Mật khẩu (Mật khẩu mẫu: 123456)"
              placeholderTextColor="#94a3b8"
              value={passwordInput}
              onChangeText={setPasswordInput}
              secureTextEntry
              autoCapitalize="none"
            />

            {authMode === 'register' && (
              <TextInput
                style={styles.authInput}
                placeholder="Xác nhận mật khẩu"
                placeholderTextColor="#94a3b8"
                value={confirmPasswordInput}
                onChangeText={setConfirmPasswordInput}
                secureTextEntry
                autoCapitalize="none"
              />
            )}

            <TouchableOpacity
              style={styles.authSubmitButton}
              onPress={authMode === 'login' ? handleLogin : handleRegister}
            >
              <Text style={styles.authSubmitButtonText}>
                {authMode === 'login' ? 'Đăng Nhập' : 'Đăng Ký Tài Khoản'}
              </Text>
            </TouchableOpacity>

            <View style={styles.authDemoHelp}>
              <Text style={styles.authDemoHelpTitle}>Tài khoản mẫu để thử nghiệm:</Text>
              <Text style={styles.authDemoHelpText}>• Admin: admin / 123456</Text>
              <Text style={styles.authDemoHelpText}>• User: user / 123456</Text>
            </View>
          </View>
        </KeyboardAvoidingView>
      </SafeAreaView>
    );
  }

  // --- GIAO DIỆN CHỜ TẢI DỮ LIỆU ---
  if (loading) {
    return (
      <View style={styles.centered}>
        <ActivityIndicator size="large" color="#4f46e5" />
        <Text style={styles.loadingText}>Đang tải dữ liệu từ SQLite...</Text>
      </View>
    );
  }

  // ==========================================================================
  // --- GIAO DIỆN ADMIN (QUẢN TRỊ VIÊN) ---
  // ==========================================================================
  if (currentUser.role === 'admin') {
    return (
      <View style={styles.container}>
        <StatusBar barStyle="light-content" />
        {/* Header Admin */}
        <View style={[styles.header, { backgroundColor: '#1e1b4b' }]}>
          <View style={styles.logoContainer}>
            <Ionicons name="shield-checkmark" size={24} color="#38bdf8" />
          </View>
          <View style={{ flex: 1 }}>
            <Text style={styles.title}>Bảng Quản Trị (Admin)</Text>
            <Text style={styles.subtitle}>Chào: {currentUser.fullName || currentUser.username}</Text>
          </View>
          <TouchableOpacity onPress={handleLogout} style={styles.logoutBtn}>
            <Ionicons name="log-out-outline" size={20} color="#f87171" />
            <Text style={styles.logoutText}>Đăng xuất</Text>
          </TouchableOpacity>
        </View>

        {/* Tab Selector Admin */}
        <View style={styles.adminTabBar}>
          <TouchableOpacity
            style={[styles.adminTabButton, adminTab === 'products' && styles.adminTabButtonActive]}
            onPress={() => setAdminTab('products')}
          >
            <Ionicons name="cube" size={16} color={adminTab === 'products' ? '#fff' : '#94a3b8'} />
            <Text style={[styles.adminTabButtonText, adminTab === 'products' && styles.adminTabButtonTextActive]}>SP</Text>
          </TouchableOpacity>

          <TouchableOpacity
            style={[styles.adminTabButton, adminTab === 'categories' && styles.adminTabButtonActive]}
            onPress={() => setAdminTab('categories')}
          >
            <Ionicons name="grid" size={16} color={adminTab === 'categories' ? '#fff' : '#94a3b8'} />
            <Text style={[styles.adminTabButtonText, adminTab === 'categories' && styles.adminTabButtonTextActive]}>Loại</Text>
          </TouchableOpacity>

          <TouchableOpacity
            style={[styles.adminTabButton, adminTab === 'users' && styles.adminTabButtonActive]}
            onPress={() => setAdminTab('users')}
          >
            <Ionicons name="people" size={16} color={adminTab === 'users' ? '#fff' : '#94a3b8'} />
            <Text style={[styles.adminTabButtonText, adminTab === 'users' && styles.adminTabButtonTextActive]}>Users</Text>
          </TouchableOpacity>

          <TouchableOpacity
            style={[styles.adminTabButton, adminTab === 'orders' && styles.adminTabButtonActive]}
            onPress={() => setAdminTab('orders')}
          >
            <Ionicons name="receipt" size={16} color={adminTab === 'orders' ? '#fff' : '#94a3b8'} />
            <Text style={[styles.adminTabButtonText, adminTab === 'orders' && styles.adminTabButtonTextActive]}>Đơn</Text>
          </TouchableOpacity>
        </View>

        {/* Nội dung các Tab của Admin */}
        <View style={styles.mainContent}>
          {adminTab === 'products' && (
            <>
              {/* Tìm kiếm & Lọc giá */}
              <View style={styles.searchContainer}>
                <View style={styles.searchBar}>
                  <Ionicons name="search" size={18} color="#94a3b8" style={styles.searchIcon} />
                  <TextInput
                    style={styles.searchInput}
                    placeholder="Tìm theo tên sản phẩm hoặc danh mục..."
                    placeholderTextColor="#94a3b8"
                    value={searchKeyword}
                    onChangeText={handleSearch}
                  />
                  {searchKeyword.length > 0 && (
                    <TouchableOpacity onPress={clearSearch} style={styles.clearButton}>
                      <Ionicons name="close-circle" size={18} color="#94a3b8" />
                    </TouchableOpacity>
                  )}
                </View>
              </View>

              <ScrollView
                horizontal
                showsHorizontalScrollIndicator={false}
                style={styles.priceFilterScroll}
                contentContainerStyle={styles.priceFilterContent}
              >
                {priceRanges.map((range) => (
                  <TouchableOpacity
                    key={range.key}
                    style={[styles.priceChip, priceRange === range.key && styles.priceChipActive]}
                    onPress={() => setPriceRange(range.key)}
                  >
                    <Text style={[styles.priceChipText, priceRange === range.key && styles.priceChipTextActive]}>
                      {range.label}
                    </Text>
                  </TouchableOpacity>
                ))}
              </ScrollView>

              <FlatList
                data={displayedProducts}
                keyExtractor={(item) => item.id.toString()}
                renderItem={({ item }) => (
                  <View style={styles.productItem}>
                    <Image source={{ uri: item.img }} style={styles.productImg} />
                    <View style={styles.productDetails}>
                      <Text style={styles.productName}>{item.name}</Text>
                      <View style={styles.tag}>
                        <Ionicons name="pricetag" size={10} color="#4f46e5" />
                        <Text style={styles.tagText}>{item.categoryName || 'Không xác định'}</Text>
                      </View>
                      <Text style={styles.priceText}>{item.price.toLocaleString('vi-VN')} đ</Text>
                      <Text style={styles.metaText}>Mã SP: {item.id}</Text>
                    </View>
                    <View style={styles.actionsContainer}>
                      <TouchableOpacity style={[styles.actionButton, styles.editButton]} onPress={() => openEditProduct(item)}>
                        <Ionicons name="pencil" size={16} color="#0284c7" />
                      </TouchableOpacity>
                      <TouchableOpacity style={[styles.actionButton, styles.deleteButton]} onPress={() => confirmDeleteProduct(item.id)}>
                        <Ionicons name="trash" size={16} color="#dc2626" />
                      </TouchableOpacity>
                    </View>
                  </View>
                )}
                ListEmptyComponent={
                  <View style={styles.empty}>
                    <Ionicons name="cube-outline" size={40} color="#94a3b8" />
                    <Text style={styles.emptyText}>Không tìm thấy sản phẩm nào.</Text>
                  </View>
                }
                contentContainerStyle={styles.listPadding}
              />
            </>
          )}

          {adminTab === 'categories' && (
            <FlatList
              data={categories}
              keyExtractor={(item) => item.id.toString()}
              renderItem={({ item }) => (
                <View style={styles.categoryItem}>
                  <View style={styles.categoryInfo}>
                    <View style={styles.iconBox}>
                      <Ionicons name="folder" size={18} color="#10b981" />
                    </View>
                    <View>
                      <Text style={styles.categoryName}>{item.name}</Text>
                      <Text style={styles.metaText}>Mã danh mục: {item.id}</Text>
                    </View>
                  </View>
                  <View style={styles.actionsContainer}>
                    {/* Chức năng thêm sản phẩm cho loại tương ứng */}
                    <TouchableOpacity
                      style={[styles.actionButton, { backgroundColor: '#e0e7ff' }]}
                      onPress={() => openAddProductForCategory(item.id)}
                    >
                      <Ionicons name="add-circle" size={18} color="#4f46e5" />
                    </TouchableOpacity>
                    <TouchableOpacity style={[styles.actionButton, styles.editButton]} onPress={() => openEditCategory(item)}>
                      <Ionicons name="pencil" size={16} color="#0284c7" />
                    </TouchableOpacity>
                    <TouchableOpacity style={[styles.actionButton, styles.deleteButton]} onPress={() => confirmDeleteCategory(item.id)}>
                      <Ionicons name="trash" size={16} color="#dc2626" />
                    </TouchableOpacity>
                  </View>
                </View>
              )}
              ListEmptyComponent={
                <View style={styles.empty}>
                  <Ionicons name="folder-open-outline" size={40} color="#94a3b8" />
                  <Text style={styles.emptyText}>Chưa có danh mục nào.</Text>
                </View>
              }
              contentContainerStyle={styles.listPadding}
            />
          )}

          {adminTab === 'users' && (
            <FlatList
              data={users}
              keyExtractor={(item) => item.id.toString()}
              renderItem={({ item }) => (
                <View style={styles.userItem}>
                  <View style={styles.userInfo}>
                    <View style={[styles.userBadge, item.role === 'admin' && styles.userBadgeAdmin]}>
                      <Text style={styles.userBadgeText}>{item.role.toUpperCase()}</Text>
                    </View>
                    <Text style={styles.userNameText}>{item.username}</Text>
                    <Text style={styles.userSubText}>Họ tên: {item.fullName || 'Chưa cập nhật'}</Text>
                    <Text style={styles.userSubText}>SĐT: {item.phone || 'Chưa cập nhật'}</Text>
                    <Text style={styles.userSubText}>Đ/C: {item.address || 'Chưa cập nhật'}</Text>
                  </View>
                  <View style={styles.actionsContainer}>
                    <TouchableOpacity
                      style={[styles.actionButton, { backgroundColor: '#f0fdf4' }]}
                      onPress={() => toggleUserRole(item)}
                    >
                      <Ionicons name="shield-outline" size={16} color="#15803d" />
                    </TouchableOpacity>
                    <TouchableOpacity style={[styles.actionButton, styles.deleteButton]} onPress={() => confirmDeleteUser(item)}>
                      <Ionicons name="trash" size={16} color="#dc2626" />
                    </TouchableOpacity>
                  </View>
                </View>
              )}
              contentContainerStyle={styles.listPadding}
            />
          )}

          {adminTab === 'orders' && (
            <FlatList
              data={orders}
              keyExtractor={(item) => item.id.toString()}
              renderItem={({ item }) => (
                <TouchableOpacity style={styles.orderItemCard} onPress={() => openOrderDetail(item)}>
                  <View style={styles.orderHeaderRow}>
                    <Text style={styles.orderIdText}>Đơn hàng #{item.id}</Text>
                    <View style={[styles.orderStatusBadge, (styles as any)[`statusBadge_${item.status}`] || styles.statusBadge_Pending]}>
                      <Text style={styles.orderStatusText}>{item.status}</Text>
                    </View>
                  </View>
                  <Text style={styles.orderInfoText}>Người đặt: {item.fullName} ({item.username})</Text>
                  <Text style={styles.orderInfoText}>SĐT: {item.phone}</Text>
                  <Text style={styles.orderInfoText}>Tổng tiền: <Text style={styles.orderPriceHighlight}>{item.totalAmount.toLocaleString('vi-VN')} đ</Text></Text>
                  <Text style={styles.orderDateText}>Ngày: {new Date(item.orderDate).toLocaleString('vi-VN')}</Text>
                </TouchableOpacity>
              )}
              ListEmptyComponent={
                <View style={styles.empty}>
                  <Ionicons name="receipt-outline" size={40} color="#94a3b8" />
                  <Text style={styles.emptyText}>Chưa có đơn hàng nào.</Text>
                </View>
              }
              contentContainerStyle={styles.listPadding}
            />
          )}
        </View>

        {/* Nút FAB Thêm Mới */}
        {adminTab !== 'users' && adminTab !== 'orders' && (
          <TouchableOpacity
            style={styles.fab}
            onPress={adminTab === 'products' ? openAddProduct : openAddCategory}
          >
            <Ionicons name="add" size={20} color="#fff" />
            <Text style={styles.fabText}>
              {adminTab === 'products' ? 'Thêm SP' : 'Thêm Loại'}
            </Text>
          </TouchableOpacity>
        )}

        {/* Modal Thêm/Sửa SP & Loại */}
        {renderCRUDModal()}
        {/* Modal chi tiết Đơn hàng & Cập nhật trạng thái */}
        {renderOrderDetailModal()}
      </View>
    );
  }

  // ==========================================================================
  // --- GIAO DIỆN USER (KHÁCH HÀNG) ---
  // ==========================================================================
  return (
    <View style={styles.container}>
      <StatusBar barStyle="light-content" />
      {/* Header Customer */}
      <View style={styles.header}>
        <View style={styles.logoContainer}>
          <Ionicons name="basket" size={24} color="#fff" />
        </View>
        <View style={{ flex: 1 }}>
          <Text style={styles.title}>Huy Nam Store</Text>
          <Text style={styles.subtitle}>Khách hàng: {currentUser.fullName || currentUser.username}</Text>
        </View>
        <TouchableOpacity onPress={handleLogout} style={styles.logoutBtn}>
          <Ionicons name="log-out-outline" size={20} color="#fee2e2" />
          <Text style={styles.logoutText}>Thoát</Text>
        </TouchableOpacity>
      </View>

      {/* Tab Selector Customer */}
      <View style={styles.customerTabBar}>
        <TouchableOpacity
          style={[styles.customerTabButton, userTab === 'shop' && styles.customerTabButtonActive]}
          onPress={() => setUserTab('shop')}
        >
          <Ionicons name="storefront" size={18} color={userTab === 'shop' ? '#4f46e5' : '#64748b'} />
          <Text style={[styles.customerTabButtonText, userTab === 'shop' && styles.customerTabButtonTextActive]}>Cửa hàng</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={[styles.customerTabButton, userTab === 'cart' && styles.customerTabButtonActive]}
          onPress={() => setUserTab('cart')}
        >
          <View>
            <Ionicons name="cart" size={18} color={userTab === 'cart' ? '#4f46e5' : '#64748b'} />
            {cart.length > 0 && (
              <View style={styles.cartBadgeCount}>
                <Text style={styles.cartBadgeCountText}>{cart.length}</Text>
              </View>
            )}
          </View>
          <Text style={[styles.customerTabButtonText, userTab === 'cart' && styles.customerTabButtonTextActive]}>Giỏ hàng</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={[styles.customerTabButton, userTab === 'history' && styles.customerTabButtonActive]}
          onPress={() => setUserTab('history')}
        >
          <Ionicons name="time" size={18} color={userTab === 'history' ? '#4f46e5' : '#64748b'} />
          <Text style={[styles.customerTabButtonText, userTab === 'history' && styles.customerTabButtonTextActive]}>Lịch sử</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={[styles.customerTabButton, userTab === 'profile' && styles.customerTabButtonActive]}
          onPress={() => setUserTab('profile')}
        >
          <Ionicons name="person" size={18} color={userTab === 'profile' ? '#4f46e5' : '#64748b'} />
          <Text style={[styles.customerTabButtonText, userTab === 'profile' && styles.customerTabButtonTextActive]}>Tài khoản</Text>
        </TouchableOpacity>
      </View>

      {/* Nội dung các Tab của Customer */}
      <View style={styles.mainContent}>
        {userTab === 'shop' && (
          <FlatList
            data={displayedProducts}
            keyExtractor={(item) => item.id.toString()}
            renderItem={({ item }) => (
              <TouchableOpacity
                style={styles.productItem}
                activeOpacity={0.85}
                onPress={() => {
                  setSelectedProduct(item);
                  setDetailQty(1);
                  setProductDetailVisible(true);
                }}
              >
                <Image source={{ uri: item.img }} style={styles.productImg} />
                <View style={styles.productDetails}>
                  <Text style={styles.productName}>{item.name}</Text>
                  <View style={styles.tag}>
                    <Ionicons name="pricetag" size={10} color="#4f46e5" />
                    <Text style={styles.tagText}>{item.categoryName || 'Không xác định'}</Text>
                  </View>
                  <Text style={styles.priceText}>{item.price.toLocaleString('vi-VN')} đ</Text>
                </View>
                <TouchableOpacity
                  style={styles.addToCartBtn}
                  onPress={() => addToCart(item)}
                  hitSlop={{ top: 8, bottom: 8, left: 8, right: 8 }}
                >
                  <Ionicons name="cart" size={18} color="#fff" />
                  <Text style={styles.addToCartText}>Thêm</Text>
                </TouchableOpacity>
              </TouchableOpacity>
            )}
            ListHeaderComponent={
              <>
                {/* ===== BANNER CAROUSEL ===== */}
                <View style={styles.bannerWrapper}>
                  <ScrollView
                    ref={bannerScrollRef}
                    horizontal
                    pagingEnabled
                    showsHorizontalScrollIndicator={false}
                    scrollEventThrottle={16}
                    onMomentumScrollEnd={(e) => {
                      const idx = Math.round(e.nativeEvent.contentOffset.x / SCREEN_WIDTH);
                      setBannerIndex(idx);
                    }}
                  >
                    {bannerSlides.map((slide) => (
                      <View key={slide.id} style={styles.bannerSlide}>
                        <Image
                          source={{ uri: slide.image }}
                          style={styles.bannerImage}
                          resizeMode="cover"
                        />
                        {/* Dark gradient overlay */}
                        <View style={styles.bannerOverlay} />
                        {/* Badge */}
                        <View style={[styles.bannerBadge, { backgroundColor: slide.badgeColor }]}>
                          <Text style={styles.bannerBadgeText}>{slide.badge}</Text>
                        </View>
                        {/* Text content */}
                        <View style={styles.bannerTextBox}>
                          <Text style={styles.bannerTitle}>{slide.title}</Text>
                          <Text style={styles.bannerSubtitle}>{slide.subtitle}</Text>
                          <View style={styles.bannerBtn}>
                            <Text style={styles.bannerBtnText}>Mua ngay</Text>
                            <Ionicons name="arrow-forward" size={12} color="#fff" />
                          </View>
                        </View>
                      </View>
                    ))}
                  </ScrollView>
                  {/* Dot Indicator */}
                  <View style={styles.bannerDots}>
                    {bannerSlides.map((_, i) => (
                      <View
                        key={i}
                        style={[
                          styles.bannerDot,
                          i === bannerIndex && styles.bannerDotActive,
                        ]}
                      />
                    ))}
                  </View>
                </View>

                {/* ===== SEARCH + FILTER ===== */}
                <View style={styles.searchContainer}>
                  <View style={styles.searchBar}>
                    <Ionicons name="search" size={18} color="#94a3b8" style={styles.searchIcon} />
                    <TextInput
                      style={styles.searchInput}
                      placeholder="Tìm kiếm sản phẩm hoặc danh mục..."
                      placeholderTextColor="#94a3b8"
                      value={searchKeyword}
                      onChangeText={handleSearch}
                    />
                    {searchKeyword.length > 0 && (
                      <TouchableOpacity onPress={clearSearch} style={styles.clearButton}>
                        <Ionicons name="close-circle" size={18} color="#94a3b8" />
                      </TouchableOpacity>
                    )}
                  </View>
                </View>

                <ScrollView
                  horizontal
                  showsHorizontalScrollIndicator={false}
                  style={styles.priceFilterScroll}
                  contentContainerStyle={styles.priceFilterContent}
                >
                  {priceRanges.map((range) => (
                    <TouchableOpacity
                      key={range.key}
                      style={[styles.priceChip, priceRange === range.key && styles.priceChipActive]}
                      onPress={() => setPriceRange(range.key)}
                    >
                      <Text style={[styles.priceChipText, priceRange === range.key && styles.priceChipTextActive]}>
                        {range.label}
                      </Text>
                    </TouchableOpacity>
                  ))}
                </ScrollView>

                <Text style={styles.productListTitle}>🛍️ Sản phẩm nổi bật</Text>
              </>
            }
            ListEmptyComponent={
              <View style={styles.empty}>
                <Ionicons name="filter-outline" size={40} color="#94a3b8" />
                <Text style={styles.emptyText}>Không tìm thấy sản phẩm phù hợp.</Text>
              </View>
            }
            contentContainerStyle={styles.listPaddingShop}
          />
        )}

        {userTab === 'cart' && (
          <KeyboardAvoidingView
            behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
            style={{ flex: 1 }}
          >
            <ScrollView contentContainerStyle={styles.cartContainer}>
              <Text style={styles.sectionTitle}>Sản phẩm trong giỏ hàng</Text>
              
              {cart.length === 0 ? (
                <View style={[styles.empty, { paddingVertical: 40 }]}>
                  <Ionicons name="cart-outline" size={50} color="#cbd5e1" />
                  <Text style={styles.emptyText}>Giỏ hàng của bạn đang trống.</Text>
                  <TouchableOpacity style={styles.shopNowBtn} onPress={() => setUserTab('shop')}>
                    <Text style={styles.shopNowBtnText}>Mua sắm ngay</Text>
                  </TouchableOpacity>
                </View>
              ) : (
                <>
                  {cart.map((item) => (
                    <View key={item.product.id} style={styles.cartItemCard}>
                      <Image source={{ uri: item.product.img }} style={styles.cartItemImg} />
                      <View style={styles.cartItemDetails}>
                        <Text style={styles.cartItemName}>{item.product.name}</Text>
                        <Text style={styles.cartItemPrice}>{item.product.price.toLocaleString('vi-VN')} đ</Text>
                        
                        <View style={styles.quantityContainer}>
                          <TouchableOpacity style={styles.qtyBtn} onPress={() => updateCartQuantity(item.product.id, -1)}>
                            <Ionicons name="remove" size={16} color="#64748b" />
                          </TouchableOpacity>
                          <Text style={styles.qtyText}>{item.quantity}</Text>
                          <TouchableOpacity style={styles.qtyBtn} onPress={() => updateCartQuantity(item.product.id, 1)}>
                            <Ionicons name="add" size={16} color="#64748b" />
                          </TouchableOpacity>
                        </View>
                      </View>
                      <TouchableOpacity style={styles.cartRemoveBtn} onPress={() => removeFromCart(item.product.id)}>
                        <Ionicons name="trash" size={18} color="#ef4444" />
                      </TouchableOpacity>
                    </View>
                  ))}

                  <View style={styles.cartTotalRow}>
                    <Text style={styles.cartTotalLabel}>Tổng số tiền thanh toán:</Text>
                    <Text style={styles.cartTotalPrice}>{cartTotal.toLocaleString('vi-VN')} đ</Text>
                  </View>

                  <View style={styles.checkoutFormCard}>
                    <Text style={styles.checkoutFormTitle}>Thông tin nhận hàng</Text>
                    
                    <Text style={styles.label}>Họ và tên người nhận</Text>
                    <TextInput
                      style={styles.input}
                      placeholder="Nhập họ và tên"
                      value={checkoutFullName}
                      onChangeText={setCheckoutFullName}
                    />

                    <Text style={styles.label}>Số điện thoại</Text>
                    <TextInput
                      style={styles.input}
                      placeholder="Nhập số điện thoại nhận hàng"
                      keyboardType="phone-pad"
                      value={checkoutPhone}
                      onChangeText={setCheckoutPhone}
                    />

                    <Text style={styles.label}>Địa chỉ giao hàng</Text>
                    <TextInput
                      style={[styles.input, { height: 60, textAlignVertical: 'top' }]}
                      placeholder="Địa chỉ số nhà, đường, quận/huyện, tỉnh..."
                      multiline
                      value={checkoutAddress}
                      onChangeText={setCheckoutAddress}
                    />

                    <TouchableOpacity style={styles.checkoutSubmitBtn} onPress={handleCheckout}>
                      <Ionicons name="checkmark-circle" size={18} color="#fff" />
                      <Text style={styles.checkoutSubmitBtnText}>Xác nhận & Đặt hàng</Text>
                    </TouchableOpacity>
                  </View>
                </>
              )}
            </ScrollView>
          </KeyboardAvoidingView>
        )}

        {userTab === 'history' && (
          <FlatList
            data={orders}
            keyExtractor={(item) => item.id.toString()}
            renderItem={({ item }) => (
              <TouchableOpacity style={styles.orderItemCard} onPress={() => openOrderDetail(item)}>
                <View style={styles.orderHeaderRow}>
                  <Text style={styles.orderIdText}>Đơn hàng #{item.id}</Text>
                  <View style={[styles.orderStatusBadge, (styles as any)[`statusBadge_${item.status}`] || styles.statusBadge_Pending]}>
                    <Text style={styles.orderStatusText}>{item.status}</Text>
                  </View>
                </View>
                <Text style={styles.orderInfoText}>Người nhận: {item.fullName}</Text>
                <Text style={styles.orderInfoText}>Tổng tiền: <Text style={styles.orderPriceHighlight}>{item.totalAmount.toLocaleString('vi-VN')} đ</Text></Text>
                <Text style={styles.orderDateText}>Ngày đặt: {new Date(item.orderDate).toLocaleString('vi-VN')}</Text>
              </TouchableOpacity>
            )}
            ListEmptyComponent={
              <View style={styles.empty}>
                <Ionicons name="receipt-outline" size={40} color="#94a3b8" />
                <Text style={styles.emptyText}>Bạn chưa mua đơn hàng nào.</Text>
              </View>
            }
            contentContainerStyle={styles.listPadding}
          />
        )}

        {userTab === 'profile' && (
          <KeyboardAvoidingView
            behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
            style={{ flex: 1 }}
          >
            <ScrollView contentContainerStyle={styles.profileContainer}>
              <View style={styles.profileHeaderCard}>
                <View style={styles.profileAvatarBox}>
                  <Ionicons name="person-circle" size={80} color="#4f46e5" />
                </View>
                <Text style={styles.profileUsername}>{currentUser.username}</Text>
                <Text style={styles.profileRoleText}>Vai trò: {currentUser.role === 'admin' ? 'Quản trị viên' : 'Khách hàng thành viên'}</Text>
              </View>

              <View style={styles.checkoutFormCard}>
                <Text style={styles.checkoutFormTitle}>Thông tin cá nhân</Text>
                
                <Text style={styles.label}>Họ và tên hiển thị</Text>
                <TextInput
                  style={styles.input}
                  placeholder="Họ và tên"
                  value={profileFullName}
                  onChangeText={setProfileFullName}
                />

                <Text style={styles.label}>Số điện thoại</Text>
                <TextInput
                  style={styles.input}
                  placeholder="Số điện thoại"
                  keyboardType="phone-pad"
                  value={profilePhone}
                  onChangeText={setProfilePhone}
                />

                <Text style={styles.label}>Địa chỉ mặc định</Text>
                <TextInput
                  style={[styles.input, { height: 60, textAlignVertical: 'top' }]}
                  placeholder="Địa chỉ giao hàng mặc định"
                  multiline
                  value={profileAddress}
                  onChangeText={setProfileAddress}
                />

                <Text style={styles.label}>Mật khẩu bảo mật</Text>
                <TextInput
                  style={styles.input}
                  placeholder="Mật khẩu tài khoản"
                  secureTextEntry
                  value={profilePassword}
                  onChangeText={setProfilePassword}
                />

                <TouchableOpacity style={styles.profileUpdateBtn} onPress={handleUpdateProfile}>
                  <Ionicons name="save" size={18} color="#fff" />
                  <Text style={styles.profileUpdateBtnText}>Cập nhật thông tin</Text>
                </TouchableOpacity>
              </View>
            </ScrollView>
          </KeyboardAvoidingView>
        )}
      </View>

      {/* Modal chi tiết Đơn hàng dành cho Customer */}
      {renderOrderDetailModal()}
      {/* Modal chi tiết Sản phẩm */}
      {renderProductDetailModal()}
    </View>
  );

  // --- RENDER MODALS PHỤ TRỢ ---

  function renderProductDetailModal() {
    if (!selectedProduct) return null;
    const inCart = cart.find(i => i.product.id === selectedProduct.id);
    const productFeatures = [
      { icon: 'shield-checkmark-outline', label: 'Chính hãng 100%' },
      { icon: 'car-outline', label: 'Giao hàng toàn quốc' },
      { icon: 'refresh-outline', label: 'Đổi trả  7 ngày' },
      { icon: 'star-outline', label: 'Chất lượng cao' },
    ];
    return (
      <Modal
        animationType="slide"
        transparent={true}
        visible={productDetailVisible}
        onRequestClose={() => setProductDetailVisible(false)}
      >
        <View style={styles.pdOverlay}>
          <TouchableOpacity
            style={styles.pdBackdrop}
            activeOpacity={1}
            onPress={() => setProductDetailVisible(false)}
          />
          <View style={styles.pdSheet}>
            {/* Handle bar */}
            <View style={styles.pdHandle} />

            {/* Close button */}
            <TouchableOpacity
              style={styles.pdCloseBtn}
              onPress={() => setProductDetailVisible(false)}
            >
              <Ionicons name="close" size={20} color="#64748b" />
            </TouchableOpacity>

            <ScrollView showsVerticalScrollIndicator={false}>
              {/* Product Image */}
              <View style={styles.pdImageContainer}>
                <Image
                  source={{ uri: selectedProduct.img }}
                  style={styles.pdImage}
                  resizeMode="cover"
                />
                {/* Category badge over image */}
                <View style={styles.pdCategoryBadge}>
                  <Ionicons name="pricetag" size={11} color="#4f46e5" />
                  <Text style={styles.pdCategoryBadgeText}>{selectedProduct.categoryName || 'Sản phẩm'}</Text>
                </View>
              </View>

              <View style={styles.pdBody}>
                {/* Name & Price row */}
                <View style={styles.pdNameRow}>
                  <Text style={styles.pdProductName}>{selectedProduct.name}</Text>
                </View>

                <View style={styles.pdPriceRow}>
                  <Text style={styles.pdPrice}>
                    {selectedProduct.price.toLocaleString('vi-VN')}
                    <Text style={styles.pdPriceCurrency}> đ</Text>
                  </Text>
                  {inCart && (
                    <View style={styles.pdInCartBadge}>
                      <Ionicons name="cart" size={12} color="#10b981" />
                      <Text style={styles.pdInCartText}>Trong giỏ ({inCart.quantity})</Text>
                    </View>
                  )}
                </View>

                {/* Rating row */}
                <View style={styles.pdRatingRow}>
                  {[1,2,3,4,5].map(s => (
                    <Ionicons key={s} name="star" size={14} color={s <= 4 ? '#f59e0b' : '#e2e8f0'} />
                  ))}
                  <Text style={styles.pdRatingText}>4.0  •  128 đánh giá</Text>
                </View>

                {/* Divider */}
                <View style={styles.pdDivider} />

                {/* Feature chips */}
                <View style={styles.pdFeaturesRow}>
                  {productFeatures.map((f, i) => (
                    <View key={i} style={styles.pdFeatureChip}>
                      <Ionicons name={f.icon as any} size={14} color="#4f46e5" />
                      <Text style={styles.pdFeatureText}>{f.label}</Text>
                    </View>
                  ))}
                </View>

                {/* Divider */}
                <View style={styles.pdDivider} />

                {/* Mô tả sản phẩm */}
                <Text style={styles.pdSectionTitle}>📌 Mô tả sản phẩm</Text>
                <Text style={styles.pdDescription}>
                  {selectedProduct.name} là sản phẩm chất lượng cao thuộc danh mục{' '}
                  <Text style={{ fontWeight: '700', color: '#4f46e5' }}>{selectedProduct.categoryName}</Text>.
                  {'\n\n'}Sản phẩm được làm từ nguyên liệu cao cấp, thiết kế hiện đại phù hợp với xu hướng thời trang 2025.
                  {'\n\n'}Đã được kiểm định chất lượng và có chế độ bảo hành 12 tháng chính hãng.
                </Text>

                {/* Divider */}
                <View style={styles.pdDivider} />

                {/* Số lượng */}
                <Text style={styles.pdSectionTitle}>📦 Số lượng</Text>
                <View style={styles.pdQtyRow}>
                  <TouchableOpacity
                    style={[styles.pdQtyBtn, detailQty <= 1 && styles.pdQtyBtnDisabled]}
                    onPress={() => setDetailQty(q => Math.max(1, q - 1))}
                    disabled={detailQty <= 1}
                  >
                    <Ionicons name="remove" size={18} color={detailQty <= 1 ? '#cbd5e1' : '#1e293b'} />
                  </TouchableOpacity>
                  <Text style={styles.pdQtyValue}>{detailQty}</Text>
                  <TouchableOpacity
                    style={styles.pdQtyBtn}
                    onPress={() => setDetailQty(q => q + 1)}
                  >
                    <Ionicons name="add" size={18} color="#1e293b" />
                  </TouchableOpacity>
                  <Text style={styles.pdQtyTotal}>
                    = {(selectedProduct.price * detailQty).toLocaleString('vi-VN')} đ
                  </Text>
                </View>

                {/* Action Buttons */}
                <View style={styles.pdActions}>
                  <TouchableOpacity
                    style={styles.pdAddToCartBtn}
                    onPress={() => {
                      // Thêm nhiều lần theo số lượng
                      for (let i = 0; i < detailQty; i++) addToCart(selectedProduct);
                      setProductDetailVisible(false);
                    }}
                  >
                    <Ionicons name="cart-outline" size={20} color="#4f46e5" />
                    <Text style={styles.pdAddToCartBtnText}>Thêm vào giỏ</Text>
                  </TouchableOpacity>

                  <TouchableOpacity
                    style={styles.pdBuyNowBtn}
                    onPress={() => {
                      for (let i = 0; i < detailQty; i++) addToCart(selectedProduct);
                      setProductDetailVisible(false);
                      setUserTab('cart');
                    }}
                  >
                    <Ionicons name="flash" size={20} color="#fff" />
                    <Text style={styles.pdBuyNowBtnText}>Mua ngay</Text>
                  </TouchableOpacity>
                </View>

                <View style={{ height: 20 }} />
              </View>
            </ScrollView>
          </View>
        </View>
      </Modal>
    );
  }

  function renderCRUDModal() {
    return (
      <Modal
        animationType="slide"
        transparent={true}
        visible={modalVisible}
        onRequestClose={() => setModalVisible(false)}
      >
        <KeyboardAvoidingView
          behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
          style={styles.modalOverlay}
        >
          <View style={styles.modalContainer}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>
                {modalMode === 'add' ? 'Thêm mới' : 'Cập nhật'}{' '}
                {modalType === 'product' ? 'Sản phẩm' : 'Danh mục'}
              </Text>
              <TouchableOpacity onPress={() => setModalVisible(false)}>
                <Ionicons name="close" size={24} color="#64748b" />
              </TouchableOpacity>
            </View>

            <ScrollView contentContainerStyle={styles.modalContent}>
              {modalType === 'product' ? (
                <View>
                  <Text style={styles.label}>Tên sản phẩm</Text>
                  <TextInput
                    style={styles.input}
                    placeholder="Nhập tên sản phẩm"
                    placeholderTextColor="#94a3b8"
                    value={prodName}
                    onChangeText={setProdName}
                  />

                  <Text style={styles.label}>Giá sản phẩm (VNĐ)</Text>
                  <TextInput
                    style={styles.input}
                    placeholder="Nhập giá sản phẩm"
                    placeholderTextColor="#94a3b8"
                    keyboardType="numeric"
                    value={prodPrice}
                    onChangeText={setProdPrice}
                  />

                  <Text style={styles.label}>Đường dẫn ảnh sản phẩm</Text>
                  <View style={styles.imageInputContainer}>
                    <TextInput
                      style={[styles.input, styles.imageInput]}
                      placeholder="https://..."
                      placeholderTextColor="#94a3b8"
                      value={prodImg}
                      onChangeText={setProdImg}
                    />
                    <TouchableOpacity style={styles.randomImgBtn} onPress={setRandomProductImage}>
                      <Text style={styles.randomImgText}>Ảnh mẫu</Text>
                    </TouchableOpacity>
                  </View>

                  {prodImg ? <Image source={{ uri: prodImg }} style={styles.previewImage} /> : null}

                  <Text style={styles.label}>Chọn danh mục sản phẩm</Text>
                  <View style={styles.categorySelectContainer}>
                    {categories.map((cat) => (
                      <TouchableOpacity
                        key={cat.id}
                        style={[
                          styles.categorySelectTag,
                          prodCategoryId === cat.id && styles.categorySelectTagActive,
                        ]}
                        onPress={() => setProdCategoryId(cat.id)}
                      >
                        <Text style={[styles.categorySelectText, prodCategoryId === cat.id && styles.categorySelectTextActive]}>
                          {cat.name}
                        </Text>
                      </TouchableOpacity>
                    ))}
                  </View>
                </View>
              ) : (
                <View>
                  <Text style={styles.label}>Tên danh mục</Text>
                  <TextInput
                    style={styles.input}
                    placeholder="Nhập tên danh mục mới"
                    placeholderTextColor="#94a3b8"
                    value={catName}
                    onChangeText={setCatName}
                  />
                </View>
              )}

              <View style={styles.modalActions}>
                <TouchableOpacity style={styles.btnCancel} onPress={() => setModalVisible(false)}>
                  <Text style={styles.btnCancelText}>Hủy bỏ</Text>
                </TouchableOpacity>

                <TouchableOpacity
                  style={styles.btnSubmit}
                  onPress={modalType === 'product' ? handleSaveProduct : handleSaveCategory}
                >
                  <Text style={styles.btnSubmitText}>
                    {modalMode === 'add' ? 'Thêm mới' : 'Lưu thay đổi'}
                  </Text>
                </TouchableOpacity>
              </View>
            </ScrollView>
          </View>
        </KeyboardAvoidingView>
      </Modal>
    );
  }

  function renderOrderDetailModal() {
    if (!selectedOrder) return null;
    return (
      <Modal
        animationType="fade"
        transparent={true}
        visible={orderDetailVisible}
        onRequestClose={() => setOrderDetailVisible(false)}
      >
        <View style={styles.modalOverlay}>
          <View style={[styles.modalContainer, { maxHeight: '80%' }]}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>Chi tiết đơn hàng #{selectedOrder.id}</Text>
              <TouchableOpacity onPress={() => setOrderDetailVisible(false)}>
                <Ionicons name="close" size={24} color="#64748b" />
              </TouchableOpacity>
            </View>

            <ScrollView contentContainerStyle={styles.modalContent}>
              <View style={styles.orderDetailSummaryCard}>
                <Text style={styles.orderDetailSummaryText}>• Người nhận: <Text style={styles.weightBold}>{selectedOrder.fullName}</Text></Text>
                <Text style={styles.orderDetailSummaryText}>• Điện thoại: {selectedOrder.phone}</Text>
                <Text style={styles.orderDetailSummaryText}>• Địa chỉ: {selectedOrder.address}</Text>
                <Text style={styles.orderDetailSummaryText}>• Ngày đặt: {new Date(selectedOrder.orderDate).toLocaleString('vi-VN')}</Text>
                <Text style={styles.orderDetailSummaryText}>
                  • Trạng thái hiện tại:{' '}
                  <Text style={[styles.weightBold, (styles as any)[`colorStatus_${selectedOrder.status}`] || { color: '#f59e0b' }]}>
                    {selectedOrder.status}
                  </Text>
                </Text>
                <Text style={styles.orderDetailSummaryText}>
                  • Tổng tiền: <Text style={styles.orderPriceHighlight}>{selectedOrder.totalAmount.toLocaleString('vi-VN')} đ</Text>
                </Text>
              </View>

              {currentUser?.role === 'admin' && (
                <View style={styles.adminUpdateStatusSection}>
                  <Text style={styles.adminUpdateStatusTitle}>Cập nhật trạng thái đơn hàng:</Text>
                  <View style={styles.statusButtonsRow}>
                    {(['Pending', 'Processing', 'Delivered', 'Cancelled'] as const).map((status) => (
                      <TouchableOpacity
                        key={status}
                        style={[
                          styles.statusSelectorBtn,
                          selectedOrder.status === status && (styles as any)[`statusSelectorActive_${status}`],
                        ]}
                        onPress={() => handleUpdateOrderStatus(selectedOrder.id, status)}
                        disabled={updatingOrderStatusState}
                      >
                        <Text style={[styles.statusSelectorText, selectedOrder.status === status && styles.statusSelectorTextActive]}>
                          {status}
                        </Text>
                      </TouchableOpacity>
                    ))}
                  </View>
                </View>
              )}

              <Text style={[styles.sectionTitle, { marginTop: 16 }]}>Danh sách sản phẩm mua</Text>
              {selectedOrderItems.map((item) => (
                <View key={item.id} style={styles.orderItemRow}>
                  {item.productImg ? (
                    <Image source={{ uri: item.productImg }} style={styles.orderItemImg} />
                  ) : (
                    <View style={[styles.orderItemImg, { backgroundColor: '#f1f5f9' }]} />
                  )}
                  <View style={{ flex: 1, marginLeft: 10 }}>
                    <Text style={styles.orderItemName}>{item.productName || `Sản phẩm #${item.productId}`}</Text>
                    <Text style={styles.orderItemQtyPrice}>
                      Đơn giá: {item.price.toLocaleString('vi-VN')} đ x {item.quantity}
                    </Text>
                  </View>
                  <Text style={styles.orderItemTotal}>
                    {(item.price * item.quantity).toLocaleString('vi-VN')} đ
                  </Text>
                </View>
              ))}
            </ScrollView>
          </View>
        </View>
      </Modal>
    );
  }
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f8fafc',
  },
  centered: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    backgroundColor: '#f8fafc',
  },
  loadingText: {
    marginTop: 10,
    fontSize: 14,
    color: '#64748b',
    fontWeight: '500',
  },
  header: {
    backgroundColor: '#4f46e5',
    paddingTop: Platform.OS === 'ios' ? 50 : 30,
    paddingBottom: 20,
    paddingHorizontal: 20,
    flexDirection: 'row',
    alignItems: 'center',
  },
  logoContainer: {
    width: 40,
    height: 40,
    borderRadius: 10,
    backgroundColor: 'rgba(255,255,255,0.2)',
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 12,
  },
  title: {
    fontSize: 17,
    fontWeight: 'bold',
    color: '#fff',
  },
  subtitle: {
    fontSize: 11,
    color: 'rgba(255,255,255,0.8)',
    marginTop: 2,
  },
  logoutBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: 'rgba(255,255,255,0.15)',
    paddingVertical: 6,
    paddingHorizontal: 10,
    borderRadius: 8,
    gap: 4,
  },
  logoutText: {
    color: '#fff',
    fontSize: 11,
    fontWeight: '600',
  },
  // Tab Bar styles
  adminTabBar: {
    flexDirection: 'row',
    backgroundColor: '#1e1b4b',
    paddingBottom: 8,
    paddingHorizontal: 12,
    gap: 8,
  },
  adminTabButton: {
    flex: 1,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 8,
    borderRadius: 8,
    gap: 4,
    backgroundColor: 'rgba(255,255,255,0.05)',
  },
  adminTabButtonActive: {
    backgroundColor: '#38bdf8',
  },
  adminTabButtonText: {
    fontSize: 11,
    color: '#94a3b8',
    fontWeight: '700',
  },
  adminTabButtonTextActive: {
    color: '#1e1b4b',
  },
  customerTabBar: {
    flexDirection: 'row',
    backgroundColor: '#fff',
    paddingVertical: 8,
    borderBottomWidth: 1,
    borderBottomColor: '#e2e8f0',
    justifyContent: 'space-around',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.05,
    shadowRadius: 4,
    elevation: 3,
  },
  customerTabButton: {
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 4,
    width: '22%',
  },
  customerTabButtonActive: {
    borderBottomWidth: 2,
    borderBottomColor: '#4f46e5',
  },
  customerTabButtonText: {
    fontSize: 10,
    color: '#64748b',
    marginTop: 2,
    fontWeight: '600',
  },
  customerTabButtonTextActive: {
    color: '#4f46e5',
    fontWeight: '700',
  },
  mainContent: {
    flex: 1,
  },
  listPadding: {
    paddingHorizontal: 16,
    paddingTop: 12,
    paddingBottom: 90,
  },
  productItem: {
    flexDirection: 'row',
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 12,
    marginBottom: 10,
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.02,
    shadowRadius: 2,
    elevation: 1,
  },
  productImg: {
    width: 60,
    height: 60,
    borderRadius: 8,
    backgroundColor: '#f1f5f9',
  },
  productDetails: {
    flex: 1,
    marginLeft: 12,
  },
  productName: {
    fontSize: 14,
    fontWeight: '700',
    color: '#1e293b',
  },
  tag: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#e0e7ff',
    paddingHorizontal: 6,
    paddingVertical: 2,
    borderRadius: 4,
    alignSelf: 'flex-start',
    marginTop: 4,
    gap: 3,
  },
  tagText: {
    fontSize: 9,
    color: '#4f46e5',
    fontWeight: '700',
  },
  priceText: {
    fontSize: 13,
    color: '#10b981',
    fontWeight: '700',
    marginTop: 4,
  },
  metaText: {
    fontSize: 9,
    color: '#94a3b8',
    marginTop: 2,
  },
  addToCartBtn: {
    backgroundColor: '#4f46e5',
    flexDirection: 'row',
    alignItems: 'center',
    paddingVertical: 8,
    paddingHorizontal: 12,
    borderRadius: 8,
    gap: 4,
  },
  addToCartText: {
    color: '#fff',
    fontSize: 11,
    fontWeight: '700',
  },
  categoryItem: {
    flexDirection: 'row',
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 14,
    marginBottom: 8,
    alignItems: 'center',
    justifyContent: 'space-between',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.02,
    shadowRadius: 2,
    elevation: 1,
  },
  categoryInfo: {
    flexDirection: 'row',
    alignItems: 'center',
    flex: 1,
  },
  iconBox: {
    width: 32,
    height: 32,
    borderRadius: 6,
    backgroundColor: '#ecfdf5',
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 10,
  },
  categoryName: {
    fontSize: 14,
    fontWeight: '700',
    color: '#1e293b',
  },
  empty: {
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 60,
    gap: 8,
  },
  emptyText: {
    color: '#94a3b8',
    fontSize: 13,
    fontWeight: '500',
  },
  shopNowBtn: {
    backgroundColor: '#e0e7ff',
    paddingVertical: 10,
    paddingHorizontal: 20,
    borderRadius: 8,
    marginTop: 10,
  },
  shopNowBtnText: {
    color: '#4f46e5',
    fontWeight: '700',
    fontSize: 13,
  },
  // Search style
  searchContainer: {
    paddingHorizontal: 16,
    paddingTop: 10,
  },
  searchBar: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#fff',
    borderRadius: 10,
    borderWidth: 1,
    borderColor: '#e2e8f0',
    paddingHorizontal: 10,
    paddingVertical: 8,
  },
  searchIcon: {
    marginRight: 6,
  },
  searchInput: {
    flex: 1,
    fontSize: 13,
    color: '#1e293b',
    padding: 0,
  },
  clearButton: {
    padding: 2,
  },
  priceFilterScroll: {
    marginVertical: 8,
    flexGrow: 0,
    flexShrink: 0,
    height: 40,
  },
  priceFilterContent: {
    paddingHorizontal: 16,
    gap: 6,
    flexDirection: 'row',
    alignItems: 'center',
  },
  priceChip: {
    paddingHorizontal: 14,
    paddingVertical: 6,
    borderRadius: 20,
    backgroundColor: '#f1f5f9',
    borderWidth: 1,
    borderColor: '#e2e8f0',
    alignSelf: 'center',
    height: 30,
    justifyContent: 'center',
    alignItems: 'center',
  },
  priceChipActive: {
    backgroundColor: '#4f46e5',
    borderColor: '#4f46e5',
  },
  priceChipText: {
    fontSize: 11,
    color: '#475569',
    fontWeight: '600',
  },
  priceChipTextActive: {
    color: '#fff',
  },
  // Actions
  actionsContainer: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
  },
  actionButton: {
    width: 32,
    height: 32,
    borderRadius: 6,
    justifyContent: 'center',
    alignItems: 'center',
  },
  editButton: {
    backgroundColor: '#e0f2fe',
  },
  deleteButton: {
    backgroundColor: '#fee2e2',
  },
  fab: {
    position: 'absolute',
    right: 16,
    bottom: 16,
    backgroundColor: '#4f46e5',
    flexDirection: 'row',
    alignItems: 'center',
    paddingVertical: 10,
    paddingHorizontal: 14,
    borderRadius: 24,
    elevation: 4,
    shadowColor: '#4f46e5',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.2,
    shadowRadius: 4,
    gap: 4,
  },
  fabText: {
    color: '#fff',
    fontWeight: '700',
    fontSize: 12,
  },
  // Users list
  userItem: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 14,
    marginBottom: 8,
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.02,
    shadowRadius: 2,
    elevation: 1,
  },
  userInfo: {
    flex: 1,
  },
  userBadge: {
    backgroundColor: '#cbd5e1',
    paddingHorizontal: 6,
    paddingVertical: 2,
    borderRadius: 4,
    alignSelf: 'flex-start',
    marginBottom: 6,
  },
  userBadgeAdmin: {
    backgroundColor: '#f59e0b',
  },
  userBadgeText: {
    fontSize: 9,
    fontWeight: '700',
    color: '#fff',
  },
  userNameText: {
    fontSize: 14,
    fontWeight: '700',
    color: '#1e293b',
    marginBottom: 4,
  },
  userSubText: {
    fontSize: 11,
    color: '#64748b',
    marginTop: 1,
  },
  // Orders list
  orderItemCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 14,
    marginBottom: 10,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.02,
    shadowRadius: 2,
    elevation: 1,
  },
  orderHeaderRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 8,
    borderBottomWidth: 1,
    borderBottomColor: '#f1f5f9',
    paddingBottom: 6,
  },
  orderIdText: {
    fontSize: 13,
    fontWeight: '700',
    color: '#1e293b',
  },
  orderStatusBadge: {
    paddingHorizontal: 8,
    paddingVertical: 2,
    borderRadius: 4,
  },
  orderStatusText: {
    fontSize: 10,
    fontWeight: '700',
    color: '#fff',
  },
  statusBadge_Pending: { backgroundColor: '#f59e0b' },
  statusBadge_Processing: { backgroundColor: '#3b82f6' },
  statusBadge_Delivered: { backgroundColor: '#10b981' },
  statusBadge_Cancelled: { backgroundColor: '#ef4444' },
  orderInfoText: {
    fontSize: 12,
    color: '#475569',
    marginTop: 2,
  },
  orderPriceHighlight: {
    color: '#10b981',
    fontWeight: '700',
  },
  orderDateText: {
    fontSize: 9,
    color: '#94a3b8',
    marginTop: 6,
  },
  sectionTitle: {
    fontSize: 14,
    fontWeight: '800',
    color: '#1e293b',
    marginBottom: 10,
  },
  // Cart styles
  cartContainer: {
    padding: 16,
  },
  cartItemCard: {
    flexDirection: 'row',
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 10,
    marginBottom: 8,
    alignItems: 'center',
  },
  cartItemImg: {
    width: 50,
    height: 50,
    borderRadius: 6,
  },
  cartItemDetails: {
    flex: 1,
    marginLeft: 10,
  },
  cartItemName: {
    fontSize: 13,
    fontWeight: '700',
    color: '#1e293b',
  },
  cartItemPrice: {
    fontSize: 11,
    color: '#10b981',
    fontWeight: '700',
    marginTop: 2,
  },
  quantityContainer: {
    flexDirection: 'row',
    alignItems: 'center',
    marginTop: 4,
    gap: 8,
  },
  qtyBtn: {
    width: 24,
    height: 24,
    borderRadius: 4,
    backgroundColor: '#f1f5f9',
    justifyContent: 'center',
    alignItems: 'center',
  },
  qtyText: {
    fontSize: 12,
    fontWeight: '700',
  },
  cartRemoveBtn: {
    padding: 6,
  },
  cartTotalRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingVertical: 12,
    borderTopWidth: 1,
    borderTopColor: '#e2e8f0',
    marginTop: 10,
  },
  cartTotalLabel: {
    fontSize: 13,
    fontWeight: '600',
    color: '#64748b',
  },
  cartTotalPrice: {
    fontSize: 16,
    fontWeight: '800',
    color: '#10b981',
  },
  // Checkout Form
  checkoutFormCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 16,
    marginTop: 16,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.02,
    shadowRadius: 2,
    elevation: 1,
  },
  checkoutFormTitle: {
    fontSize: 14,
    fontWeight: '800',
    color: '#1e293b',
    marginBottom: 10,
  },
  checkoutSubmitBtn: {
    backgroundColor: '#10b981',
    flexDirection: 'row',
    justifyContent: 'center',
    alignItems: 'center',
    paddingVertical: 12,
    borderRadius: 10,
    marginTop: 18,
    gap: 6,
  },
  checkoutSubmitBtnText: {
    color: '#fff',
    fontWeight: '700',
    fontSize: 13,
  },
  cartBadgeCount: {
    position: 'absolute',
    top: -6,
    right: -10,
    backgroundColor: '#ef4444',
    borderRadius: 8,
    width: 16,
    height: 16,
    justifyContent: 'center',
    alignItems: 'center',
  },
  cartBadgeCountText: {
    color: '#fff',
    fontSize: 9,
    fontWeight: '700',
  },
  // Profile styles
  profileContainer: {
    padding: 16,
  },
  profileHeaderCard: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 20,
    alignItems: 'center',
    marginBottom: 16,
  },
  profileAvatarBox: {
    marginBottom: 8,
  },
  profileUsername: {
    fontSize: 16,
    fontWeight: '800',
    color: '#1e293b',
  },
  profileRoleText: {
    fontSize: 11,
    color: '#64748b',
    marginTop: 2,
  },
  profileUpdateBtn: {
    backgroundColor: '#4f46e5',
    flexDirection: 'row',
    justifyContent: 'center',
    alignItems: 'center',
    paddingVertical: 12,
    borderRadius: 10,
    marginTop: 18,
    gap: 6,
  },
  profileUpdateBtnText: {
    color: '#fff',
    fontWeight: '700',
    fontSize: 13,
  },
  // Modal & Forms General
  modalOverlay: {
    flex: 1,
    backgroundColor: 'rgba(15, 23, 42, 0.6)',
    justifyContent: 'flex-end',
  },
  modalContainer: {
    backgroundColor: '#fff',
    borderTopLeftRadius: 20,
    borderTopRightRadius: 20,
    maxHeight: '85%',
    paddingBottom: Platform.OS === 'ios' ? 30 : 16,
  },
  modalHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    padding: 16,
    borderBottomWidth: 1,
    borderBottomColor: '#f1f5f9',
  },
  modalTitle: {
    fontSize: 15,
    fontWeight: 'bold',
    color: '#1e293b',
  },
  modalContent: {
    padding: 16,
  },
  label: {
    fontSize: 12,
    fontWeight: '600',
    color: '#475569',
    marginBottom: 4,
    marginTop: 10,
  },
  input: {
    backgroundColor: '#f8fafc',
    borderWidth: 1,
    borderColor: '#e2e8f0',
    borderRadius: 8,
    paddingHorizontal: 12,
    paddingVertical: 10,
    fontSize: 13,
    color: '#1e293b',
  },
  imageInputContainer: {
    flexDirection: 'row',
    gap: 8,
  },
  imageInput: {
    flex: 1,
  },
  randomImgBtn: {
    backgroundColor: '#e0e7ff',
    justifyContent: 'center',
    alignItems: 'center',
    paddingHorizontal: 10,
    borderRadius: 8,
  },
  randomImgText: {
    fontSize: 11,
    color: '#4f46e5',
    fontWeight: '600',
  },
  previewImage: {
    width: '100%',
    height: 120,
    borderRadius: 8,
    marginTop: 8,
    backgroundColor: '#f1f5f9',
    resizeMode: 'cover',
  },
  categorySelectContainer: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 6,
    marginTop: 6,
  },
  categorySelectTag: {
    paddingHorizontal: 10,
    paddingVertical: 6,
    borderRadius: 6,
    backgroundColor: '#f1f5f9',
    borderWidth: 1,
    borderColor: '#e2e8f0',
  },
  categorySelectTagActive: {
    backgroundColor: '#4f46e5',
    borderColor: '#4f46e5',
  },
  categorySelectText: {
    fontSize: 11,
    color: '#64748b',
    fontWeight: '600',
  },
  categorySelectTextActive: {
    color: '#fff',
  },
  modalActions: {
    flexDirection: 'row',
    gap: 10,
    marginTop: 20,
  },
  btnCancel: {
    flex: 1,
    backgroundColor: '#f1f5f9',
    paddingVertical: 12,
    borderRadius: 8,
    alignItems: 'center',
  },
  btnCancelText: {
    fontSize: 13,
    color: '#475569',
    fontWeight: '600',
  },
  btnSubmit: {
    flex: 2,
    backgroundColor: '#4f46e5',
    paddingVertical: 12,
    borderRadius: 8,
    alignItems: 'center',
  },
  btnSubmitText: {
    fontSize: 13,
    color: '#fff',
    fontWeight: '600',
  },
  // Auth view styles
  authSafeArea: {
    flex: 1,
    backgroundColor: '#0f172a',
  },
  authContainer: {
    flex: 1,
    justifyContent: 'center',
    padding: 24,
  },
  authCard: {
    backgroundColor: '#1e293b',
    borderRadius: 20,
    padding: 24,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 10 },
    shadowOpacity: 0.3,
    shadowRadius: 20,
    elevation: 10,
  },
  authLogoContainer: {
    width: 80,
    height: 80,
    borderRadius: 40,
    backgroundColor: '#4f46e5',
    justifyContent: 'center',
    alignItems: 'center',
    alignSelf: 'center',
    marginBottom: 16,
  },
  authTitle: {
    fontSize: 22,
    fontWeight: '900',
    color: '#fff',
    textAlign: 'center',
  },
  authSubtitle: {
    fontSize: 12,
    color: '#94a3b8',
    textAlign: 'center',
    marginTop: 4,
    marginBottom: 20,
  },
  authTabRow: {
    flexDirection: 'row',
    backgroundColor: '#0f172a',
    borderRadius: 8,
    padding: 4,
    marginBottom: 16,
  },
  authTabButton: {
    flex: 1,
    paddingVertical: 8,
    alignItems: 'center',
    borderRadius: 6,
  },
  authTabButtonActive: {
    backgroundColor: '#4f46e5',
  },
  authTabText: {
    color: '#64748b',
    fontWeight: '700',
    fontSize: 13,
  },
  authTabTextActive: {
    color: '#fff',
  },
  authInput: {
    backgroundColor: '#0f172a',
    borderColor: '#334155',
    borderWidth: 1,
    borderRadius: 8,
    paddingHorizontal: 12,
    paddingVertical: 12,
    fontSize: 13,
    color: '#fff',
    marginBottom: 12,
  },
  authSubmitButton: {
    backgroundColor: '#4f46e5',
    paddingVertical: 14,
    borderRadius: 8,
    alignItems: 'center',
    marginTop: 10,
  },
  authSubmitButtonText: {
    color: '#fff',
    fontWeight: '800',
    fontSize: 14,
  },
  authDemoHelp: {
    marginTop: 16,
    backgroundColor: 'rgba(255,255,255,0.05)',
    padding: 10,
    borderRadius: 8,
  },
  authDemoHelpTitle: {
    fontSize: 11,
    fontWeight: '700',
    color: '#94a3b8',
    marginBottom: 4,
  },
  authDemoHelpText: {
    fontSize: 11,
    color: '#64748b',
    marginTop: 2,
  },
  // Order item details modal styles
  orderDetailSummaryCard: {
    backgroundColor: '#f8fafc',
    borderRadius: 10,
    padding: 12,
    borderWidth: 1,
    borderColor: '#e2e8f0',
    marginBottom: 16,
  },
  orderDetailSummaryText: {
    fontSize: 12,
    color: '#334155',
    marginTop: 4,
  },
  weightBold: {
    fontWeight: '700',
  },
  colorStatus_Pending: { color: '#f59e0b' },
  colorStatus_Processing: { color: '#3b82f6' },
  colorStatus_Delivered: { color: '#10b981' },
  colorStatus_Cancelled: { color: '#ef4444' },
  adminUpdateStatusSection: {
    borderTopWidth: 1,
    borderTopColor: '#f1f5f9',
    paddingTop: 12,
  },
  adminUpdateStatusTitle: {
    fontSize: 12,
    fontWeight: '700',
    color: '#1e293b',
    marginBottom: 8,
  },
  statusButtonsRow: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 6,
  },
  statusSelectorBtn: {
    paddingHorizontal: 8,
    paddingVertical: 6,
    borderRadius: 6,
    backgroundColor: '#f1f5f9',
    borderWidth: 1,
    borderColor: '#e2e8f0',
  },
  statusSelectorActive_Pending: {
    backgroundColor: '#fef3c7',
    borderColor: '#f59e0b',
  },
  statusSelectorActive_Processing: {
    backgroundColor: '#dbeafe',
    borderColor: '#3b82f6',
  },
  statusSelectorActive_Delivered: {
    backgroundColor: '#dcfce7',
    borderColor: '#10b981',
  },
  statusSelectorActive_Cancelled: {
    backgroundColor: '#fee2e2',
    borderColor: '#ef4444',
  },
  statusSelectorText: {
    fontSize: 10,
    color: '#475569',
    fontWeight: '600',
  },
  statusSelectorTextActive: {
    color: '#1e293b',
    fontWeight: '800',
  },
  orderItemRow: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingVertical: 8,
    borderBottomWidth: 1,
    borderBottomColor: '#f1f5f9',
  },
  orderItemImg: {
    width: 40,
    height: 40,
    borderRadius: 6,
  },
  orderItemName: {
    fontSize: 12,
    fontWeight: '700',
    color: '#1e293b',
  },
  orderItemQtyPrice: {
    fontSize: 10,
    color: '#64748b',
    marginTop: 2,
  },
  orderItemTotal: {
    fontSize: 12,
    fontWeight: '700',
    color: '#1e293b',
  },

  // ===== BANNER CAROUSEL STYLES =====
  bannerWrapper: {
    marginBottom: 4,
    position: 'relative',
  },
  bannerSlide: {
    width: SCREEN_WIDTH,
    height: BANNER_HEIGHT,
    position: 'relative',
    overflow: 'hidden',
  },
  bannerImage: {
    width: SCREEN_WIDTH,
    height: BANNER_HEIGHT,
  },
  bannerOverlay: {
    ...StyleSheet.absoluteFillObject,
    backgroundColor: 'rgba(0,0,0,0.42)',
  },
  bannerBadge: {
    position: 'absolute',
    top: 14,
    left: 16,
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: 20,
  },
  bannerBadgeText: {
    color: '#fff',
    fontSize: 10,
    fontWeight: '800',
    letterSpacing: 0.5,
  },
  bannerTextBox: {
    position: 'absolute',
    bottom: 18,
    left: 16,
    right: 16,
  },
  bannerTitle: {
    color: '#fff',
    fontSize: 20,
    fontWeight: '800',
    letterSpacing: 0.3,
    textShadowColor: 'rgba(0,0,0,0.4)',
    textShadowOffset: { width: 0, height: 1 },
    textShadowRadius: 4,
  },
  bannerSubtitle: {
    color: 'rgba(255,255,255,0.88)',
    fontSize: 12,
    marginTop: 2,
    fontWeight: '500',
  },
  bannerBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    alignSelf: 'flex-start',
    marginTop: 8,
    backgroundColor: 'rgba(255,255,255,0.22)',
    paddingHorizontal: 12,
    paddingVertical: 5,
    borderRadius: 20,
    borderWidth: 1,
    borderColor: 'rgba(255,255,255,0.4)',
    gap: 4,
  },
  bannerBtnText: {
    color: '#fff',
    fontSize: 11,
    fontWeight: '700',
  },
  bannerDots: {
    position: 'absolute',
    bottom: 10,
    right: 16,
    flexDirection: 'row',
    gap: 5,
    alignItems: 'center',
  },
  bannerDot: {
    width: 6,
    height: 6,
    borderRadius: 3,
    backgroundColor: 'rgba(255,255,255,0.45)',
  },
  bannerDotActive: {
    width: 18,
    height: 6,
    borderRadius: 3,
    backgroundColor: '#fff',
  },

  // Product list section title
  productListTitle: {
    fontSize: 14,
    fontWeight: '800',
    color: '#1e293b',
    paddingHorizontal: 16,
    paddingTop: 4,
    paddingBottom: 8,
  },

  // Shop tab list padding (bổ sung)
  listPaddingShop: {
    paddingBottom: 90,
  },

  // ===== PRODUCT DETAIL MODAL STYLES (pd = product detail) =====
  pdOverlay: {
    flex: 1,
    justifyContent: 'flex-end',
  },
  pdBackdrop: {
    ...StyleSheet.absoluteFillObject,
    backgroundColor: 'rgba(0,0,0,0.55)',
  },
  pdSheet: {
    backgroundColor: '#fff',
    borderTopLeftRadius: 24,
    borderTopRightRadius: 24,
    maxHeight: '92%',
    paddingTop: 12,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: -4 },
    shadowOpacity: 0.15,
    shadowRadius: 12,
    elevation: 20,
  },
  pdHandle: {
    width: 40,
    height: 4,
    borderRadius: 2,
    backgroundColor: '#e2e8f0',
    alignSelf: 'center',
    marginBottom: 8,
  },
  pdCloseBtn: {
    position: 'absolute',
    top: 16,
    right: 16,
    width: 32,
    height: 32,
    borderRadius: 16,
    backgroundColor: '#f1f5f9',
    justifyContent: 'center',
    alignItems: 'center',
    zIndex: 10,
  },
  pdImageContainer: {
    position: 'relative',
    backgroundColor: '#f8fafc',
  },
  pdImage: {
    width: '100%',
    height: 260,
  },
  pdCategoryBadge: {
    position: 'absolute',
    bottom: 12,
    left: 16,
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#fff',
    paddingHorizontal: 10,
    paddingVertical: 5,
    borderRadius: 20,
    gap: 4,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  pdCategoryBadgeText: {
    fontSize: 11,
    fontWeight: '700',
    color: '#4f46e5',
  },
  pdBody: {
    paddingHorizontal: 20,
    paddingTop: 16,
  },
  pdNameRow: {
    marginBottom: 6,
  },
  pdProductName: {
    fontSize: 20,
    fontWeight: '800',
    color: '#0f172a',
    lineHeight: 26,
  },
  pdPriceRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginBottom: 8,
  },
  pdPrice: {
    fontSize: 24,
    fontWeight: '900',
    color: '#4f46e5',
  },
  pdPriceCurrency: {
    fontSize: 16,
    fontWeight: '700',
    color: '#6366f1',
  },
  pdInCartBadge: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#ecfdf5',
    paddingHorizontal: 10,
    paddingVertical: 5,
    borderRadius: 20,
    gap: 4,
    borderWidth: 1,
    borderColor: '#6ee7b7',
  },
  pdInCartText: {
    fontSize: 11,
    fontWeight: '700',
    color: '#10b981',
  },
  pdRatingRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 3,
    marginBottom: 12,
  },
  pdRatingText: {
    fontSize: 11,
    color: '#64748b',
    marginLeft: 4,
    fontWeight: '500',
  },
  pdDivider: {
    height: 1,
    backgroundColor: '#f1f5f9',
    marginVertical: 14,
  },
  pdFeaturesRow: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
  },
  pdFeatureChip: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#eef2ff',
    paddingHorizontal: 10,
    paddingVertical: 6,
    borderRadius: 20,
    gap: 5,
  },
  pdFeatureText: {
    fontSize: 11,
    color: '#4338ca',
    fontWeight: '600',
  },
  pdSectionTitle: {
    fontSize: 13,
    fontWeight: '800',
    color: '#0f172a',
    marginBottom: 8,
  },
  pdDescription: {
    fontSize: 13,
    color: '#475569',
    lineHeight: 20,
  },
  pdQtyRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    marginBottom: 4,
  },
  pdQtyBtn: {
    width: 38,
    height: 38,
    borderRadius: 10,
    backgroundColor: '#f1f5f9',
    justifyContent: 'center',
    alignItems: 'center',
    borderWidth: 1,
    borderColor: '#e2e8f0',
  },
  pdQtyBtnDisabled: {
    backgroundColor: '#f8fafc',
    borderColor: '#f1f5f9',
  },
  pdQtyValue: {
    fontSize: 18,
    fontWeight: '800',
    color: '#0f172a',
    minWidth: 28,
    textAlign: 'center',
  },
  pdQtyTotal: {
    fontSize: 13,
    fontWeight: '700',
    color: '#4f46e5',
    flex: 1,
    textAlign: 'right',
  },
  pdActions: {
    flexDirection: 'row',
    gap: 10,
    marginTop: 16,
  },
  pdAddToCartBtn: {
    flex: 1,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 14,
    borderRadius: 14,
    borderWidth: 2,
    borderColor: '#4f46e5',
    backgroundColor: '#eef2ff',
    gap: 6,
  },
  pdAddToCartBtnText: {
    color: '#4f46e5',
    fontWeight: '800',
    fontSize: 14,
  },
  pdBuyNowBtn: {
    flex: 1,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 14,
    borderRadius: 14,
    backgroundColor: '#4f46e5',
    gap: 6,
    shadowColor: '#4f46e5',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.35,
    shadowRadius: 8,
    elevation: 6,
  },
  pdBuyNowBtnText: {
    color: '#fff',
    fontWeight: '800',
    fontSize: 14,
  },
});

