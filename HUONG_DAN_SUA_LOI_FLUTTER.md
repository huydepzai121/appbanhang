# 🚨 HƯỚNG DẪN SỬA LỖI FLUTTER 3.29.1

## ❌ CÁC LỖI ĐANG GẶP PHẢI:

### Lỗi 1: Type Mismatch
```
Error: The type '(invalid-type, BannerLocation)' is not exhaustively matched
Error: The type 'LinkTextMetrics' is not exhaustively matched
```

### Lỗi 2: Getter không tồn tại (LỖI MỚI)
```
Error: The getter 'SemanticsRole' isn't defined for the class 'SemanticsNode'
Error: The getter 'SemanticsAction' isn't defined for the class 'SemanticsNode'
```

## 🔍 NGUYÊN NHÂN:

**Flutter SDK 3.29.1 và 3.35.6 có BUG NGHIÊM TRỌNG trong SDK!**

- Các getter như `SemanticsRole`, `SemanticsAction` không tồn tại
- Type system bị broken
- **KHÔNG THỂ SỬA** bằng cách xóa cache

## ✅ GIẢI PHÁP DUY NHẤT: DOWNGRADE XUỐNG FLUTTER 3.24.5

---

## 📥 BƯỚC 1: DOWNLOAD FLUTTER 3.24.5

### **Link download:**
- **Trang chính thức:** https://docs.flutter.dev/release/archive
- **Download trực tiếp:** https://storage.googleapis.com/flutter_infra_release/releases/stable/windows/flutter_windows_3.24.5-stable.zip

### **Thông tin:**
- File size: ~1.2 GB
- Version: 3.24.5
- Dart: 3.5.4
- Release date: 13/11/2024

---

## 🔧 BƯỚC 2: CÀI ĐẶT FLUTTER 3.24.5

### **2.1. Giải nén file:**

```
1. Download file: flutter_windows_3.24.5-stable.zip
2. Giải nén vào: D:\flutter_3.24.5\
3. Sau khi giải nén sẽ có: D:\flutter_3.24.5\flutter\
```

### **2.2. Cập nhật PATH Environment Variable:**

#### **Cách 1: Qua GUI (Dễ nhất)**

1. Nhấn `Win + R` → gõ `sysdm.cpl` → Enter
2. Tab **Advanced** → Click **Environment Variables**
3. Trong **System variables** → Chọn **Path** → Click **Edit**
4. **XÓA** dòng cũ:
   ```
   D:\flutter_windows_3.29.1-stable\flutter\bin
   ```
5. **THÊM** dòng mới (click **New**):
   ```
   D:\flutter_3.24.5\flutter\bin
   ```
6. Click **OK** → **OK** → **OK**

#### **Cách 2: Qua PowerShell (Admin)**

```powershell
# Mở PowerShell as Administrator

# Xóa Flutter cũ khỏi PATH
$oldPath = [Environment]::GetEnvironmentVariable("Path", "Machine")
$newPath = $oldPath -replace "D:\\flutter_windows_3.29.1-stable\\flutter\\bin;", ""
[Environment]::SetEnvironmentVariable("Path", $newPath, "Machine")

# Thêm Flutter 3.24.5 vào PATH
$currentPath = [Environment]::GetEnvironmentVariable("Path", "Machine")
$newPath = "D:\flutter_3.24.5\flutter\bin;" + $currentPath
[Environment]::SetEnvironmentVariable("Path", $newPath, "Machine")

Write-Host "Done! Please restart your terminal."
```

### **2.3. Kill tất cả processes:**

```bash
taskkill /F /IM dart.exe
taskkill /F /IM flutter.exe
taskkill /F /IM Code.exe
taskkill /F /IM chrome.exe
```

### **2.4. Đóng tất cả terminal và VS Code**

- Đóng tất cả cửa sổ terminal
- Đóng VS Code
- Đóng Chrome (nếu đang chạy Flutter web)

---

## ✅ BƯỚC 3: VERIFY CÀI ĐẶT

### **3.1. Mở terminal mới:**

```bash
# Mở PowerShell hoặc CMD mới
```

### **3.2. Kiểm tra Flutter version:**

```bash
flutter --version
```

**Phải hiện:**
```
Flutter 3.24.5 • channel stable • https://github.com/flutter/flutter.git
Framework • revision dec2ee5c1f (2024-11-13 19:06:49 -0800)
Engine • revision a18df97ca5
Tools • Dart 3.5.4 • DevTools 2.37.3
```

### **3.3. Nếu vẫn hiện Flutter 3.29.1:**

```bash
# Kiểm tra PATH
where flutter

# Phải hiện: D:\flutter_3.24.5\flutter\bin\flutter.bat

# Nếu không đúng, quay lại Bước 2.2 và cập nhật PATH lại
```

---

## 🧹 BƯỚC 4: CLEAN PROJECT

### **4.1. Xóa cache project:**

```bash
cd D:\appbanhang\mobile_app

# Xóa build folder
powershell -Command "Remove-Item -Path build -Recurse -Force -ErrorAction SilentlyContinue"

# Xóa .dart_tool folder
powershell -Command "Remove-Item -Path .dart_tool -Recurse -Force -ErrorAction SilentlyContinue"

# Xóa pubspec.lock
powershell -Command "Remove-Item -Path pubspec.lock -Force -ErrorAction SilentlyContinue"
```

### **4.2. Get dependencies:**

```bash
flutter pub get
```

**Kết quả mong đợi:**
```
Resolving dependencies...
Got dependencies!
```

---

## 🚀 BƯỚC 5: CHẠY APP

### **5.1. Chạy trên Chrome:**

```bash
cd D:\appbanhang\mobile_app
flutter run -d chrome
```

### **5.2. Chạy trên Android Emulator:**

```bash
flutter run
```

### **5.3. Chạy từ VS Code:**

1. Mở VS Code
2. Mở folder `D:\appbanhang\mobile_app`
3. Nhấn **F5** hoặc click **Run > Start Debugging**

---

## 📊 SO SÁNH PHIÊN BẢN FLUTTER:

| Flutter Version | Dart Version | Trạng thái | Ghi chú |
|----------------|--------------|-----------|---------|
| **3.24.5** | 3.5.4 | ✅ **ỔN ĐỊNH NHẤT** | **KHUYẾN NGHỊ** |
| 3.24.0 | 3.5.0 | ✅ Ổn định | Cũng OK |
| 3.22.x | 3.4.x | ✅ Ổn định | Phiên bản cũ |
| 3.29.1 | 3.7.0 | ❌ **BUG** | Getter errors + Type mismatch |
| 3.35.6 | 3.9.2 | ❌ **BUG** | Getter errors + Type mismatch |

---

## 🔧 TROUBLESHOOTING:

### **Lỗi: "flutter is not recognized"**

```bash
# Kiểm tra PATH
echo %PATH%

# Phải thấy: D:\flutter_3.24.5\flutter\bin

# Nếu không thấy:
# 1. Quay lại Bước 2.2
# 2. Cập nhật PATH lại
# 3. Restart terminal
```

### **Lỗi: Vẫn hiện Flutter 3.29.1 sau khi cài**

```bash
# Kiểm tra tất cả Flutter paths
where flutter

# Xóa TẤT CẢ Flutter cũ khỏi PATH
# Chỉ giữ lại: D:\flutter_3.24.5\flutter\bin
```

### **Lỗi: "pub get failed"**

```bash
cd D:\appbanhang\mobile_app
flutter pub cache repair
flutter clean
del pubspec.lock
flutter pub get
```

### **Lỗi: "Dart SDK version mismatch"**

```bash
# Xóa cache Dart
cd D:\flutter_3.24.5\flutter
rmdir /s /q bin\cache\dart-sdk

# Rebuild Flutter
flutter doctor
```

### **Lỗi: Chrome không mở được**

```bash
# Kill Chrome processes
taskkill /F /IM chrome.exe

# Chạy lại
flutter run -d chrome
```

---

## 📝 GHI CHÚ QUAN TRỌNG:

⚠️ **KHÔNG THỂ SỬA** bằng cách:
- Xóa cache Flutter 3.29.1
- Chạy `flutter clean`
- Chạy `flutter pub cache repair`
- Rebuild Flutter SDK

✅ **PHẢI DOWNGRADE** xuống Flutter 3.24.5!

⚠️ Lỗi này **KHÔNG liên quan đến:**
- XAMPP
- PHP
- MySQL
- Code của bạn

⚠️ Lỗi này là do **BUG trong Flutter SDK 3.29.1**

---

## 🎯 TÓM TẮT NHANH:

```bash
# 1. Download Flutter 3.24.5
# Link: https://storage.googleapis.com/flutter_infra_release/releases/stable/windows/flutter_windows_3.24.5-stable.zip

# 2. Giải nén vào D:\flutter_3.24.5

# 3. Cập nhật PATH (xóa Flutter cũ, thêm Flutter mới)

# 4. Kill processes
taskkill /F /IM dart.exe
taskkill /F /IM flutter.exe
taskkill /F /IM Code.exe

# 5. Verify
flutter --version
# Phải thấy: Flutter 3.24.5

# 6. Clean project
cd D:\appbanhang\mobile_app
powershell -Command "Remove-Item -Path build -Recurse -Force -ErrorAction SilentlyContinue"
powershell -Command "Remove-Item -Path .dart_tool -Recurse -Force -ErrorAction SilentlyContinue"
powershell -Command "Remove-Item -Path pubspec.lock -Force -ErrorAction SilentlyContinue"

# 7. Get dependencies
flutter pub get

# 8. Run app
flutter run
```

---

## 🔗 LINKS HỮU ÍCH:

- **Flutter Archive:** https://docs.flutter.dev/release/archive
- **Flutter 3.24.5 Download:** https://storage.googleapis.com/flutter_infra_release/releases/stable/windows/flutter_windows_3.24.5-stable.zip
- **Flutter Documentation:** https://docs.flutter.dev
- **Flutter GitHub Issues:** https://github.com/flutter/flutter/issues

---

## ✅ CHECKLIST:

- [ ] Download Flutter 3.24.5
- [ ] Giải nén vào D:\flutter_3.24.5
- [ ] Cập nhật PATH environment variable
- [ ] Kill tất cả processes (dart, flutter, Code, chrome)
- [ ] Đóng tất cả terminal và VS Code
- [ ] Mở terminal mới
- [ ] Verify: `flutter --version` → phải thấy 3.24.5
- [ ] Clean project (xóa build, .dart_tool, pubspec.lock)
- [ ] Run: `flutter pub get`
- [ ] Run: `flutter run`
- [ ] App chạy thành công! 🎉

---

**Chúc bạn thành công!** 🚀

