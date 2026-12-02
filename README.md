# Yarrowlane

In Kathmandu, Yarrowlane runs Retail Report Generator as the daily book of the shop, from the first quote to the paid invoice.

![Dashboard of Yarrowlane](docs/screenshots/dashboard.svg)

Retail Report Generator is the retail desk Yarrowlane runs in Kathmandu, Nepal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NPR. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Yarrowlane
- Admin at `/admin` with a dashboard that counts every book in NPR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `YARR-0050`
- Three roles: owner, lead, and floor
- Sample rows that name Yarrowlane and are not the rows of another app
- Chat on the public site
- Nepal profile: NPR, VAT 13%, timezone Asia/Kathmandu, locale ne_NP, address 150 Durbar Marg
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Yarrowlane uses Retail Report Generator to keep the day's work in Kathmandu: the main record, the people who pay, the money in NPR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `YARR-0050`

This copy is seeded for Nepal (NPR, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Yarrowlane only.

## Books

### Retail Report Generator

Table `b0050_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Taxable** (`taxable_item`, bool)
- **Opened** (`opened_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Retail Report Generator record 1 · Amina Ali · Yarrowlane · 990.00
- Retail Report Generator record 2 · Yusuf Akter · Yarrowlane · 1014.00
- Retail Report Generator record 3 · Noor Ali · Yarrowlane · 1038.00
- Retail Report Generator record 4 · Farid Akter · Yarrowlane · 1062.00

### Accounts · Retail Report Generator

Table `b0050_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **Opted in** (`opted_in`, bool)
- **Phone** (`phone_no`, string)

Sample rows already loaded:

- Retail Report Generator party 1 · Hana Ali · Yarrowlane · 1001.00
- Retail Report Generator party 2 · Imran Akter · Yarrowlane · 1025.00
- Retail Report Generator party 3 · Sadia Ali · Yarrowlane · 1049.00
- Retail Report Generator party 4 · Rahim Akter · Yarrowlane · 1073.00

### Money · Yarrowlane

Table `b0050_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Retail Report Generator cash 1 · Lamia Ali · Yarrowlane · 1012.00
- Retail Report Generator cash 2 · Kabir Akter · Yarrowlane · 1036.00
- Retail Report Generator cash 3 · Nusrat Ali · Yarrowlane · 1060.00
- Retail Report Generator cash 4 · Tariq Akter · Yarrowlane · 1084.00

### Crew · Kathmandu

Table `b0050_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Retail Report Generator crew 1 · Amina Ali Yarrowlane · Yarrowlane · 1023.00
- Retail Report Generator crew 2 · Yusuf Akter Yarrowlane · Yarrowlane · 1047.00
- Retail Report Generator crew 3 · Noor Ali Yarrowlane · Yarrowlane · 1071.00
- Retail Report Generator crew 4 · Farid Akter Yarrowlane · Yarrowlane · 1095.00

### Suppliers · Retail Report Generator

Table `b0050_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Retail Report Generator supply 1 · Hana Ali Yarrowlane · Yarrowlane · 1034.00
- Retail Report Generator supply 2 · Imran Akter Yarrowlane · Yarrowlane · 1058.00
- Retail Report Generator supply 3 · Sadia Ali Yarrowlane · Yarrowlane · 1082.00
- Retail Report Generator supply 4 · Rahim Akter Yarrowlane · Yarrowlane · 1106.00

### Diary · Yarrowlane

Table `b0050_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Retail Report Generator diary 1 · Lamia Ali Yarrowlane · Yarrowlane · 1045.00
- Retail Report Generator diary 2 · Kabir Akter Yarrowlane · Yarrowlane · 1069.00
- Retail Report Generator diary 3 · Nusrat Ali Yarrowlane · Yarrowlane · 1093.00
- Retail Report Generator diary 4 · Tariq Akter Yarrowlane · Yarrowlane · 1117.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Yarrowlane Owner | admin@example.com | password | Every book, settings, and users |
| Amina Ali Yarrowlane | manager@retail-report-generator.test | password | Money, crew, and suppliers |
| Yusuf Akter Yarrowlane | staff@retail-report-generator.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Report Generator**. The first sample already there is “Retail Report Generator record 1 · Amina Ali · Yarrowlane”.
3. The lead checks **Money · Yarrowlane** and marks what was paid.
4. Crew changes go on **Crew · Kathmandu**. Supplier changes go on **Suppliers · Retail Report Generator**.
5. The day closes with a line on **Diary · Yarrowlane**.
6. Settings is where the owner changes the logo, the Nepal tax, or the NPR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Yarrowlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Yarrowlane uses it for the desk assistant: draft a reply, summarize **Diary · Yarrowlane**, or turn a retail note into a customer message in the language of Nepal.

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

Yarrowlane uses it when a NPR document has to print in the script Kathmandu actually uses. An invoice prefix `YARR-0050`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Report Generator stay readable in the local script. A post, a knowledge article, or a record title from **Retail Report Generator** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Yarrowlane in Kathmandu
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in NPR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nepal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

