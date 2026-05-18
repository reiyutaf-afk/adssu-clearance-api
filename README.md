# ADSSU Clearance API — Railway Deployment Guide

## Steps to deploy (5 minutes)

### 1. Create a GitHub repository
1. Go to https://github.com and sign in (or create a free account)
2. Click the **+** button → **New repository**
3. Name it `adssu-clearance-api`
4. Set it to **Public**
5. Click **Create repository**
6. Upload ALL files from this zip into the repository

### 2. Deploy to Railway
1. Go to https://railway.app and sign in with your GitHub account
2. Click **New Project** → **Deploy from GitHub repo**
3. Select your `adssu-clearance-api` repository
4. Railway will auto-detect PHP and start deploying

### 3. Add environment variables (optional but recommended)
In your Railway project → **Variables** tab, add:
```
DB_HOST = sql111.infinityfree.com
DB_USER = if0_41905032
DB_PASS = Adssu2026
DB_NAME = if0_41905032_adssu_clearance
```
(The code already has these as fallback defaults, so this step is optional)

### 4. Get your Railway URL
1. In Railway → **Settings** tab → **Domains** → click **Generate Domain**
2. You will get a URL like: `https://adssu-clearance-api-production.up.railway.app`

### 5. Update your desktop app
1. Open `ApiClient.vb` in Visual Studio
2. Change `BASE_URL` to your Railway URL:
```vb
Public Const BASE_URL As String = "https://your-project-name.up.railway.app"
```
3. Rebuild the app

### 6. Test it
Visit your Railway URL in a browser — you should see:
```json
{"service":"ADSSU Clearance API","status":"running","version":"1.0"}
```

## API Endpoints
- `POST /login.php` — Admin login
- `GET  /get_students.php` — List students
- `GET  /get_clearance.php` — Get clearance records
- `GET  /get_departments.php` — List departments
- `GET  /get_stats.php` — Dashboard stats
- `GET  /get_overview.php` — Student overview
- `POST /add_student.php` — Add a student
- `POST /update_clearance.php` — Approve/reject clearance
