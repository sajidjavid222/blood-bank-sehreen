# Deploy to InfinityFree (free PHP + MySQL hosting)

End result: aapki site ek public URL pe live ho jayegi like
`https://blood-bank-yourname.infinityfreeapp.com/`

Time: ~15 minutes. No credit card. No CLI.

---

## Step 1 — InfinityFree account banayein

1. Open https://infinityfree.com → **Sign Up** → email + password.
2. Login → **Create Account** → ek subdomain choose karein (e.g. `blood-bank-sehreen`). Yeh aapki public URL banegi.
3. Account ban-ne ke baad **Control Panel** kholein. Yahan sab kuch milega.

---

## Step 2 — MySQL Database banayein

1. Control Panel me **MySQL Databases** kholein.
2. **Create Database** → naam dein, e.g. `blood_bank`.
3. Ban-ne ke baad table me yeh 4 cheezein note karein (apne hisab se alag honge):
   - **Database name:** `if0_12345678_blood_bank`
   - **Database user:** `if0_12345678`
   - **Database password:** (jo aapne register pe set kiya — same as control panel password by default)
   - **Database host:** `sql123.infinityfree.com`

   *(Yeh values aapko Step 4 me chahiye hongi — abhi note kar lein.)*

---

## Step 3 — Schema import karein (tables banao)

1. Same MySQL Databases page pe, apni DB ke saamne **phpMyAdmin** link click karein.
2. phpMyAdmin me upar **Import** tab.
3. **Choose File** → is folder ki `schema.sql` choose karein.
4. **⚠️ Important:** schema.sql ke pehli 2 lines me `CREATE DATABASE` aur `USE blood_bank` hain — InfinityFree pe DB already bani hui hai (Step 2 me), to in 2 lines ko **delete** kar dein file me **import se pehle**. Ya phir Import ke baad agar error aaye to ignore karein, tables phir bhi ban jate hain.

   *(Easiest: file kholein notepad me, top ki yeh 3 lines hatao:*
   ```
   CREATE DATABASE IF NOT EXISTS blood_bank;
   USE blood_bank;
   ```
   *aur save karke import karein.)*

5. **Go** → "Import successfully finished" aana chahiye. Left sidebar me 4 tables dikhne chahiyein: `donors`, `hospitals`, `blood_requests`, `donation_history`.

---

## Step 4 — `db.php` me apni DB details daalein

`db.php` kholein (notepad me) aur sirf upar wali 4 lines edit karein. Step 2 wali values yahan paste karein:

```php
$server = "sql123.infinityfree.com";            // <- Database host
$user   = "if0_12345678";                       // <- Database user
$pass   = "yourPassword";                       // <- Database password
$db     = "if0_12345678_blood_bank";            // <- Database name
```

File save karein.

---

## Step 5 — Files upload karein

1. Control Panel → **File Manager** kholein (online file manager khulega).
2. Left side me `htdocs/` folder kholein. Andar ek default `index2.html` ya similar hoga — **delete** kar dein.
3. Upar **Upload** button → saari project files select karein:
   - `db.php`, `index.php`, `dashboard.php`, `admin.php`, `style.css`
   - `register.php`, `save_donor.php`, `search.php`, `results.php`, `delete.php`
   - `add_hospital.php`, `save_hospital.php`, `hospital_list.php`, `delete_hospital.php`
   - `blood_request.php`, `save_request.php`, `request_list.php`, `update_status.php`, `delete_request.php`
   - `donation_history.php`, `save_history.php`, `history_list.php`

   **Skip karein** (InfinityFree pe inki zaroorat nahi):
   - `docker-compose.yml`
   - `.gitignore`
   - `README.md` (optional — skip)
   - `INFINITYFREE_DEPLOY.md` (yeh file)

   *(Tip: easiest tarika — `blood_bank_deploy.zip` file upload karein directly, phir File Manager me right-click → Extract. Saare files ek baar me chad jate hain.)*

4. Upload complete hone ka wait karein.

---

## Step 6 — Site kholein! 🎉

Browser me apna URL:
```
http://blood-bank-sehreen.infinityfreeapp.com/
```
(Jo subdomain aapne Step 1 me chuna tha.)

- "Register as Donor" se ek donor add karke test karein.
- "Admin Dashboard" me counts dikhne chahiyein.

---

## Common Issues

| Problem | Fix |
|---|---|
| **"Connection failed: Access denied"** | `db.php` me credentials galat hain. Step 4 dobara check karein. |
| **"Unknown database 'blood_bank'"** | `db.php` me `$db` ko full InfinityFree naam dein (`if0_xxx_blood_bank`), sirf `blood_bank` nahi. |
| **Site shows InfinityFree placeholder page** | `htdocs/` me purana `index2.html` hai — usse delete karein. |
| **"403 Forbidden"** | Wait 5 min (account activation), ya browser pe `?i=1` add karke try karein (InfinityFree anti-bot check). |
| **Tables me "Pending..." status alag dikh raha** | DB import partial hua — phpMyAdmin me drop tables → Step 3 re-run. |

## Updates karne ke liye

Baad me agar code change karein, sirf changed files ko File Manager se re-upload karein (overwrite "Yes" karein). DB chhune ki zaroorat nahi.
