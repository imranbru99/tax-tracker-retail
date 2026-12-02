# Pebblelane

In Bangkok, Pebblelane runs Tax Tracker Retail as the daily book of the shop, from the first quote to the paid invoice.

![Dashboard of Pebblelane](docs/screenshots/dashboard.svg)

Tax Tracker Retail is the retail desk Pebblelane runs in Bangkok, Thailand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in THB. Tax is seeded as VAT at 7%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pebblelane
- Admin at `/admin` with a dashboard that counts every book in THB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PEBB-0042`
- Three roles: owner, lead, and floor
- Sample rows that name Pebblelane and are not the rows of another app
- Chat on the public site
- Thailand profile: THB, VAT 7%, timezone Asia/Bangkok, locale th_TH, address 142 Sukhumvit
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pebblelane uses Tax Tracker Retail to keep the day's work in Bangkok: the main record, the people who pay, the money in THB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PEBB-0042`

This copy is seeded for Thailand (THB, VAT 7%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pebblelane only.

## Books

### Tax Tracker Retail

Table `b0042_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Sold on** (`sold_on`, date)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Tax Tracker Retail record 1 · Hana Nguyen · Pebblelane · 838.00
- Tax Tracker Retail record 2 · Kenji Tran · Pebblelane · 862.00
- Tax Tracker Retail record 3 · Mei Nguyen · Pebblelane · 886.00
- Tax Tracker Retail record 4 · Sora Tran · Pebblelane · 910.00

### Accounts · Tax Tracker Retail

Table `b0042_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Due** (`due_on`, date)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Tax Tracker Retail party 1 · Minh Nguyen · Pebblelane · 849.00
- Tax Tracker Retail party 2 · Aya Tran · Pebblelane · 873.00
- Tax Tracker Retail party 3 · Wei Nguyen · Pebblelane · 897.00
- Tax Tracker Retail party 4 · Haruto Tran · Pebblelane · 921.00

### Money · Pebblelane

Table `b0042_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Tax Tracker Retail cash 1 · Linh Nguyen · Pebblelane · 860.00
- Tax Tracker Retail cash 2 · Jiwoo Tran · Pebblelane · 884.00
- Tax Tracker Retail cash 3 · An Nguyen · Pebblelane · 908.00
- Tax Tracker Retail cash 4 · Riku Tran · Pebblelane · 932.00

### Crew · Bangkok

Table `b0042_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Review** (`review_on`, date)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Tax Tracker Retail crew 1 · Hana Nguyen Pebblelane · Pebblelane · 871.00
- Tax Tracker Retail crew 2 · Kenji Tran Pebblelane · Pebblelane · 895.00
- Tax Tracker Retail crew 3 · Mei Nguyen Pebblelane · Pebblelane · 919.00
- Tax Tracker Retail crew 4 · Sora Tran Pebblelane · Pebblelane · 943.00

### Suppliers · Tax Tracker Retail

Table `b0042_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Tax Tracker Retail supply 1 · Minh Nguyen Pebblelane · Pebblelane · 882.00
- Tax Tracker Retail supply 2 · Aya Tran Pebblelane · Pebblelane · 906.00
- Tax Tracker Retail supply 3 · Wei Nguyen Pebblelane · Pebblelane · 930.00
- Tax Tracker Retail supply 4 · Haruto Tran Pebblelane · Pebblelane · 954.00

### Diary · Pebblelane

Table `b0042_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Tax Tracker Retail diary 1 · Linh Nguyen Pebblelane · Pebblelane · 893.00
- Tax Tracker Retail diary 2 · Jiwoo Tran Pebblelane · Pebblelane · 917.00
- Tax Tracker Retail diary 3 · An Nguyen Pebblelane · Pebblelane · 941.00
- Tax Tracker Retail diary 4 · Riku Tran Pebblelane · Pebblelane · 965.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pebblelane Owner | admin@example.com | password | Every book, settings, and users |
| Hana Nguyen Pebblelane | manager@tax-tracker-retail.test | password | Money, crew, and suppliers |
| Kenji Tran Pebblelane | staff@tax-tracker-retail.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Tax Tracker Retail**. The first sample already there is “Tax Tracker Retail record 1 · Hana Nguyen · Pebblelane”.
3. The lead checks **Money · Pebblelane** and marks what was paid.
4. Crew changes go on **Crew · Bangkok**. Supplier changes go on **Suppliers · Tax Tracker Retail**.
5. The day closes with a line on **Diary · Pebblelane**.
6. Settings is where the owner changes the logo, the Thailand tax, or the THB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pebblelane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pebblelane uses it for the desk assistant: draft a reply, summarize **Diary · Pebblelane**, or turn a retail note into a customer message in the language of Thailand.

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

Pebblelane uses it when a THB document has to print in the script Bangkok actually uses. An invoice prefix `PEBB-0042`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Tax Tracker Retail stay readable in the local script. A post, a knowledge article, or a record title from **Tax Tracker Retail** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pebblelane in Bangkok
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in THB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Thailand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

