# Deploy to Render + db4free.net (free MySQL)

End result: public URL like `https://blood-bank-sehreen.onrender.com/` with a free MySQL backend.

Total time: ~30-40 min. Free, no credit card.

**Heads up:** Render free tier sleeps after 15 min idle. First request after sleep takes 30-60s to wake up. Fine for a viva demo.

---

## Step 1 — Free MySQL on db4free.net (5 min)

1. Go to https://www.db4free.net/signup.php
2. Fill the form:
   - **Database name:** `bloodbank_<yourname>` (must be unique globally — try `bloodbank_sehreen`)
   - **Username:** same as DB name usually works
   - **Password:** pick a strong one and **write it down**
   - **Email:** your email
3. Submit → check inbox → click activation link.
4. Note these values — you'll need them in Step 4:
   - **Host:** `db4free.net`
   - **Port:** `3306`
   - **Database:** `bloodbank_sehreen` (whatever you chose)
   - **Username:** `bloodbank_sehreen`
   - **Password:** (what you set)

---

## Step 2 — Import schema into db4free (3 min)

1. Open https://www.db4free.net/phpMyAdmin/
2. Login with your db4free username + password.
3. On the left, click your database name (`bloodbank_sehreen`).
4. Top menu → **Import** tab → Choose File → pick `schema.sql` from this folder.

   **⚠️ Edit `schema.sql` first** — delete the top 2 lines if they exist:
   ```
   CREATE DATABASE IF NOT EXISTS blood_bank;
   USE blood_bank;
   ```
   (db4free won't let you create databases, only use the one they gave you.)
5. Click **Go**. You should see 4 tables: `donors`, `hospitals`, `blood_requests`, `donation_history`.

---

## Step 3 — Push code to GitHub (10 min)

1. Create a GitHub account if you don't have one: https://github.com/signup
2. Create a new repository:
   - https://github.com/new
   - Name: `blood-bank`
   - **Public** (Render free tier needs public repo, or you connect via OAuth)
   - **Do not** initialize with README — we have one.
   - Click **Create repository**.
3. In your terminal (Mac Terminal or Windows PowerShell), in this project folder:
   ```bash
   cd /Users/sajidjavid/Downloads/blood_bank
   git add .
   git commit -m "Initial commit: blood bank project"
   git branch -M main
   git remote add origin https://github.com/YOUR_USERNAME/blood-bank.git
   git push -u origin main
   ```
   (Replace `YOUR_USERNAME` with your actual GitHub username.)
4. Refresh the GitHub repo page — files should appear.

---

## Step 4 — Deploy on Render (10 min)

1. Go to https://render.com → **Sign Up** with GitHub (fastest — auto-grants repo access).
2. After signup, dashboard → **New +** → **Web Service**.
3. Connect the repo you just created (`blood-bank`).
4. Configure:
   - **Name:** `blood-bank-sehreen` (becomes your subdomain)
   - **Region:** Singapore (closest to India)
   - **Branch:** `main`
   - **Runtime:** **Docker** (Render auto-detects the Dockerfile)
   - **Instance Type:** **Free**
5. Scroll down to **Environment Variables** → **Add Environment Variable** 4 times:

   | Key | Value |
   |---|---|
   | `DB_HOST` | `db4free.net` |
   | `DB_USER` | `bloodbank_sehreen` *(your db4free username)* |
   | `DB_PASS` | *(your db4free password)* |
   | `DB_NAME` | `bloodbank_sehreen` *(your db4free database name)* |

6. Click **Create Web Service**.
7. Build + deploy takes 3-5 min. Watch the logs scroll. When you see `apache2-foreground` at the bottom, it's live.

---

## Step 5 — Open your site 🎉

Render gives you a URL at the top of the service page:
```
https://blood-bank-sehreen.onrender.com/
```

- Homepage with student info → ✅ deployed.
- Try **Register as Donor** then **Admin Dashboard** to confirm DB works.

---

## Updates after first deploy

Every time you push to GitHub, Render auto-redeploys:
```bash
git add .
git commit -m "your message"
git push
```
Render rebuilds in 2-3 min. DB stays untouched.

---

## Troubleshooting

| Problem | Fix |
|---|---|
| **"Connection failed: Access denied"** | Env vars wrong on Render. Service → Environment → re-check all 4. Save → Manual Deploy → Deploy latest commit. |
| **Render build fails on `docker-php-ext-install`** | Network blip on Docker Hub — click **Manual Deploy → Clear build cache & deploy**. |
| **502 / "Application failed to respond"** | Render couldn't bind to PORT. Check service logs; the Dockerfile already handles `$PORT`. |
| **Site sleeps and is slow on first hit** | Free tier behavior. Upgrade to $7/mo Starter or accept the 30-60s cold start. |
| **db4free.net is slow** | Their free server is shared and intentionally throttled. For better speed: Aiven free trial or PlanetScale (but those need cards). |

---

## What's already prepared in this folder

- `Dockerfile` — Render reads this automatically.
- `.dockerignore` — keeps the image small.
- `db.php` — reads env vars (no creds in code, safe for public repo).
- `schema.sql` — DB tables + sample data.
