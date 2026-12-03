# Swiftfield

Swiftfield keeps Professional Timesheet on one screen so a professional services team in Lagos can see jobs, stock, and cash together.

![Dashboard of Swiftfield](docs/screenshots/dashboard.svg)

Professional Timesheet is the professional services desk Swiftfield runs in Lagos, Nigeria. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NGN. Tax is seeded as VAT at 7.5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Swiftfield
- Admin at `/admin` with a dashboard that counts every book in NGN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SWIF-0675`
- Three roles: owner, lead, and floor
- Sample rows that name Swiftfield and are not the rows of another app
- Chat on the public site
- Nigeria profile: NGN, VAT 7.5%, timezone Africa/Lagos, locale en_NG, address 775 Adeola Odeku
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Swiftfield uses Professional Timesheet to keep the day's work in Lagos: the main record, the people who pay, the money in NGN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SWIF-0675`

This copy is seeded for Nigeria (NGN, VAT 7.5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Swiftfield only.

## Books

### Professional Timesheet

Table `b0675_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Reference** (`reference_code`, string)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Professional Timesheet record 1 · Amara Osei Swiftfield · Swiftfield · 3265.00
- Professional Timesheet record 2 · Chika Boateng Swiftfield · Swiftfield · 3289.00
- Professional Timesheet record 3 · Kwame Osei Swiftfield · Swiftfield · 3313.00
- Professional Timesheet record 4 · Amina Boateng Swiftfield · Swiftfield · 3337.00

### Accounts · Professional Timesheet

Table `b0675_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Approved** (`approved_flag`, bool)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Professional Timesheet party 1 · Jelani Osei Swiftfield · Swiftfield · 3276.00
- Professional Timesheet party 2 · Zuri Boateng Swiftfield · Swiftfield · 3300.00
- Professional Timesheet party 3 · Kofi Osei Swiftfield · Swiftfield · 3324.00
- Professional Timesheet party 4 · Ayo Boateng Swiftfield · Swiftfield · 3348.00

### Money · Swiftfield

Table `b0675_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Professional Timesheet cash 1 · Imani Osei Swiftfield · Swiftfield · 3287.00
- Professional Timesheet cash 2 · Thabo Boateng Swiftfield · Swiftfield · 3311.00
- Professional Timesheet cash 3 · Nia Osei Swiftfield · Swiftfield · 3335.00
- Professional Timesheet cash 4 · Sefu Boateng Swiftfield · Swiftfield · 3359.00

### Crew · Lagos

Table `b0675_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Professional Timesheet crew 1 · Amara Osei Swiftfield · Swiftfield · 3298.00
- Professional Timesheet crew 2 · Chika Boateng Swiftfield · Swiftfield · 3322.00
- Professional Timesheet crew 3 · Kwame Osei Swiftfield · Swiftfield · 3346.00
- Professional Timesheet crew 4 · Amina Boateng Swiftfield · Swiftfield · 3370.00

### Suppliers · Professional Timesheet

Table `b0675_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Professional Timesheet supply 1 · Jelani Osei Swiftfield · Swiftfield · 3309.00
- Professional Timesheet supply 2 · Zuri Boateng Swiftfield · Swiftfield · 3333.00
- Professional Timesheet supply 3 · Kofi Osei Swiftfield · Swiftfield · 3357.00
- Professional Timesheet supply 4 · Ayo Boateng Swiftfield · Swiftfield · 3381.00

### Diary · Swiftfield

Table `b0675_diary`.

- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Professional Timesheet diary 1 · Imani Osei Swiftfield · Swiftfield · 3320.00
- Professional Timesheet diary 2 · Thabo Boateng Swiftfield · Swiftfield · 3344.00
- Professional Timesheet diary 3 · Nia Osei Swiftfield · Swiftfield · 3368.00
- Professional Timesheet diary 4 · Sefu Boateng Swiftfield · Swiftfield · 3392.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Swiftfield Owner | admin@example.com | password | Every book, settings, and users |
| Amara Osei Swiftfield | manager@professional-timesheet.test | password | Money, crew, and suppliers |
| Chika Boateng Swiftfield | staff@professional-timesheet.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional Timesheet**. The first sample already there is “Professional Timesheet record 1 · Amara Osei Swiftfield · Swiftfield”.
3. The lead checks **Money · Swiftfield** and marks what was paid.
4. Crew changes go on **Crew · Lagos**. Supplier changes go on **Suppliers · Professional Timesheet**.
5. The day closes with a line on **Diary · Swiftfield**.
6. Settings is where the owner changes the logo, the Nigeria tax, or the NGN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Swiftfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Swiftfield uses it for the desk assistant: draft a reply, summarize **Diary · Swiftfield**, or turn a professional services note into a customer message in the language of Nigeria.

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

Swiftfield uses it when a NGN document has to print in the script Lagos actually uses. An invoice prefix `SWIF-0675`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional Timesheet stay readable in the local script. A post, a knowledge article, or a record title from **Professional Timesheet** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Swiftfield in Lagos
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in NGN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nigeria and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

