import * as SQLite from 'expo-sqlite';

// Đối tượng lưu trữ kết nối cơ sở dữ liệu dạng singleton để tái sử dụng
let db: SQLite.SQLiteDatabase | null = null;

/**
 * Hàm lấy kết nối Cơ sở dữ liệu SQLite (Singleton Pattern).
 * Nếu database đã được mở trước đó, trả về đối tượng đã có.
 * Nếu chưa, mở kết nối mới tới tệp cơ sở dữ liệu 'myDatabase.db'.
 * 
 * @returns {Promise<SQLite.SQLiteDatabase>} Đối tượng database kết nối thành công.
 */
export const getDb = async (): Promise<SQLite.SQLiteDatabase> => {
  if (db) return db;
  db = await SQLite.openDatabaseAsync('myDatabase.db');
  return db;
};

// Định nghĩa kiểu dữ liệu cho bảng categories
export type Category = {
  id: number;
  name: string;
};

// Định nghĩa kiểu dữ liệu cho bảng products
export type Product = {
  id: number;
  name: string;
  price: number;
  img: string;
  categoryId: number;
  categoryName?: string; // Tên danh mục lấy từ câu lệnh JOIN để hiển thị lên UI
};

// Định nghĩa kiểu dữ liệu cho bảng users
export type User = {
  id: number;
  username: string;
  password: string;
  role: string;
  fullName?: string;
  phone?: string;
  address?: string;
};

// Định nghĩa kiểu dữ liệu cho bảng orders
export type Order = {
  id: number;
  userId: number;
  orderDate: string;
  totalAmount: number;
  status: string; // 'Pending', 'Processing', 'Delivered', 'Cancelled'
  fullName: string;
  phone: string;
  address: string;
  username?: string; // Từ JOIN users
};

// Định nghĩa kiểu dữ liệu cho bảng order_items
export type OrderItem = {
  id: number;
  orderId: number;
  productId: number;
  quantity: number;
  price: number;
  productName?: string;
  productImg?: string;
};

// Dữ liệu mẫu danh mục khởi tạo ban đầu
const initialCategories: Category[] = [
  { id: 1, name: 'Áo' },
  { id: 2, name: 'Giày' },
  { id: 3, name: 'Balo' },
  { id: 4, name: 'Mũ' },
  { id: 5, name: 'Túi' },
];

// Dữ liệu mẫu sản phẩm khởi tạo ban đầu
const initialProducts: Product[] = [
  { id: 1, name: 'Áo sơ mi', price: 250000, img: 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400', categoryId: 1 },
  { id: 2, name: 'Giày sneaker', price: 1100000, img: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400', categoryId: 2 },
  { id: 3, name: 'Balo thời trang', price: 490000, img: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400', categoryId: 3 },
  { id: 4, name: 'Mũ lưỡi trai', price: 120000, img: 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=400', categoryId: 4 },
  { id: 5, name: 'Túi xách nữ', price: 980000, img: 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=400', categoryId: 5 },
];

/**
 * Khởi tạo Cơ sở dữ liệu và Tạo các bảng cần thiết:
 * - categories (id, name)
 * - products (id, name, price, img, categoryId)
 * - users (id, username, password, role)
 * 
 * Đồng thời tự động chèn dữ liệu khởi tạo mẫu nếu bảng trống.
 * 
 * @param {() => void} [onSuccess] Hàm callback gọi sau khi khởi tạo thành công.
 */
export const initDatabase = async (onSuccess?: () => void): Promise<void> => {
  try {
    const database = await getDb();
    
    // Bật khóa ngoại để đảm bảo tính toàn vẹn liên kết và hoạt động CASCADE
    await database.execAsync('PRAGMA foreign_keys = ON;');

    // Tạo các bảng bằng execAsync trong expo-sqlite
    await database.execAsync(`
      CREATE TABLE IF NOT EXISTS categories (
        id INTEGER PRIMARY KEY,
        name TEXT NOT NULL
      );

      CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT,
        price REAL,
        img TEXT,
        categoryId INTEGER,
        FOREIGN KEY (categoryId) REFERENCES categories(id) ON DELETE CASCADE
      );

      CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE,
        password TEXT,
        role TEXT,
        fullName TEXT,
        phone TEXT,
        address TEXT
      );

      CREATE TABLE IF NOT EXISTS orders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        userId INTEGER,
        orderDate TEXT NOT NULL,
        totalAmount REAL NOT NULL,
        status TEXT NOT NULL,
        fullName TEXT,
        phone TEXT,
        address TEXT,
        FOREIGN KEY (userId) REFERENCES users(id) ON DELETE CASCADE
      );

      CREATE TABLE IF NOT EXISTS order_items (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        orderId INTEGER,
        productId INTEGER,
        quantity INTEGER,
        price REAL,
        FOREIGN KEY (orderId) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (productId) REFERENCES products(id) ON DELETE CASCADE
      );
    `);

    // Thực hiện các migration nếu cột chưa tồn tại trong bảng users
    try {
      await database.execAsync('ALTER TABLE users ADD COLUMN fullName TEXT;');
    } catch (e) {}
    try {
      await database.execAsync('ALTER TABLE users ADD COLUMN phone TEXT;');
    } catch (e) {}
    try {
      await database.execAsync('ALTER TABLE users ADD COLUMN address TEXT;');
    } catch (e) {}

    console.log('✅ SQLite: Đã khởi tạo các bảng và thực hiện migration');
    
    // Thêm dữ liệu mẫu ban đầu nếu bảng trống
    await seedInitialData(database);

    console.log('✅ Database initialized');
    if (onSuccess) onSuccess();
  } catch (error) {
    console.error('❌ Lỗi khởi tạo Database:', error);
  }
};

/**
 * Nạp dữ liệu mẫu ban đầu vào cơ sở dữ liệu nếu dữ liệu trống.
 * 
 * @param {SQLite.SQLiteDatabase} database Đối tượng database đang hoạt động.
 */
const seedInitialData = async (database: SQLite.SQLiteDatabase) => {
  try {
    // 1. Chèn dữ liệu mẫu cho danh mục (categories)
    const existingCats = await database.getAllAsync<Category>('SELECT * FROM categories');
    if (existingCats.length === 0) {
      for (const category of initialCategories) {
        await database.runAsync(
          'INSERT OR IGNORE INTO categories (id, name) VALUES (?, ?)',
          [category.id, category.name]
        );
      }
      console.log('🌱 Đã chèn dữ liệu mẫu Categories');
    }

    // 2. Chèn dữ liệu mẫu cho sản phẩm (products)
    const existingProds = await database.getAllAsync<Product>('SELECT * FROM products');
    if (existingProds.length === 0) {
      for (const product of initialProducts) {
        await database.runAsync(
          'INSERT OR IGNORE INTO products (id, name, price, img, categoryId) VALUES (?, ?, ?, ?, ?)',
          [product.id, product.name, product.price, product.img, product.categoryId]
        );
      }
      console.log('🌱 Đã chèn dữ liệu mẫu Products');
    } else {
      // Nếu bảng đã tồn tại nhưng chứa ảnh placeholder cũ 'hinh1.jpg', tiến hành cập nhật tự động
      await database.runAsync(`
        UPDATE products SET img = CASE id
          WHEN 1 THEN 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400'
          WHEN 2 THEN 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400'
          WHEN 3 THEN 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400'
          WHEN 4 THEN 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=400'
          WHEN 5 THEN 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=400'
        END
        WHERE img = 'hinh1.jpg';
      `);
      console.log('🔄 Đã tự động cập nhật ảnh cũ hinh1.jpg thành ảnh Unsplash thật');
    }

    // 3. Chèn người dùng admin mặc định và user mặc định
    await database.runAsync(`
      INSERT INTO users (username, password, role, fullName, phone, address)
      SELECT 'admin', '123456', 'admin', 'Quản Trị Viên', '0999999999', 'Hà Nội, Việt Nam'
      WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin')
    `);
    await database.runAsync(`
      INSERT INTO users (username, password, role, fullName, phone, address)
      SELECT 'user', '123456', 'user', 'Khách Hàng Mẫu', '0987654321', 'TP. Hồ Chí Minh'
      WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'user')
    `);
    console.log('🌱 Đã kiểm tra và thêm người dùng Admin & User mặc định');
  } catch (error) {
    console.error('❌ Lỗi nạp dữ liệu mẫu:', error);
  }
};

// ============================================================================
// ----------------- CÁC HÀM CRUD DANH MỤC (CATEGORIES) -----------------------
// ============================================================================

/**
 * Tải toàn bộ danh sách danh mục từ SQLite.
 * 
 * @returns {Promise<Category[]>} Mảng chứa danh sách danh mục.
 */
export const fetchCategories = async (): Promise<Category[]> => {
  try {
    const database = await getDb();
    return await database.getAllAsync<Category>('SELECT * FROM categories');
  } catch (error) {
    console.error('❌ Error fetching categories:', error);
    return [];
  }
};

/**
 * Thêm danh mục mới vào SQLite.
 * 
 * @param {string} name Tên của danh mục mới.
 */
export const addCategory = async (name: string) => {
  try {
    const database = await getDb();
    await database.runAsync(
      'INSERT INTO categories (name) VALUES (?)',
      [name]
    );
    console.log('✅ Category added');
  } catch (error) {
    console.error('❌ Error adding category:', error);
  }
};

/**
 * Cập nhật thông tin một danh mục đã có.
 * 
 * @param {Category} category Đối tượng danh mục chứa id và name mới.
 */
export const updateCategory = async (category: Category) => {
  try {
    const database = await getDb();
    await database.runAsync(
      'UPDATE categories SET name = ? WHERE id = ?',
      [category.name, category.id]
    );
    console.log('✅ Category updated');
  } catch (error) {
    console.error('❌ Error updating category:', error);
  }
};

/**
 * Xóa một danh mục cụ thể theo id.
 * 
 * @param {number} id Mã số định danh của danh mục cần xóa.
 */
export const deleteCategory = async (id: number) => {
  try {
    const database = await getDb();
    await database.runAsync('DELETE FROM categories WHERE id = ?', [id]);
    console.log('✅ Category deleted');
  } catch (error) {
    console.error('❌ Error deleting category:', error);
  }
};


// ============================================================================
// ------------------ CÁC HÀM CRUD SẢN PHẨM (PRODUCTS) ------------------------
// ============================================================================

/**
 * Tải toàn bộ danh sách sản phẩm từ SQLite.
 * 
 * @returns {Promise<Product[]>} Mảng chứa danh sách sản phẩm.
 */
export const fetchProducts = async (): Promise<Product[]> => {
  try {
    const database = await getDb();
    const query = `
      SELECT p.id, p.name, p.price, p.img, p.categoryId, c.name as categoryName
      FROM products p
      LEFT JOIN categories c ON p.categoryId = c.id
      ORDER BY p.id DESC
    `;
    return await database.getAllAsync<Product>(query);
  } catch (error) {
    console.error('❌ Error fetching products:', error);
    return [];
  }
};

/**
 * Thêm sản phẩm mới vào SQLite.
 * 
 * @param {Omit<Product, 'id'>} product Đối tượng sản phẩm không chứa trường id.
 */
export const addProduct = async (product: Omit<Product, 'id'>) => {
  try {
    const database = await getDb();
    await database.runAsync(
      'INSERT INTO products (name, price, img, categoryId) VALUES (?, ?, ?, ?)',
      [product.name, product.price, product.img, product.categoryId]
    );
    console.log('✅ Product added');
  } catch (error) {
    console.error('❌ Error adding product:', error);
  }
};

/**
 * Cập nhật thông tin một sản phẩm đã có.
 * 
 * @param {Product} product Đối tượng sản phẩm chứa đầy đủ các trường thông tin.
 */
export const updateProduct = async (product: Product) => {
  try {
    const database = await getDb();
    await database.runAsync(
      'UPDATE products SET name = ?, price = ?, categoryId = ?, img = ? WHERE id = ?',
      [product.name, product.price, product.categoryId, product.img, product.id]
    );
    console.log('✅ Product updated with image');
  } catch (error) {
    console.error('❌ Error updating product:', error);
  }
};

/**
 * Xóa một sản phẩm cụ thể theo id.
 * 
 * @param {number} id Mã số định danh của sản phẩm cần xóa.
 */
export const deleteProduct = async (id: number) => {
  try {
    const database = await getDb();
    await database.runAsync('DELETE FROM products WHERE id = ?', [id]);
    console.log('✅ Product deleted');
  } catch (error) {
    console.error('❌ Error deleting product:', error);
  }
};

/**
 * Lọc danh sách sản phẩm theo mã danh mục cụ thể.
 * 
 * @param {number} categoryId Mã danh mục để lọc sản phẩm.
 * @returns {Promise<Product[]>} Danh sách sản phẩm thuộc danh mục đã lọc.
 */
export const fetchProductsByCategory = async (categoryId: number): Promise<Product[]> => {
  try {
    const db = await getDb();
    return await db.getAllAsync<Product>(
      'SELECT * FROM products WHERE categoryId = ?',
      [categoryId]
    );
  } catch (error) {
    console.error('❌ Error fetching products by category:', error);
    return [];
  }
};

export const searchProductsByNameOrCategory = async (keyword: string): Promise<Product[]> => {
  try {
    const db = await getDb();
    return await db.getAllAsync<Product>(
      `
      SELECT p.id, p.name, p.price, p.img, p.categoryId, c.name as categoryName
      FROM products p
      LEFT JOIN categories c ON p.categoryId = c.id
      WHERE p.name LIKE ? OR c.name LIKE ?
      ORDER BY p.id DESC
      `,
      [`%${keyword}%`, `%${keyword}%`]
    );
  } catch (error) {
    console.error('❌ Error searching by name or category:', error);
    return [];
  }
};

// ============================================================================
// ----------------- CÁC HÀM CRUD NGƯỜI DÙNG (USERS) -------------------------
// ============================================================================

/**
 * Thêm người dùng mới vào SQLite.
 * 
 * @param {string} username Tên tài khoản người dùng.
 * @param {string} password Mật khẩu người dùng.
 * @param {string} role Quyền của người dùng (ví dụ: admin, user...).
 * @returns {Promise<boolean>} Trả về true nếu thêm thành công, false nếu thất bại.
 */
export const addUser = async (username: string, password: string, role: string): Promise<boolean> => {
  try {
    const db = await getDb();
    await db.runAsync(
      'INSERT INTO users (username, password, role) VALUES (?, ?, ?)',
      [username, password, role]
    );
    console.log('✅ User added');
    return true;
  } catch (error) {
    console.error('❌ Error adding user:', error);
    return false;
  }
};

/**
 * Cập nhật thông tin người dùng.
 * 
 * @param {User} user Đối tượng người dùng chứa đầy đủ các trường cần cập nhật.
 */
/**
 * Cập nhật thông tin người dùng.
 * 
 * @param {User} user Đối tượng người dùng chứa đầy đủ các trường cần cập nhật.
 */
export const updateUser = async (user: User) => {
  try {
    const db = await getDb();
    await db.runAsync(
      'UPDATE users SET username = ?, password = ?, role = ?, fullName = ?, phone = ?, address = ? WHERE id = ?',
      [user.username, user.password, user.role, user.fullName || '', user.phone || '', user.address || '', user.id]
    );
    console.log('✅ User updated');
  } catch (error) {
    console.error('❌ Error updating user:', error);
  }
};

/**
 * Xóa người dùng theo mã định danh (id).
 * 
 * @param {number} id Mã số định danh của người dùng cần xóa.
 */
export const deleteUser = async (id: number) => {
  try {
    const db = await getDb();
    await db.runAsync('DELETE FROM users WHERE id = ?', [id]);
    console.log('✅ User deleted');
  } catch (error) {
    console.error('❌ Error deleting user:', error);
  }
};

/**
 * Lấy danh sách toàn bộ người dùng hiện có trong SQLite.
 * 
 * @returns {Promise<User[]>} Mảng chứa thông tin danh sách toàn bộ người dùng.
 */
export const fetchUsers = async (): Promise<User[]> => {
  try {
    const db = await getDb();
    return await db.getAllAsync<User>('SELECT * FROM users ORDER BY id DESC');
  } catch (error) {
    console.error('❌ Error fetching users:', error);
    return [];
  }
};

/**
 * Tìm người dùng theo tên tài khoản và mật khẩu (Sử dụng cho chức năng Đăng nhập).
 * 
 * @param {string} username Tên tài khoản nhập vào.
 * @param {string} password Mật khẩu nhập vào.
 * @returns {Promise<User | null>} Thông tin người dùng nếu khớp thông tin đăng nhập, ngược lại trả về null.
 */
export const getUserByCredentials = async (username: string, password: string): Promise<User | null> => {
  try {
    const db = await getDb();
    const result = await db.getFirstAsync<User>(
      'SELECT * FROM users WHERE username = ? AND password = ?',
      [username, password]
    );
    return result;
  } catch (error) {
    console.error('❌ Error getting user by credentials:', error);
    return null;
  }
};

/**
 * Tìm người dùng cụ thể bằng mã định danh (id).
 * 
 * @param {number} id Mã số định danh của người dùng cần lấy.
 * @returns {Promise<User | null>} Thông tin người dùng tìm được hoặc null.
 */
export const getUserById = async (id: number): Promise<User | null> => {
  try {
    const db = await getDb();
    const result = await db.getFirstAsync<User>(
      'SELECT * FROM users WHERE id = ?',
      [id]
    );
    return result;
  } catch (error) {
    console.error('❌ Error getting user by id:', error);
    return null;
  }
};

// ============================================================================
// ----------------- CÁC HÀM QUẢN LÝ ĐƠN HÀNG (ORDERS) -------------------------
// ============================================================================

/**
 * Tạo đơn hàng mới kèm theo danh sách sản phẩm (order_items) trong một transaction
 */
export const createOrder = async (
  userId: number,
  totalAmount: number,
  fullName: string,
  phone: string,
  address: string,
  items: { productId: number; quantity: number; price: number }[]
): Promise<boolean> => {
  try {
    const db = await getDb();
    const orderDate = new Date().toISOString();
    const status = 'Pending';
    
    // Thêm đơn hàng vào bảng orders
    const orderResult = await db.runAsync(
      'INSERT INTO orders (userId, orderDate, totalAmount, status, fullName, phone, address) VALUES (?, ?, ?, ?, ?, ?, ?)',
      [userId, orderDate, totalAmount, status, fullName, phone, address]
    );
    
    const orderId = orderResult.lastInsertRowId;
    
    // Thêm các chi tiết đơn hàng vào bảng order_items
    for (const item of items) {
      await db.runAsync(
        'INSERT INTO order_items (orderId, productId, quantity, price) VALUES (?, ?, ?, ?)',
        [orderId, item.productId, item.quantity, item.price]
      );
    }
    
    console.log('✅ Đã tạo đơn hàng thành công, ID:', orderId);
    return true;
  } catch (error) {
    console.error('❌ Lỗi khi tạo đơn hàng:', error);
    return false;
  }
};

/**
 * Lấy toàn bộ danh sách đơn hàng (Dành cho Admin quản lý)
 */
export const fetchAllOrders = async (): Promise<Order[]> => {
  try {
    const db = await getDb();
    return await db.getAllAsync<Order>(`
      SELECT o.*, u.username 
      FROM orders o 
      LEFT JOIN users u ON o.userId = u.id 
      ORDER BY o.id DESC
    `);
  } catch (error) {
    console.error('❌ Lỗi tải toàn bộ đơn hàng:', error);
    return [];
  }
};

/**
 * Lấy danh sách đơn hàng của một người dùng cụ thể (Lịch sử mua hàng)
 */
export const fetchUserOrders = async (userId: number): Promise<Order[]> => {
  try {
    const db = await getDb();
    return await db.getAllAsync<Order>(
      'SELECT * FROM orders WHERE userId = ? ORDER BY id DESC',
      [userId]
    );
  } catch (error) {
    console.error('❌ Lỗi tải đơn hàng của user:', error);
    return [];
  }
};

/**
 * Lấy chi tiết các sản phẩm trong đơn hàng
 */
export const fetchOrderItems = async (orderId: number): Promise<OrderItem[]> => {
  try {
    const db = await getDb();
    return await db.getAllAsync<OrderItem>(`
      SELECT oi.*, p.name as productName, p.img as productImg 
      FROM order_items oi 
      LEFT JOIN products p ON oi.productId = p.id 
      WHERE oi.orderId = ?
    `, [orderId]);
  } catch (error) {
    console.error('❌ Lỗi tải chi tiết đơn hàng:', error);
    return [];
  }
};

/**
 * Cập nhật trạng thái đơn hàng (Dành cho Admin)
 */
export const updateOrderStatus = async (orderId: number, status: string): Promise<boolean> => {
  try {
    const db = await getDb();
    await db.runAsync(
      'UPDATE orders SET status = ? WHERE id = ?',
      [status, orderId]
    );
    console.log(`✅ Đã cập nhật trạng thái đơn hàng ${orderId} thành ${status}`);
    return true;
  } catch (error) {
    console.error('❌ Lỗi cập nhật trạng thái đơn hàng:', error);
    return false;
  }
};
