# Crownyard

Crownyard's Construction Event Planner is the construction record: a customer, a job, a price, and the person who did the work.

![Dashboard of Crownyard](docs/screenshots/dashboard.svg)

Construction Event Planner is the construction desk Crownyard runs in Karachi, Pakistan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PKR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Crownyard
- Admin at `/admin` with a dashboard that counts every book in PKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CROW-0279`
- Three roles: owner, lead, and floor
- Sample rows that name Crownyard and are not the rows of another app
- Chat on the public site
- Pakistan profile: PKR, GST 18%, timezone Asia/Karachi, locale en_PK, address 379 Shahrah-e-Faisal
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Crownyard uses Construction Event Planner to keep the day's work in Karachi: the main record, the people who pay, the money in PKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CROW-0279`

This copy is seeded for Pakistan (PKR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Crownyard only.

## Books

### Construction Event Planner

Table `b0279_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Cost to date** (`cost_to_date`, decimal)
- **Safe to work** (`safe_to_work`, bool)
- **Window start** (`window_start`, datetime)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Construction Event Planner record 1 · Amina Begum Crownyard · Crownyard · 541.00
- Construction Event Planner record 2 · Yusuf Islam Crownyard · Crownyard · 565.00
- Construction Event Planner record 3 · Noor Begum Crownyard · Crownyard · 589.00
- Construction Event Planner record 4 · Farid Islam Crownyard · Crownyard · 613.00

### Accounts · Construction Event Planner

Table `b0279_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Account note** (`account_note`, text)
- **Channel** (`channel_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Construction Event Planner party 1 · Hana Begum Crownyard · Crownyard · 552.00
- Construction Event Planner party 2 · Imran Islam Crownyard · Crownyard · 576.00
- Construction Event Planner party 3 · Sadia Begum Crownyard · Crownyard · 600.00
- Construction Event Planner party 4 · Rahim Islam Crownyard · Crownyard · 624.00

### Money · Crownyard

Table `b0279_cash`.

- **Payer** (`payer_name`, string)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Construction Event Planner cash 1 · Lamia Begum Crownyard · Crownyard · 563.00
- Construction Event Planner cash 2 · Kabir Islam Crownyard · Crownyard · 587.00
- Construction Event Planner cash 3 · Nusrat Begum Crownyard · Crownyard · 611.00
- Construction Event Planner cash 4 · Tariq Islam Crownyard · Crownyard · 635.00

### Crew · Karachi

Table `b0279_crew`.

- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Construction Event Planner crew 1 · Amina Begum Crownyard · Crownyard · 574.00
- Construction Event Planner crew 2 · Yusuf Islam Crownyard · Crownyard · 598.00
- Construction Event Planner crew 3 · Noor Begum Crownyard · Crownyard · 622.00
- Construction Event Planner crew 4 · Farid Islam Crownyard · Crownyard · 646.00

### Suppliers · Construction Event Planner

Table `b0279_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Construction Event Planner supply 1 · Hana Begum Crownyard · Crownyard · 585.00
- Construction Event Planner supply 2 · Imran Islam Crownyard · Crownyard · 609.00
- Construction Event Planner supply 3 · Sadia Begum Crownyard · Crownyard · 633.00
- Construction Event Planner supply 4 · Rahim Islam Crownyard · Crownyard · 657.00

### Diary · Crownyard

Table `b0279_diary`.

- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Construction Event Planner diary 1 · Lamia Begum Crownyard · Crownyard · 596.00
- Construction Event Planner diary 2 · Kabir Islam Crownyard · Crownyard · 620.00
- Construction Event Planner diary 3 · Nusrat Begum Crownyard · Crownyard · 644.00
- Construction Event Planner diary 4 · Tariq Islam Crownyard · Crownyard · 668.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Crownyard Owner | admin@example.com | password | Every book, settings, and users |
| Amina Begum Crownyard | manager@construction-event-planner.test | password | Money, crew, and suppliers |
| Yusuf Islam Crownyard | staff@construction-event-planner.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Construction Event Planner**. The first sample already there is “Construction Event Planner record 1 · Amina Begum Crownyard · Crownyard”.
3. The lead checks **Money · Crownyard** and marks what was paid.
4. Crew changes go on **Crew · Karachi**. Supplier changes go on **Suppliers · Construction Event Planner**.
5. The day closes with a line on **Diary · Crownyard**.
6. Settings is where the owner changes the logo, the Pakistan tax, or the PKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Crownyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Crownyard uses it for the desk assistant: draft a reply, summarize **Diary · Crownyard**, or turn a construction note into a customer message in the language of Pakistan.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Crownyard uses it when a PKR document has to print in the script Karachi actually uses. An invoice prefix `CROW-0279`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Construction Event Planner stay readable in the local script. A post, a knowledge article, or a record title from **Construction Event Planner** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Crownyard in Karachi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in PKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Pakistan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

