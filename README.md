# Lanternandco

In Paris, Lanternandco runs Review Manager Clinic as the daily book of the clinic, from the first quote to the paid invoice.

![Dashboard of Lanternandco](docs/screenshots/dashboard.svg)

Review Manager Clinic is the healthcare desk Lanternandco runs in Paris, France. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as TVA at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lanternandco
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LANT-0338`
- Three roles: owner, lead, and floor
- Sample rows that name Lanternandco and are not the rows of another app
- Chat on the public site
- France profile: EUR, TVA 20%, timezone Europe/Paris, locale fr_FR, address 438 Rue de Rivoli
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lanternandco uses Review Manager Clinic to keep the day's work in Paris: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, TVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LANT-0338`

This copy is seeded for France (EUR, TVA 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lanternandco only.

## Books

### Review Manager Clinic

Table `b0338_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Channel** (`channel_name`, string)
- **Renewal** (`renewal_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Review Manager Clinic record 1 · Elena Lind Lanternandco · Lanternandco · 1662.00
- Review Manager Clinic record 2 · Jonas Keller Lanternandco · Lanternandco · 1686.00
- Review Manager Clinic record 3 · Ines Lind Lanternandco · Lanternandco · 1710.00
- Review Manager Clinic record 4 · Hugo Keller Lanternandco · Lanternandco · 1734.00

### Accounts · Review Manager Clinic

Table `b0338_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Consent** (`consent_on_file`, bool)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)

Sample rows already loaded:

- Review Manager Clinic party 1 · Greta Lind Lanternandco · Lanternandco · 1673.00
- Review Manager Clinic party 2 · Luca Keller Lanternandco · Lanternandco · 1697.00
- Review Manager Clinic party 3 · Freya Lind Lanternandco · Lanternandco · 1721.00
- Review Manager Clinic party 4 · Mateo Keller Lanternandco · Lanternandco · 1745.00

### Money · Lanternandco

Table `b0338_cash`.

- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Review Manager Clinic cash 1 · Clara Lind Lanternandco · Lanternandco · 1684.00
- Review Manager Clinic cash 2 · Soren Keller Lanternandco · Lanternandco · 1708.00
- Review Manager Clinic cash 3 · Petra Lind Lanternandco · Lanternandco · 1732.00
- Review Manager Clinic cash 4 · Nolan Keller Lanternandco · Lanternandco · 1756.00

### Crew · Paris

Table `b0338_crew`.

- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)

Sample rows already loaded:

- Review Manager Clinic crew 1 · Elena Lind Lanternandco · Lanternandco · 1695.00
- Review Manager Clinic crew 2 · Jonas Keller Lanternandco · Lanternandco · 1719.00
- Review Manager Clinic crew 3 · Ines Lind Lanternandco · Lanternandco · 1743.00
- Review Manager Clinic crew 4 · Hugo Keller Lanternandco · Lanternandco · 1767.00

### Suppliers · Review Manager Clinic

Table `b0338_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Review Manager Clinic supply 1 · Greta Lind Lanternandco · Lanternandco · 1706.00
- Review Manager Clinic supply 2 · Luca Keller Lanternandco · Lanternandco · 1730.00
- Review Manager Clinic supply 3 · Freya Lind Lanternandco · Lanternandco · 1754.00
- Review Manager Clinic supply 4 · Mateo Keller Lanternandco · Lanternandco · 1778.00

### Diary · Lanternandco

Table `b0338_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Review Manager Clinic diary 1 · Clara Lind Lanternandco · Lanternandco · 1717.00
- Review Manager Clinic diary 2 · Soren Keller Lanternandco · Lanternandco · 1741.00
- Review Manager Clinic diary 3 · Petra Lind Lanternandco · Lanternandco · 1765.00
- Review Manager Clinic diary 4 · Nolan Keller Lanternandco · Lanternandco · 1789.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lanternandco Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Lanternandco | manager@review-manager-clinic.test | password | Money, crew, and suppliers |
| Jonas Keller Lanternandco | staff@review-manager-clinic.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Review Manager Clinic**. The first sample already there is “Review Manager Clinic record 1 · Elena Lind Lanternandco · Lanternandco”.
3. The lead checks **Money · Lanternandco** and marks what was paid.
4. Crew changes go on **Crew · Paris**. Supplier changes go on **Suppliers · Review Manager Clinic**.
5. The day closes with a line on **Diary · Lanternandco**.
6. Settings is where the owner changes the logo, the France tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lanternandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lanternandco uses it for the desk assistant: draft a reply, summarize **Diary · Lanternandco**, or turn a healthcare note into a customer message in the language of France.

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

Lanternandco uses it when a EUR document has to print in the script Paris actually uses. An invoice prefix `LANT-0338`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Review Manager Clinic stay readable in the local script. A post, a knowledge article, or a record title from **Review Manager Clinic** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lanternandco in Paris
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for France and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

