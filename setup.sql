-- ===================================
-- 🛒 حرفة — قاعدة بيانات المتجر
-- ===================================

CREATE DATABASE IF NOT EXISTS herfa_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE herfa_store;

-- جدول المستخدمين
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    avatar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- جدول الأقسام
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    icon VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- جدول المنتجات
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT DEFAULT NULL,
    price DECIMAL(10, 2) NOT NULL,
    old_price DECIMAL(10, 2) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    stock INT DEFAULT 0,
    artist_name VARCHAR(100) DEFAULT NULL,
    is_featured TINYINT(1) DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- جدول السلة
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(255) NOT NULL,
    user_id INT DEFAULT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- جدول الطلبات
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    shipping_name VARCHAR(100) NOT NULL,
    shipping_phone VARCHAR(20) NOT NULL,
    shipping_address TEXT NOT NULL,
    shipping_city VARCHAR(100) DEFAULT NULL,
    payment_method ENUM('cash_on_delivery', 'e_wallet') DEFAULT 'cash_on_delivery',
    status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- جدول تفاصيل الطلبات
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===================================
-- 📦 بيانات تجريبية
-- ===================================

-- أدمن (باسورد: admin123)
INSERT INTO users (name, email, password, phone, role) VALUES
('أدمن حرفة', 'admin@herfa.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01000000000', 'admin');

-- عملاء تجريبيين (باسورد: password)
INSERT INTO users (name, email, password, phone, address, role) VALUES
('أحمد محمد', 'ahmed@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01012345678', 'القاهرة - مدينة نصر', 'customer'),
('سارة علي', 'sara@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01098765432', 'الإسكندرية - سموحة', 'customer');

-- الأقسام
INSERT INTO categories (name, description, icon) VALUES
('رسم وفنون', 'لوحات فنية، رسومات، بورتريهات وكل حاجة ليها علاقة بالفن التشكيلي', 'fa-palette'),
('كروشيه وتريكو', 'شنط، ملابس، دمى كروشيه وكل شغل الإبرة والخيط', 'fa-hat-wizard'),
('إكسسوارات', 'إكسسوارات هاند ميد من خرز، ريزن، سلاسل وأساور', 'fa-gem'),
('شغل خشب', 'تابلوهات خشب، حوامل، صناديق ومنتجات خشبية مصنوعة بإيد فنان', 'fa-tree'),
('شغل جلد', 'محافظ، أحزمة، جرابات موبايل وكل حاجة من الجلد الطبيعي', 'fa-briefcase'),
('ديكور وهدايا', 'هدايا مميزة، ديكور للبيت، فريمات وحاجات بتفرق في أي مكان', 'fa-gift'),
('شموع وصابون', 'شموع معطرة، صابون طبيعي بأشكال وروائح تحفة', 'fa-fire'),
('تطريز وخياطة', 'شغل تطريز يدوي، طرح مطرزة، ملابس مخصصة', 'fa-scissors');

-- منتجات تجريبية
INSERT INTO products (category_id, name, description, price, old_price, stock, artist_name, is_featured) VALUES
(1, 'لوحة زيتية - غروب النيل', 'لوحة زيتية مرسومة بالكامل بالإيد، بتصور جمال غروب الشمس على نهر النيل. مقاس 40×60 سم، على كانفس عالي الجودة.', 350.00, 450.00, 5, 'مريم أحمد', 1),
(1, 'بورتريه رصاص مخصص', 'بورتريه بالقلم الرصاص مرسوم خصيصاً ليك أو لحد بتحبه. ابعتلنا الصورة وهنرسمهالك في 3-5 أيام.', 200.00, NULL, 10, 'كريم حسن', 1),
(2, 'شنطة كروشيه صيفي', 'شنطة كروشيه هاند ميد بألوان صيفية مبهجة. مناسبة للبحر والخروجات. مبطنة من جوا ومتينة.', 280.00, 320.00, 8, 'نورهان سعيد', 1),
(2, 'دمية كروشيه أميجورومي', 'دمية كروشيه على شكل حيوان لطيف، مناسبة كهدية للأطفال أو كديكور. حجم 25 سم.', 180.00, NULL, 15, 'فاطمة يوسف', 0),
(3, 'سلسلة ريزن بالورد الطبيعي', 'سلسلة من الريزن الشفاف جواها ورد طبيعي محفوظ. كل واحدة فريدة ومفيش زيها تاني!', 120.00, 150.00, 20, 'سلمى عمر', 1),
(3, 'أساور خرز يدوية - طقم 5 قطع', 'طقم أساور من الخرز الطبيعي بألوان متناسقة. كل طقم متعمل بعناية وحب.', 95.00, NULL, 25, 'ياسمين محمود', 0),
(4, 'حامل موبايل خشب محفور', 'حامل موبايل من خشب الزان المصري، محفور عليه اسمك أو أي جملة تختارها. شغل CNC + تشطيب يدوي.', 150.00, 180.00, 12, 'عمر خالد', 1),
(4, 'صندوق مجوهرات خشبي', 'صندوق مجوهرات من الخشب الطبيعي مع نقشات يدوية. مبطن من الداخل بالقماش المخملي.', 220.00, NULL, 7, 'أحمد فؤاد', 0),
(5, 'محفظة جلد طبيعي', 'محفظة رجالي من الجلد الطبيعي 100%. شغل يدوي بخياطة متينة. فيها 6 خانات للكروت وخانة للفلوس.', 250.00, 300.00, 10, 'حسام إبراهيم', 1),
(5, 'جراب موبايل جلد', 'جراب موبايل من الجلد الطبيعي بتصميم أنيق. متاح لكل الموبايلات. ممكن نحفر اسمك عليه.', 160.00, NULL, 18, 'حسام إبراهيم', 0),
(6, 'فريم صور مزخرف', 'فريم صور خشبي مزخرف بالماكرامي والورد المجفف. مقاس 20×25 سم. هدية مثالية لأي مناسبة.', 175.00, 200.00, 9, 'هبة الله طارق', 1),
(6, 'بوكيه ورد صناعي فاخر', 'بوكيه ورد صناعي بجودة عالية بيبان طبيعي. مناسب كهدية أو كديكور. بيعيش للأبد مش هيدبل!', 230.00, NULL, 14, 'مريم طه', 0),
(7, 'شمعة صويا معطرة - لافندر', 'شمعة من شمع الصويا الطبيعي بريحة اللافندر المهدئة. وقت احتراق حوالي 40 ساعة. في برطمان زجاج أنيق.', 85.00, 110.00, 30, 'رنا أشرف', 1),
(7, 'طقم صابون طبيعي - 4 قطع', 'طقم صابون طبيعي بأشكال وروائح مختلفة (لافندر، روز، نعناع، ليمون). مصنوع بزيوت طبيعية 100%.', 140.00, NULL, 22, 'رنا أشرف', 0),
(8, 'طرحة مطرزة يدوياً', 'طرحة شيفون مطرزة بالخيط الحريري يدوياً. تطريز فلاحي مصري أصيل بألوان ثابتة.', 190.00, 250.00, 6, 'أم محمد', 1),
(8, 'تيشيرت مطرز - تصميم فرعوني', 'تيشيرت قطن 100% عليه تطريز يدوي بتصميم فرعوني. متاح بكل المقاسات.', 220.00, NULL, 20, 'دينا سامي', 0);
