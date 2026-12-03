# Summitwest

Summitwest in Penang: For local business in Penang, Summitwest uses Franchise Manager instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Summitwest](docs/screenshots/dashboard.svg)

Franchise Manager is the local business desk Summitwest runs in Penang, Malaysia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MYR. Tax is seeded as SST at 8%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Summitwest
- Admin at `/admin` with a dashboard that counts every book in MYR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SUMM-0960`
- Three roles: owner, lead, and floor
- Sample rows that name Summitwest and are not the rows of another app
- Chat on the public site
- Malaysia profile: MYR, SST 8%, timezone Asia/Kuala_Lumpur, locale en_MY, address 1060 George Town
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Summitwest uses Franchise Manager to keep the day's work in Penang: the main record, the people who pay, the money in MYR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, SST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SUMM-0960`

This copy is seeded for Malaysia (MYR, SST 8%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Summitwest only.

## Books

### Franchise Manager

Table `b0960_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Desk note** (`desk_note`, text)
- **Balance** (`balance_due`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Franchise Manager record 1 · Hana Pham Summitwest · Summitwest · 3880.00
- Franchise Manager record 2 · Kenji Tan Summitwest · Summitwest · 3904.00
- Franchise Manager record 3 · Mei Pham Summitwest · Summitwest · 3928.00
- Franchise Manager record 4 · Sora Tan Summitwest · Summitwest · 3952.00

### Accounts · Franchise Manager

Table `b0960_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Priority** (`priority_band`, select)
- **Location** (`location_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Franchise Manager party 1 · Minh Pham Summitwest · Summitwest · 3891.00
- Franchise Manager party 2 · Aya Tan Summitwest · Summitwest · 3915.00
- Franchise Manager party 3 · Wei Pham Summitwest · Summitwest · 3939.00
- Franchise Manager party 4 · Haruto Tan Summitwest · Summitwest · 3963.00

### Money · Summitwest

Table `b0960_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Franchise Manager cash 1 · Linh Pham Summitwest · Summitwest · 3902.00
- Franchise Manager cash 2 · Jiwoo Tan Summitwest · Summitwest · 3926.00
- Franchise Manager cash 3 · An Pham Summitwest · Summitwest · 3950.00
- Franchise Manager cash 4 · Riku Tan Summitwest · Summitwest · 3974.00

### Crew · Penang

Table `b0960_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)

Sample rows already loaded:

- Franchise Manager crew 1 · Hana Pham Summitwest · Summitwest · 3913.00
- Franchise Manager crew 2 · Kenji Tan Summitwest · Summitwest · 3937.00
- Franchise Manager crew 3 · Mei Pham Summitwest · Summitwest · 3961.00
- Franchise Manager crew 4 · Sora Tan Summitwest · Summitwest · 3985.00

### Suppliers · Franchise Manager

Table `b0960_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Franchise Manager supply 1 · Minh Pham Summitwest · Summitwest · 3924.00
- Franchise Manager supply 2 · Aya Tan Summitwest · Summitwest · 3948.00
- Franchise Manager supply 3 · Wei Pham Summitwest · Summitwest · 3972.00
- Franchise Manager supply 4 · Haruto Tan Summitwest · Summitwest · 3996.00

### Diary · Summitwest

Table `b0960_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Franchise Manager diary 1 · Linh Pham Summitwest · Summitwest · 3935.00
- Franchise Manager diary 2 · Jiwoo Tan Summitwest · Summitwest · 3959.00
- Franchise Manager diary 3 · An Pham Summitwest · Summitwest · 3983.00
- Franchise Manager diary 4 · Riku Tan Summitwest · Summitwest · 4007.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Summitwest Owner | admin@example.com | password | Every book, settings, and users |
| Hana Pham Summitwest | manager@franchise-manager.test | password | Money, crew, and suppliers |
| Kenji Tan Summitwest | staff@franchise-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Franchise Manager**. The first sample already there is “Franchise Manager record 1 · Hana Pham Summitwest · Summitwest”.
3. The lead checks **Money · Summitwest** and marks what was paid.
4. Crew changes go on **Crew · Penang**. Supplier changes go on **Suppliers · Franchise Manager**.
5. The day closes with a line on **Diary · Summitwest**.
6. Settings is where the owner changes the logo, the Malaysia tax, or the MYR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Summitwest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Summitwest uses it for the desk assistant: draft a reply, summarize **Diary · Summitwest**, or turn a local business note into a customer message in the language of Malaysia.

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

Summitwest uses it when a MYR document has to print in the script Penang actually uses. An invoice prefix `SUMM-0960`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Franchise Manager stay readable in the local script. A post, a knowledge article, or a record title from **Franchise Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Summitwest in Penang
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in MYR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Malaysia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

