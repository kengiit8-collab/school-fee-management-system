# School Fee Management System

ระบบจัดการค่าเทอมและค่าธรรมเนียมนักเรียน พัฒนาด้วย **PHP + MySQL** สำหรับโรงเรียนหรือสถาบันการศึกษาที่ต้องการระบบตัวอย่างสำหรับออกใบแจ้งหนี้ รับชำระเงิน และติดตามยอดค้างชำระ

> โปรเจกต์นี้ติดตั้งง่ายบน XAMPP ไม่ต้องใช้ Composer มีไฟล์ SQL พร้อมข้อมูลตัวอย่าง และ README อธิบายครบเพื่อให้ clone ไปทดลองได้ทันที

## ระบบนี้ทำอะไรได้บ้าง

- เข้าสู่ระบบผู้ดูแล
- จัดการข้อมูลนักเรียน
- จัดการรายการค่าธรรมเนียม เช่น ค่าเทอม ค่ากิจกรรม ค่าหนังสือ
- สร้างใบแจ้งหนี้พร้อมเลขที่ใบแจ้งหนี้อัตโนมัติ
- รับชำระเงินและออกเลขที่ใบเสร็จอัตโนมัติ
- รองรับการชำระบางส่วน
- ตรวจสถานะ ยังไม่ชำระ ชำระบางส่วน ชำระแล้ว และเกินกำหนด
- Dashboard สรุปยอดเรียกเก็บและยอดชำระแล้ว
- รายงานยอดค้างชำระรายนักเรียน

## Tech Stack

- PHP 8+
- MySQL / MariaDB
- PDO prepared statements
- HTML5
- CSS3

## โครงสร้างโปรเจกต์

```text
school-fee-management-system/
  assets/css/styles.css
  config/database.php
  database/schema.sql
  includes/
    auth.php
    footer.php
    header.php
    helpers.php
  fees.php
  index.php
  invoices.php
  login.php
  logout.php
  payments.php
  reports.php
  students.php
```

## วิธีติดตั้งบน XAMPP

1. ดาวน์โหลดหรือ clone โปรเจกต์นี้
2. วางโฟลเดอร์ `school-fee-management-system` ไว้ใน `htdocs`
3. เปิด XAMPP แล้ว Start `Apache` และ `MySQL`
4. เข้า `http://localhost/phpmyadmin`
5. Import ไฟล์ `database/schema.sql`
6. เปิดเว็บที่ `http://localhost/school-fee-management-system`

## บัญชีเริ่มต้น

```text
Email: admin@example.com
Password: admin123
```

หลังเข้าสู่ระบบครั้งแรก ระบบจะ rehash รหัสผ่านด้วย `password_hash()` ของ PHP ให้อัตโนมัติ

## ตั้งค่าฐานข้อมูล

ไฟล์ config อยู่ที่ `config/database.php`

```php
$dbHost = '127.0.0.1';
$dbName = 'school_fee_management_system';
$dbUser = 'root';
$dbPass = '';
```

ถ้าใช้ hosting หรือเครื่องที่มีรหัสผ่าน MySQL ให้แก้เฉพาะไฟล์นี้

## เหมาะกับใคร

- นักเรียน/นักศึกษาที่ต้องการโปรเจกต์ PHP + MySQL
- โรงเรียนที่ต้องการระบบค่าเทอมตัวอย่าง
- ผู้เริ่มต้นที่อยากศึกษา CRUD, invoice, payment และรายงานยอดค้าง
- คนที่ต้องการโปรเจกต์ GitHub ที่ README ชัดเจนและนำไปต่อยอดได้

## แนวทางต่อยอด

- เพิ่มหน้า print ใบแจ้งหนี้และใบเสร็จ
- เพิ่ม export รายงานเป็น CSV, Excel หรือ PDF
- เพิ่มการค้นหาใบแจ้งหนี้ตามห้องเรียน/นักเรียน/สถานะ
- เพิ่มระบบส่วนลด ทุนการศึกษา หรือผ่อนชำระ
- เพิ่ม role แยก Admin / Finance Officer
- เพิ่ม upload หลักฐานการโอนเงิน

## ความปลอดภัยที่มีในโปรเจกต์

- ใช้ PDO prepared statements
- มี CSRF token ในฟอร์มหลัก
- Escape output ด้วย `htmlspecialchars`
- ใช้ session สำหรับตรวจสอบการเข้าสู่ระบบ
- รองรับ password hash มาตรฐานของ PHP

## Repository

https://github.com/kengiit8-collab/school-fee-management-system

ถ้าโปรเจกต์นี้มีประโยชน์ ฝากกด Star เพื่อช่วยให้คนอื่นค้นเจอและนำไปต่อยอดได้ง่ายขึ้น
