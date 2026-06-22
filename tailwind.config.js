# Victoria Visa Consultants CRM

Enterprise-grade CRM for Victoria Visa Consultants — built with React, Tailwind CSS, and Recharts.

---

## 🚀 Quick Start (Local Development)

### Prerequisites
- Node.js 18+ installed
- npm or yarn

### Steps

```bash
# 1. Unzip and enter the folder
unzip victoria-visa-crm.zip
cd victoria-visa-crm

# 2. Install dependencies
npm install

# 3. Install Tailwind CSS
npm install -D tailwindcss postcss autoprefixer

# 4. Start development server
npm start
```

Open [http://localhost:3000](http://localhost:3000) in your browser.

---

## 🏗️ Production Build

```bash
npm run build
```

The `build/` folder contains the optimised static files ready to deploy.

---

## ☁️ Deployment Options

### Option 1 — Netlify (Easiest)
1. Run `npm run build`
2. Drag & drop the `build/` folder to [netlify.com/drop](https://netlify.com/drop)
3. Done — you get a live URL instantly.

Or via CLI:
```bash
npm install -g netlify-cli
netlify deploy --prod --dir=build
```

### Option 2 — Vercel
```bash
npm install -g vercel
vercel --prod
```

### Option 3 — cPanel / Shared Hosting
1. Run `npm run build`
2. Upload contents of `build/` to `public_html/` via FTP
3. Done.

### Option 4 — Firebase Hosting
```bash
npm install -g firebase-tools
firebase login
firebase init hosting   # set public dir to: build
npm run build
firebase deploy
```

### Option 5 — AWS S3 + CloudFront
1. Run `npm run build`
2. Upload `build/` to an S3 bucket with static website hosting enabled
3. Set index document: `index.html`
4. Optionally add CloudFront for CDN

---

## 📁 Project Structure

```
victoria-visa-crm/
├── public/
│   ├── index.html
│   └── logo.jpg              ← Victoria Visa logo
├── src/
│   ├── App.jsx               ← Full CRM (all 12 modules)
│   ├── index.js
│   └── index.css             ← Tailwind directives
├── tailwind.config.js
├── postcss.config.js
├── package.json
└── README.md
```

---

## 🧩 Modules Included

| Module | Description |
|---|---|
| 📊 Dashboard | KPIs, charts, recent activity, holiday alerts |
| 🎯 Lead Management | Full lead table with filters, add/view modals, WhatsApp/Call/Email links |
| 👥 Clients | 360° client profiles, document completion tracker |
| 📋 Applications | Visa application pipeline with status tracking |
| 📁 Documents | Document checklist per client (9 document types) |
| ✅ Tasks & Follow-Ups | Priority-based task management |
| 💳 Payments | Revenue tracking, M-Pesa/bank/cash, outstanding balances |
| 👤 Consultants | KPI dashboard, leaderboard, conversion rates |
| 💬 Communications | Call/WhatsApp/Email log |
| 📈 Reports | Charts, export PDF/Excel/CSV |
| 🗓️ Holidays | Embassy closures, religious holidays, campaign greetings |
| ⚙️ Settings & RBAC | Role-based permissions, automation engine, security |

---

## 🎨 Branding

- Primary: `#1E3A8A`
- Secondary: `#2563EB`
- Accent: `#10B981`
- Background: `#F8FAFC`
- Dark mode: ✅ Built-in toggle

---

## 📞 Support

Victoria Visa Consultants CRM — Built for production use.
