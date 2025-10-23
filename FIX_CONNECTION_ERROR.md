# 🔧 FIX LỖI "CONNECTION REFUSED" KHI ĐĂNG NHẬP

## ❌ LỖI

```
ClientException with SocketException: Connection refused 
(OS Error: Connection refused, errno = 111),
address = 10.0.2.2, port = 46352, uri=http://10.0.2.2:3000/api/auth/login
```

![Lỗi Connection Refused](https://i.imgur.com/example.png)

---

## 🔍 NGUYÊN NHÂN

### Vấn đề 1: Dùng thiết bị thật nhưng config cho emulator

**IP `10.0.2.2`** là IP đặc biệt chỉ dùng cho **Android Emulator**.

Nếu chủ đang chạy app trên **điện thoại thật**, IP này **KHÔNG hoạt động**!

### Vấn đề 2: Backend chưa chạy

Backend Node.js/PHP chưa được start.

---

## ✅ GIẢI PHÁP

### Bước 1: Kiểm tra backend đang chạy

**Kiểm tra Node.js backend:**
```bash
# Mở browser, truy cập:
http://localhost:3000/api/products

# Hoặc dùng CMD:
curl http://localhost:3000/api/products
```

**Nếu chưa chạy, start backend:**
```bash
cd backend
npm run dev
```

**Kết quả:** Phải thấy `Server running on port 3000`

---

### Bước 2: Xác định đang dùng Emulator hay Real Device

#### A. Nếu dùng **Android Emulator** (Giả lập):
- ✅ Giữ nguyên config hiện tại
- ✅ Đảm bảo backend đang chạy
- ✅ Hot reload app

#### B. Nếu dùng **Real Device** (Điện thoại thật):
- ⚠️ Cần đổi IP sang IP thật của máy tính
- ⚠️ Đảm bảo điện thoại và máy tính **cùng mạng WiFi**

---

### Bước 3: Lấy IP máy tính (Nếu dùng Real Device)

#### Windows:
```bash
# Mở CMD hoặc PowerShell
ipconfig

# Tìm dòng "IPv4 Address"
# Ví dụ: 192.168.11.104
```

**Kết quả:**
```
Ethernet adapter Ethernet:
   IPv4 Address. . . . . . . . . . . : 192.168.11.104
   Subnet Mask . . . . . . . . . . . : 255.255.255.0
   Default Gateway . . . . . . . . . : 192.168.11.1
```

**IP của chủ:** `192.168.11.104` ← Lấy IP này

#### Mac/Linux:
```bash
# Mở Terminal
ifconfig

# Hoặc
ip addr show

# Tìm "inet" (không phải inet6)
# Ví dụ: 192.168.1.100
```

---

### Bước 4: Cập nhật config trong Flutter

**File:** `mobile_app/lib/constants/api_constants.dart`

**Đã được mèo sửa sẵn rồi!** Chủ chỉ cần kiểm tra:

```dart
class ApiConstants {
  // ============================================
  // DEVICE TYPE SELECTION
  // ============================================
  // false = Emulator (10.0.2.2)
  // true  = Real Device (use computer's IP)
  static const bool _useRealDevice = true;  // ← ĐÃ ĐỔI THÀNH true

  // ============================================
  // BACKEND URLs
  // ============================================
  // Computer's IP address (for real device)
  static const String _computerIp = '192.168.11.104';  // ← IP máy tính của chủ
  
  // ... rest of code
}
```

**Nếu IP máy tính khác, sửa dòng 23:**
```dart
static const String _computerIp = 'IP_CUA_CHU';  // Thay bằng IP thật
```

---

### Bước 5: Hot Reload Flutter App

```bash
# Trong terminal đang chạy Flutter, nhấn:
r  # Hot reload

# Hoặc restart:
R  # Hot restart
```

---

### Bước 6: Test lại

1. Mở app
2. Nhập:
   - Email: `admin@phonestore.com`
   - Password: `password`
3. Nhấn **Đăng nhập**
4. ✅ Thành công!

---

## 📋 CHECKLIST

### Trước khi test:
- [ ] Backend đang chạy (`npm run dev` trong folder `backend`)
- [ ] Xác định đang dùng Emulator hay Real Device
- [ ] Nếu Real Device:
  - [ ] Lấy IP máy tính (`ipconfig` hoặc `ifconfig`)
  - [ ] Cập nhật `_computerIp` trong `api_constants.dart`
  - [ ] Đổi `_useRealDevice = true`
  - [ ] Điện thoại và máy tính **cùng WiFi**
- [ ] Hot reload app (`r`)

### Test:
- [ ] Mở app
- [ ] Login với `admin@phonestore.com` / `password`
- [ ] Thành công! ✅

---

## 🔍 DEBUG

### Kiểm tra URL đang dùng

**Thêm dòng debug vào code:**

```dart
// File: mobile_app/lib/services/api_service.dart
static Future<Map<String, dynamic>> login(String email, String password) async {
  print('🐱 Login URL: ${ApiConstants.login}');  // ← Thêm dòng này
  
  final response = await http.post(
    Uri.parse(ApiConstants.login),
    // ...
  );
}
```

**Chạy app và xem console:**
```
🐱 Login URL: http://192.168.11.104:3000/api/auth/login
```

**Kiểm tra:**
- ✅ Nếu thấy IP thật (192.168.x.x) → Đúng!
- ❌ Nếu thấy 10.0.2.2 → Sai! Cần đổi `_useRealDevice = true`

---

## 🧪 TEST BACKEND TỪ ĐIỆN THOẠI

### Cách 1: Dùng Browser trên điện thoại

1. Mở Chrome/Safari trên điện thoại
2. Truy cập: `http://192.168.11.104:3000/api/products`
3. Nếu thấy JSON → Backend hoạt động! ✅
4. Nếu không load được → Kiểm tra:
   - Backend có chạy không?
   - Điện thoại và máy tính cùng WiFi không?
   - IP có đúng không?

### Cách 2: Dùng Postman Mobile

1. Cài Postman trên điện thoại
2. Tạo request:
   - Method: `POST`
   - URL: `http://192.168.11.104:3000/api/auth/login`
   - Body (JSON):
     ```json
     {
       "email": "admin@phonestore.com",
       "password": "password"
     }
     ```
3. Send
4. Nếu nhận được response → Backend OK! ✅

---

## 🐛 CÁC LỖI KHÁC

### Lỗi: "Network unreachable"

**Nguyên nhân:** Điện thoại và máy tính **không cùng WiFi**

**Giải pháp:**
1. Kiểm tra WiFi trên điện thoại
2. Kiểm tra WiFi trên máy tính
3. Đảm bảo cùng mạng (cùng tên WiFi)

### Lỗi: "Timeout"

**Nguyên nhân:** Backend chạy chậm hoặc firewall chặn

**Giải pháp:**
1. Kiểm tra backend có lỗi không
2. Tắt firewall tạm thời (Windows Defender)
3. Thử restart backend

### Lỗi: "Invalid response"

**Nguyên nhân:** Backend trả về lỗi

**Giải pháp:**
1. Xem log của backend (terminal đang chạy `npm run dev`)
2. Kiểm tra database có chạy không
3. Kiểm tra `.env` file

---

## 📊 SO SÁNH CONFIG

### Emulator vs Real Device

| Aspect | Emulator | Real Device |
|--------|----------|-------------|
| **IP** | `10.0.2.2` | `192.168.x.x` (IP máy tính) |
| **Config** | `_useRealDevice = false` | `_useRealDevice = true` |
| **WiFi** | Không cần | Phải cùng WiFi |
| **Firewall** | Không ảnh hưởng | Có thể chặn |
| **Speed** | Nhanh | Phụ thuộc WiFi |

---

## 🎯 TÓM TẮT

### Nguyên nhân lỗi:
Chủ đang dùng **điện thoại thật** nhưng config cho **emulator** (IP `10.0.2.2`)

### Giải pháp:
1. ✅ Lấy IP máy tính: `192.168.11.104`
2. ✅ Đổi `_useRealDevice = true`
3. ✅ Cập nhật `_computerIp = '192.168.11.104'`
4. ✅ Hot reload app
5. ✅ Test login

### Kết quả:
**App sẽ kết nối được backend!** 🎉

---

## 📞 HƯỚNG DẪN NHANH

### Nếu dùng Emulator:
```dart
static const bool _useRealDevice = false;  // Emulator
```

### Nếu dùng Real Device:
```dart
static const bool _useRealDevice = true;   // Real Device
static const String _computerIp = '192.168.11.104';  // IP máy tính
```

**Lưu ý:** Mỗi khi đổi WiFi, IP máy tính có thể thay đổi → Cần cập nhật lại!

---

## 🎉 HOÀN THÀNH

Sau khi làm theo hướng dẫn:
- ✅ App kết nối được backend
- ✅ Login thành công
- ✅ Tất cả tính năng hoạt động

**Chúc chủ thành công!** 🚀

Meo meo! 🐱✨

