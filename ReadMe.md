## Local
1. `npm install`
2. `npm run dev` → `http://127.0.0.1:9400/wp-admin` → `admin` / `password`
3. `npm run build`
## Deploy
1. `Khách Hàng` → `Tải Danh Sách (CSV)`
2. `Media` → `Add New` → `Maximum Upload File Size` > 60 MB
3. `Plugins` → `UpdraftPlus` → `Backup Now` (Files + Database) → Download All
4. `Appearance` → `Themes` → `Twenty Twenty-Five` → `Activate` → Old Theme → `Delete`
5. `Plugins` → `WP Reset` → `/wp-admin/tools.php?page=wp-reset` → `Reset Site` (Deletes All Data)
6. `Plugins` → Old Plugins → `Delete`
7. `npm run zip`
8. `Settings` → `Permalinks` → `Post Name` → `Save Changes`
9. `Appearance` → `Themes` → `Add New Theme` → `Upload Theme` → `abcsky.zip` → `Install Now` → `Activate`
10. `Settings` → `General` → `Site Title` → `Bất Động Sản ABC SKY` → `Save Changes`
11. `Cài Đặt Hệ Thống` → `Email Nhận Thông Báo` → `Lưu Cài Đặt`
12. `Plugins` → `LiteSpeed Cache` → `Purge All`
13. `Plugins` → `WP Mail SMTP`
14. Contact Form → Test → `Khách Hàng` → Delete Test
## Update
1. `UpdraftPlus` → `Backup Now` (Files + Database) → Download All
2. `npm run zip`
3. `Appearance` → `Themes` → `Add New Theme` → `Upload Theme` → `abcsky.zip` → `Install Now` → `Replace Installed With Uploaded`
4. `wp-admin`
5. `LiteSpeed Cache` → `Purge All`