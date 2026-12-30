# 🚀 Deploy The Bright House Koh Phi Phi ขึ้น GitHub + Vercel (PHP + MySQL)

คู่มือนี้พา deploy โปรเจกต์ The Bright House Koh Phi Phi ขึ้น **GitHub** และ **Vercel** แบบ Container Runtime (FrankenPHP + Caddy + PHP 8.4)
พร้อมฐานข้อมูล MySQL ภายนอก (เช่น TiDB Cloud Serverless) เพราะ Vercel ไม่สามารถต่อ MySQL ที่รันบน XAMPP (`127.0.0.1`) ได้

> **Repo:** https://github.com/yehtetaungyha1006-commits/BrightHouse_project

---

## ภาพรวมสถาปัตยกรรม

```
               ┌─────────────────────────────┐
   GitHub ───► │  Vercel (Container Runtime)  │ ──HTTPS──► ผู้ใช้
   repo         │  Dockerfile.vercel + Caddy   │
                │  PHP 8.4 + PDO + Sessions DB │
                └──────────────┬──────────────┘
                               │ TLS (port 4000/3306)
                               ▼
                ┌─────────────────────────────┐
                │ External MySQL              │
                │ (TiDB Cloud / Aiven / ฯลฯ)   │
                │ database: bright_hostel     │
                └─────────────────────────────┘

   XAMPP (เครื่องตัวเอง) ──► ใช้ MySQL local + file session ตามเดิม
```

### ไฟล์ที่เพิ่มไว้สำหรับ deploy

| ไฟล์ | หน้าที่ |
|---|---|
| `Dockerfile.vercel` | สร้าง image PHP 8.4 + FrankenPHP + `pdo_mysql` + `mbstring` + `opcache` + CA certificates |
| `Caddyfile` | ให้ Caddy/FrankenPHP เสิร์ฟ `/app/public` และ PHP บน port 80 (`$PORT`) |
| `.dockerignore` | ไม่เอา `database.sql`, README, `.env` ฯลฯ เข้า image |
| `.vercelignore` | ไม่ upload ไฟล์ที่ไม่จำเป็นขึ้น Vercel |
| `.env.example` | ตัวอย่าง environment variables (ไม่มีความลับจริง) |
| `.gitignore` | ไม่ commit `.env`, `.vercel`, `vendor` ฯลฯ |
| `database.sql` | เพิ่มตาราง `sessions` สำหรับเก็บ session ในฐานข้อมูล |
| `config.php` | อ่าน `DB_HOST/DB_PORT/DB_NAME/DB_USER/DB_PASS/DB_SSL/DB_SSL_CA` + ใช้ MySQL session เมื่อรันบน Vercel |

> Vercel ในปี 2026 รองรับ PHP ผ่าน **Container Runtime** อย่างเป็นทางการ (`Dockerfile.vercel` / `Dockerfile` + FrankenPHP)
> อ่านเพิ่มเติม: https://vercel.com/docs/functions/runtimes/container และ https://vercel.com/kb/guide/deploy-php-on-vercel-with-docker

---

## ขั้นที่ 1 — Push โค้ดขึ้น GitHub

เปิด PowerShell / Git Bash ที่โฟลเดอร์โปรเจกต์:

```powershell
cd C:\xampp\htdocs\brightHostel_project

git init -b main
git add .
git commit -m "Initial commit: The Bright House Koh Phi Phi web application (PHP + MySQL)"
git remote add origin https://github.com/yehtetaungyha1006-commits/BrightHouse_project.git
git push -u origin main
```

ถ้า Git ขอ login ให้ใช้ **Personal Access Token (PAT)** แทนรหัสผ่าน GitHub:

1. เปิด GitHub → Settings → Developer settings → Personal access tokens → **Fine-grained tokens**
2. Repository access: เลือก `BrightHouse_project`
3. Permissions: **Contents = Read and write**
4. คัดลอก token แล้วใช้เป็นรหัสผ่านตอน `git push` (username คือ `yehtetaungyha1006-commits`)

หรือใช้ GitHub CLI:

```powershell
winget install GitHub.cli
gh auth login
gh repo set-default yehtetaungyha1006-commits/BrightHouse_project
```

> ⚠️ **ห้าม commit ไฟล์ `.env`** — ไฟล์นี้อยู่ใน `.gitignore` แล้ว ใช้ `.env.example` เป็นตัวอย่างเท่านั้น

---

## ขั้นที่ 2 — สร้างฐานข้อมูล MySQL ภายนอก (สำหรับ Vercel)

Vercel Function / Container รันบนคลาวด์ จึงต่อ `127.0.0.1:3306` บนเครื่องคุณไม่ได้
ต้องใช้ MySQL ที่เปิดให้เชื่อมต่อจากอินเทอร์เน็ต

### ตัวเลือกที่แนะนำ: TiDB Cloud Serverless (ฟรี, MySQL-compatible, TLS)

1. สมัคร/เข้าสู่ระบบ https://tidbcloud.com
2. สร้างคลัสเตอร์ **Starter** (Serverless) เลือก region ใกล้ไทย เช่น Singapore (`ap-southeast-1`)
3. เปิดหน้า **Connect** → MySQL → จดค่าต่อไปนี้:
   - Host: `gateway01.ap-southeast-1.prod.aws.tidbcloud.com`
   - Port: `4000`
   - User: `xxxxxxxxxxxx.root`
   - Password: (สร้าง/จดไว้)
4. สร้างฐานข้อมูล `bright_hostel` แล้ว import ไฟล์ `database.sql`

   **วิธีที่ง่ายสุด:** เปิด TiDB Cloud → SQL Editor → วางเนื้อหา `database.sql` ทั้งไฟล์ → Run

   หรือใช้ MySQL CLI (ต้องมี TLS):

   ```powershell
   mysql --ssl-mode=REQUIRED `
     -h gateway01.ap-southeast-1.prod.aws.tidbcloud.com -P 4000 `
     -u "xxxxxxxxxxxx.root" -p bright_hostel < database.sql
   ```

   > `database.sql` จะสร้างฐานข้อมูล `bright_hostel`, ตารางทั้งหมด (รวม `sessions`) และข้อมูลตัวอย่างให้เอง

5. ตรวจว่ามีตารางครบ:

   ```sql
   USE bright_hostel;
   SHOW TABLES;
   -- bookings, hostel_profile, hotel_info, members, sessions
   ```

### ตัวเลือกอื่น

- **Aiven for MySQL** (free plan): ต้องตั้ง **Allowed IP addresses = 0.0.0.0/0** เพื่อให้ Vercel ต่อได้ และเปิด TLS
  - ดาวน์โหลด CA certificate (CA.pem) แล้ววางใน repo เช่น `certs/ca.pem`
  - ตั้ง `DB_SSL=1`, `DB_SSL_CA=/app/public/certs/ca.pem`
- **db4free.net / FreeSQLDatabase** — เหมาะกับทดลอง แต่มีข้อจำกัดจำนวน connection และอาจลบข้อมูลถ้าไม่ใช้งาน
- **Railway / Clever Cloud** — มี MySQL ให้ใช้ (อาจมีค่าใช้จ่าย/credit)

> ❌ **ไม่แนะนำ:** เปิด MySQL บนเครื่องตัวเองผ่าน router port-forward / ngrok — ไม่ปลอดภัยและไม่เสถียร

### ค่า environment ที่ต้องใช้

| ตัวแปร | ตัวอย่าง | คำอธิบาย |
|---|---|---|
| `DB_HOST` | `gateway01.ap-southeast-1.prod.aws.tidbcloud.com` | host ของ MySQL |
| `DB_PORT` | `4000` | TiDB Cloud ใช้ port 4000 / MySQL ทั่วไป 3306 |
| `DB_NAME` | `bright_hostel` | ชื่อฐานข้อมูล |
| `DB_USER` | `xxxxxxxxxxxx.root` | username |
| `DB_PASS` | `your-password` | password |
| `DB_SSL` | `1` | เปิด TLS (TiDB/Aiven ต้องเปิด) |
| `DB_SSL_CA` | `/etc/ssl/certs/ca-certificates.crt` | optional — ค่าเริ่มต้นจะหา system CA ให้เอง |
| `DB_SSL_VERIFY` | `1` | `0` = ไม่ตรวจ certificate (ใช้เฉพาะกรณีจำเป็น) |
| `SESSION_DRIVER` | `database` | เก็บ session ในตาราง `sessions` (ตั้งอัตโนมัติเมื่อรันบน Vercel) |

---

## ขั้นที่ 3 — Deploy บน Vercel

### วิธี A: เชื่อม GitHub กับ Vercel (แนะนำ — deploy อัตโนมัติทุกครั้งที่ push)

1. เปิด Vercel Dashboard ของบัญชีคุณ: https://vercel.com/yehtetaungyha1006-commits-projects → **Add New…** → **Project**
2. เลือก **Import Git Repository** → `yehtetaungyha1006-commits/BrightHouse_project`
3. หน้า Configure Project:
   - **Framework Preset:** ควรเป็น **Container** (ตรวจพบ `Dockerfile.vercel` อัตโนมัติ)
   - **Root Directory:** `./`
   - ไม่ต้องใส่ Build Command / Output Directory
4. เปิด **Environment Variables** แล้วใส่ค่าจากขั้นที่ 2 (เลือกครบทั้ง Production / Preview / Development):

   ```
   DB_HOST=...
   DB_PORT=...
   DB_NAME=bright_hostel
   DB_USER=...
   DB_PASS=...
   DB_SSL=1
   SESSION_DRIVER=database
   ```

   (ถ้า provider ต้องการ CA ของตัวเอง: `DB_SSL_CA=/app/public/certs/ca.pem` และต้อง commit ไฟล์ CA ไว้ใน repo)

5. กด **Deploy**
6. รอ build เสร็จ → เปิด URL เช่น `https://brighthouse-project.vercel.app`

ทุกครั้งที่ `git push` ขึ้น `main` Vercel จะ deploy production ใหม่ให้อัตโนมัติ

### วิธี B: Deploy ด้วย Vercel CLI

ติดตั้ง Node.js 24+ และ Vercel CLI ก่อน:

```powershell
npm install -g vercel
vercel login
cd C:\xampp\htdocs\brightHostel_project
vercel link
```

เพิ่ม environment variables (ทำซ้ำทุกตัว):

```powershell
vercel env add DB_HOST production
vercel env add DB_PORT production
vercel env add DB_NAME production
vercel env add DB_USER production
vercel env add DB_PASS production
vercel env add DB_SSL production
vercel env add SESSION_DRIVER production
```

หรือใช้ Dashboard: Project → Settings → Environment Variables

Deploy production:

```powershell
vercel --prod
```

ถ้า Vercel ตรวจ framework ไม่เป็น Container ให้ตั้ง:

```powershell
vercel project update --framework container --yes
```

### วิธี C: ผ่าน GitHub Actions (ไม่บังคับ)

Vercel เชื่อม GitHub โดยตรงอยู่แล้ว จึงไม่จำเป็นต้องใช้ GitHub Actions
แต่ถ้าต้องการ deploy จาก CLI ใน CI ให้เพิ่ม secret `VERCEL_TOKEN` และใช้ `vercel --prod --token $VERCEL_TOKEN`

---

## ขั้นที่ 4 — ทดสอบหลัง deploy

เปิด URL ที่ Vercel ให้มา แล้วตรวจ:

- [ ] `GET /` → หน้าแรก The Bright House Koh Phi Phi ขึ้น ไม่มี error
- [ ] `GET /hotels.php` → เห็นรายการห้องพัก 6 รายการ
- [ ] `GET /about.php` → เห็นข้อมูลโรงแรมและที่อยู่เกาะพีพี
- [ ] `POST /login_process.php` ด้วย `admin / admin123` → login สำเร็จ
- [ ] เปิด `/members.php` (admin) → เห็นสมาชิก
- [ ] สร้างการจองใหม่ → บันทึกได้ และเห็นใน `bookings.php`
- [ ] Logout → login ใหม่ยังจำ session ได้ (ทดสอบว่า DB session ทำงาน)
- [ ] ตรวจ Vercel → Deployment → **Logs** ว่าไม่มี fatal / warning

> ครั้งแรกแนะนำให้เปลี่ยนรหัสผ่าน `admin` และ `somchai`/`suda` ทันทีหลัง deploy

---

## ทดสอบ Docker บนเครื่องตัวเอง (ไม่บังคับ)

ถ้ามี Docker Desktop:

```powershell
cd C:\xampp\htdocs\brightHostel_project
docker build -f Dockerfile.vercel -t bright-hostel .
docker run --rm -p 8080:80 `
  -e DB_HOST=gateway01.ap-southeast-1.prod.aws.tidbcloud.com `
  -e DB_PORT=4000 `
  -e DB_NAME=bright_hostel `
  -e DB_USER=xxxxxxxxxxxx.root `
  -e DB_PASS=your-password `
  -e DB_SSL=1 `
  -e SESSION_DRIVER=database `
  bright-hostel
```

เปิด http://localhost:8080

นอกจากนี้ยังสามารถทดสอบบนเครื่องด้วย PHP dev server ตามเดิม:

```powershell
cd C:\xampp\htdocs\brightHostel_project
php -S localhost:8000
```

> Local XAMPP ใช้ `DB_HOST=127.0.0.1`, `DB_PORT=3306` และ file session ตามเดิม — ไม่ต้องตั้ง `DB_SSL` หรือ `SESSION_DRIVER`

---

## Troubleshooting

| อาการ | สาเหตุ/วิธีแก้ |
|---|---|
| `Database connection failed` | ตรวจ env ทั้ง 5 ตัว, ตรวจว่า DB เปิด public network, ตรวจ `DB_SSL=1` และ port (TiDB 4000 / MySQL 3306) |
| Login แล้วหลุดทุกครั้ง | ยังไม่ได้ตั้ง `SESSION_DRIVER=database` หรือ DB user สร้าง/เขียนตาราง `sessions` ไม่ได้ (config จะสร้างตารางอัตโนมัติถ้ามีสิทธิ์) |
| Deploy 502 / container ไม่ขึ้น | ดู Vercel Runtime Logs; ตรวจ `Caddyfile` ว่า root `/app/public` และ `php_server`; ต้อง listen port 80 (`$PORT`) |
| Build fail ตอน `install-php-extensions` | ตรวจ internet ของ build; ลอง redeploy; ดู log ว่า package ไหน fail |
| CSS/JS ไม่โหลด | ตรวจว่า `assets/` ถูก copy เข้า `/app/public/assets`; เปิด DevTools ดู 404 |
| หน้าแสดงรหัสผ่าน/base64 | ตรวจว่า PHP ถูก execute จริง ไม่ใช่ static (Container ควรใช้ `php_server`; ดู Content-Type) |
| `database.sql` เปิดจากเว็บได้ | `.dockerignore`/`.vercelignore` กันไม่ให้ copy เข้า image แล้ว ถ้ายังเจอให้ตรวจ `Dockerfile.vercel` ว่าไม่ได้ `COPY . /app/public` |
| ข้อมูลไม่เปลี่ยนหลัง import | ตรวจว่าตั้ง `DB_NAME` ถูก cluster/ฐานข้อมูล และ import ลงฐานข้อมูลเดียวกัน |

---

## สิ่งที่ต้องทำต่อ (ถ้าให้ผม deploy ให้)

ผมยังไม่มี credentials ของคุณในเครื่องนี้ จึงยัง push/deploy แทนไม่ได้ ต้องได้รับอย่างน้อย:

1. **GitHub:** Personal Access Token (Fine-grained, repo `BrightHouse_project`, Contents = Read/Write) หรือทำ device login
2. **Vercel:** Vercel token (Account → Tokens) หรือ login ผ่านบัญชี Vercel
3. **External MySQL:** ค่า `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, และต้องมี `database.sql` import ลงไปแล้ว (TiDB Cloud / Aiven ฯลฯ)

เมื่อมี credentials แล้ว ขั้นตอนที่เหลือคือ:

```powershell
# 1) commit + push
git add .
git commit -m "Add Vercel container deployment"
git push origin main

# 2) deploy CLI
vercel login
vercel link --yes --project bright-hostel
vercel env add DB_HOST production   # ทำกับทุกตัวแปร
vercel --prod
```

หรือถ้าใช้ GitHub integration: import repo ใน Vercel Dashboard แล้วใส่ Environment Variables — เสร็จแล้ว Vercel จะ build `Dockerfile.vercel` และ deploy ให้เลย
