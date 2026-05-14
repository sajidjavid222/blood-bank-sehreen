# Blood Donor Management System 🩸

Yeh ek simple aur beginner-friendly web project hai jo Core PHP aur MySQL database ka use karke banaya gaya hai. Yeh project 6th Semester Diploma students ke final submission aur viva ke liye design kiya gaya hai.

## 🎓 Student Details
- **Student Name:** Sehreen Altaf
- **Semester:** 6
- **Department:** Computer Engineering
- **College:** Govt Women's Polytechnic
- **Location:** Bemina, Srinagar
- **Project Guide:** Roshan Ara

## 🚀 Project Features
1. **Donor Management** — naye blood donors register karna, availability set karna, blood group ke hisaab se search karna.
2. **Admin Dashboard** — Total Donors, Hospitals, Blood Requests aur Available Donors ka count.
3. **Hospital Management** — naye hospitals add karna aur unki list dekhna.
4. **Blood Requests** — patient ke liye blood request banana aur status `Pending` → `Completed` karna.
5. **Donation History** — kis donor ne kab kitne units donate kiye, sabka record.

## 🛠️ Technologies Used
- **Frontend:** HTML, CSS, basic Bootstrap.
- **Backend:** Core PHP (procedural).
- **Database:** MySQL.

---

## ⚙️ How to Run — Choose ONE option

Project chalane ke do tarike hain. **Option A** (XAMPP) sabse aasaan hai agar Windows user ke paas XAMPP already installed hai. **Option B** (Docker) ek hi command me sab kuch chala deta hai.

---

### Option A — XAMPP (Windows, sabse aasaan)

**Step 1.** XAMPP install karein (agar nahi hai): https://www.apachefriends.org/download.html

**Step 2.** XAMPP Control Panel kholein aur **Apache** + **MySQL** ko *Start* karein.

**Step 3.** Yeh `blood_bank` folder copy karke yahan paste karein:
```
C:\xampp\htdocs\blood_bank
```

**Step 4.** Database import karein:
- Browser me kholein: `http://localhost/phpmyadmin/`
- Upar **Import** tab pe click karein.
- Is folder ki `schema.sql` file choose karein → **Go** dabayein.
- (Tables aur sample data dono ban jayenge.)

**Step 5.** Browser me kholein:
```
http://localhost/blood_bank/
```
Bas, site chal rahi hai. ✅

---

### Option B — Docker (one-command, koi XAMPP nahi chahiye)

Agar Windows user ke paas **Docker Desktop** install hai (https://www.docker.com/products/docker-desktop), to sirf ek command:

```bash
docker compose up
```

Phir browser me:
- **Website:**     http://localhost:8080
- **phpMyAdmin:**  http://localhost:8081  (server=`db`, user=`root`, password=`root`)

Schema apne aap import ho jata hai (`schema.sql` first startup pe load hoti hai). Stop karne ke liye: `Ctrl + C` ya `docker compose down`.

---

## 📂 File Structure

| File | Purpose |
|---|---|
| `db.php` | Database connection (auto XAMPP/Docker detect karta hai) |
| `index.php` | Homepage |
| `dashboard.php` | Admin dashboard (stats + nav) |
| `register.php`, `save_donor.php` | Donor registration |
| `search.php`, `results.php` | Donor search by blood group |
| `admin.php`, `delete.php` | All donors list + delete |
| `add_hospital.php`, `save_hospital.php`, `hospital_list.php`, `delete_hospital.php` | Hospital module |
| `blood_request.php`, `save_request.php`, `request_list.php`, `update_status.php`, `delete_request.php` | Blood request module |
| `donation_history.php`, `save_history.php`, `history_list.php` | Donation history module |
| `style.css` | Basic styling |
| `schema.sql` | Database + tables + sample data (import this) |
| `docker-compose.yml` | One-command Docker setup |

---

## 🐞 Troubleshooting

- **"Connection failed: Access denied"** — XAMPP me MySQL root ka password set kiya hua hai. `db.php` me `$pass` set karein, ya `.env`-style: command prompt me `set DB_PASS=yourpass` chalakar phir Apache restart karein.
- **Docker port already in use** — `docker-compose.yml` me `8080:80` ko `8090:80` kar dein (ya jo bhi free port ho).
- **phpMyAdmin me table nahi dikh raha** — refresh karein; ya `schema.sql` ko manually Import tab se chalayein.
