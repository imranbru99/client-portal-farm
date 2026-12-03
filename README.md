# Pioneerpost

For agriculture in Dublin, Pioneerpost uses Client Portal Farm instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Pioneerpost](docs/screenshots/dashboard.svg)

Client Portal Farm is the agriculture desk Pioneerpost runs in Dublin, Ireland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pioneerpost
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PION-0520`
- Three roles: owner, lead, and floor
- Sample rows that name Pioneerpost and are not the rows of another app
- Chat on the public site
- Ireland profile: EUR, VAT 23%, timezone Europe/Dublin, locale en_IE, address 620 Grafton Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pioneerpost uses Client Portal Farm to keep the day's work in Dublin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PION-0520`

This copy is seeded for Ireland (EUR, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pioneerpost only.

## Books

### Client Portal Farm

Table `b0520_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Irrigated** (`irrigated`, bool)
- **Handler** (`handler_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Client Portal Farm record 1 · Elena Horvat Pioneerpost · Pioneerpost · 320.00
- Client Portal Farm record 2 · Jonas Silva Pioneerpost · Pioneerpost · 344.00
- Client Portal Farm record 3 · Ines Horvat Pioneerpost · Pioneerpost · 368.00
- Client Portal Farm record 4 · Hugo Silva Pioneerpost · Pioneerpost · 392.00

### Accounts · Client Portal Farm

Table `b0520_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Approved** (`approved_flag`, bool)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Client Portal Farm party 1 · Greta Horvat Pioneerpost · Pioneerpost · 331.00
- Client Portal Farm party 2 · Luca Silva Pioneerpost · Pioneerpost · 355.00
- Client Portal Farm party 3 · Freya Horvat Pioneerpost · Pioneerpost · 379.00
- Client Portal Farm party 4 · Mateo Silva Pioneerpost · Pioneerpost · 403.00

### Money · Pioneerpost

Table `b0520_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Client Portal Farm cash 1 · Clara Horvat Pioneerpost · Pioneerpost · 342.00
- Client Portal Farm cash 2 · Soren Silva Pioneerpost · Pioneerpost · 366.00
- Client Portal Farm cash 3 · Petra Horvat Pioneerpost · Pioneerpost · 390.00
- Client Portal Farm cash 4 · Nolan Silva Pioneerpost · Pioneerpost · 414.00

### Crew · Dublin

Table `b0520_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Client Portal Farm crew 1 · Elena Horvat Pioneerpost · Pioneerpost · 353.00
- Client Portal Farm crew 2 · Jonas Silva Pioneerpost · Pioneerpost · 377.00
- Client Portal Farm crew 3 · Ines Horvat Pioneerpost · Pioneerpost · 401.00
- Client Portal Farm crew 4 · Hugo Silva Pioneerpost · Pioneerpost · 425.00

### Suppliers · Client Portal Farm

Table `b0520_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Client Portal Farm supply 1 · Greta Horvat Pioneerpost · Pioneerpost · 364.00
- Client Portal Farm supply 2 · Luca Silva Pioneerpost · Pioneerpost · 388.00
- Client Portal Farm supply 3 · Freya Horvat Pioneerpost · Pioneerpost · 412.00
- Client Portal Farm supply 4 · Mateo Silva Pioneerpost · Pioneerpost · 436.00

### Diary · Pioneerpost

Table `b0520_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Client Portal Farm diary 1 · Clara Horvat Pioneerpost · Pioneerpost · 375.00
- Client Portal Farm diary 2 · Soren Silva Pioneerpost · Pioneerpost · 399.00
- Client Portal Farm diary 3 · Petra Horvat Pioneerpost · Pioneerpost · 423.00
- Client Portal Farm diary 4 · Nolan Silva Pioneerpost · Pioneerpost · 447.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pioneerpost Owner | admin@example.com | password | Every book, settings, and users |
| Elena Horvat Pioneerpost | manager@client-portal-farm.test | password | Money, crew, and suppliers |
| Jonas Silva Pioneerpost | staff@client-portal-farm.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Client Portal Farm**. The first sample already there is “Client Portal Farm record 1 · Elena Horvat Pioneerpost · Pioneerpost”.
3. The lead checks **Money · Pioneerpost** and marks what was paid.
4. Crew changes go on **Crew · Dublin**. Supplier changes go on **Suppliers · Client Portal Farm**.
5. The day closes with a line on **Diary · Pioneerpost**.
6. Settings is where the owner changes the logo, the Ireland tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pioneerpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pioneerpost uses it for the desk assistant: draft a reply, summarize **Diary · Pioneerpost**, or turn a agriculture note into a customer message in the language of Ireland.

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

Pioneerpost uses it when a EUR document has to print in the script Dublin actually uses. An invoice prefix `PION-0520`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Client Portal Farm stay readable in the local script. A post, a knowledge article, or a record title from **Client Portal Farm** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pioneerpost in Dublin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ireland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

