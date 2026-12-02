# Fieldworks

In Santiago, Fieldworks runs Appointment Retail as the daily book of the shop, from the first quote to the paid invoice.

![Dashboard of Fieldworks](docs/screenshots/dashboard.svg)

Appointment Retail is the retail desk Fieldworks runs in Santiago, Chile. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CLP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fieldworks
- Admin at `/admin` with a dashboard that counts every book in CLP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FIEL-0058`
- Three roles: owner, lead, and floor
- Sample rows that name Fieldworks and are not the rows of another app
- Chat on the public site
- Chile profile: CLP, IVA 19%, timezone America/Santiago, locale es_CL, address 158 Avenida Providencia
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fieldworks uses Appointment Retail to keep the day's work in Santiago: the main record, the people who pay, the money in CLP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FIEL-0058`

This copy is seeded for Chile (CLP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fieldworks only.

## Books

### Appointment Retail

Table `b0058_record`.

- **Visit** (`visit_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Minutes** (`duration_min`, int)
- **Visit state** (`visit_state`, select)
- **Reminder sent** (`reminder_sent`, bool)
- **Floor note** (`floor_note`, text)

Sample rows already loaded:

- Appointment Retail record 1 · Mateo Fernandes Fieldworks · Fieldworks · 1142.00
- Appointment Retail record 2 · Sofia Ibarra Fieldworks · Fieldworks · 1166.00
- Appointment Retail record 3 · Camila Fernandes Fieldworks · Fieldworks · 1190.00
- Appointment Retail record 4 · Andre Ibarra Fieldworks · Fieldworks · 1214.00

### Accounts · Appointment Retail

Table `b0058_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **City** (`city_name`, string)
- **Reference** (`reference_code`, string)

Sample rows already loaded:

- Appointment Retail party 1 · Lucia Fernandes Fieldworks · Fieldworks · 1153.00
- Appointment Retail party 2 · Diego Ibarra Fieldworks · Fieldworks · 1177.00
- Appointment Retail party 3 · Valentina Fernandes Fieldworks · Fieldworks · 1201.00
- Appointment Retail party 4 · Noah Ibarra Fieldworks · Fieldworks · 1225.00

### Money · Fieldworks

Table `b0058_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)

Sample rows already loaded:

- Appointment Retail cash 1 · Isabella Fernandes Fieldworks · Fieldworks · 1164.00
- Appointment Retail cash 2 · Leo Ibarra Fieldworks · Fieldworks · 1188.00
- Appointment Retail cash 3 · Maya Fernandes Fieldworks · Fieldworks · 1212.00
- Appointment Retail cash 4 · Owen Ibarra Fieldworks · Fieldworks · 1236.00

### Crew · Santiago

Table `b0058_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Appointment Retail crew 1 · Mateo Fernandes Fieldworks · Fieldworks · 1175.00
- Appointment Retail crew 2 · Sofia Ibarra Fieldworks · Fieldworks · 1199.00
- Appointment Retail crew 3 · Camila Fernandes Fieldworks · Fieldworks · 1223.00
- Appointment Retail crew 4 · Andre Ibarra Fieldworks · Fieldworks · 1247.00

### Suppliers · Appointment Retail

Table `b0058_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Appointment Retail supply 1 · Lucia Fernandes Fieldworks · Fieldworks · 1186.00
- Appointment Retail supply 2 · Diego Ibarra Fieldworks · Fieldworks · 1210.00
- Appointment Retail supply 3 · Valentina Fernandes Fieldworks · Fieldworks · 1234.00
- Appointment Retail supply 4 · Noah Ibarra Fieldworks · Fieldworks · 1258.00

### Diary · Fieldworks

Table `b0058_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Appointment Retail diary 1 · Isabella Fernandes Fieldworks · Fieldworks · 1197.00
- Appointment Retail diary 2 · Leo Ibarra Fieldworks · Fieldworks · 1221.00
- Appointment Retail diary 3 · Maya Fernandes Fieldworks · Fieldworks · 1245.00
- Appointment Retail diary 4 · Owen Ibarra Fieldworks · Fieldworks · 1269.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fieldworks Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Fernandes Fieldworks | manager@appointment-retail.test | password | Money, crew, and suppliers |
| Sofia Ibarra Fieldworks | staff@appointment-retail.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Appointment Retail**. The first sample already there is “Appointment Retail record 1 · Mateo Fernandes Fieldworks · Fieldworks”.
3. The lead checks **Money · Fieldworks** and marks what was paid.
4. Crew changes go on **Crew · Santiago**. Supplier changes go on **Suppliers · Appointment Retail**.
5. The day closes with a line on **Diary · Fieldworks**.
6. Settings is where the owner changes the logo, the Chile tax, or the CLP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fieldworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fieldworks uses it for the desk assistant: draft a reply, summarize **Diary · Fieldworks**, or turn a retail note into a customer message in the language of Chile.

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

Fieldworks uses it when a CLP document has to print in the script Santiago actually uses. An invoice prefix `FIEL-0058`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Appointment Retail stay readable in the local script. A post, a knowledge article, or a record title from **Appointment Retail** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fieldworks in Santiago
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in CLP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Chile and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

