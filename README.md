# Pioneerroom

In Mumbai, Pioneerroom runs Weekly School Review as the daily book of the campus, from the first quote to the paid invoice.

![Dashboard of Pioneerroom](docs/screenshots/dashboard.svg)

Weekly School Review is the education desk Pioneerroom runs in Mumbai, India. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in INR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pioneerroom
- Admin at `/admin` with a dashboard that counts every book in INR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PION-0370`
- Three roles: owner, lead, and floor
- Sample rows that name Pioneerroom and are not the rows of another app
- Chat on the public site
- India profile: INR, GST 18%, timezone Asia/Kolkata, locale en_IN, address 470 Linking Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pioneerroom uses Weekly School Review to keep the day's work in Mumbai: the main record, the people who pay, the money in INR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PION-0370`

This copy is seeded for India (INR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pioneerroom only.

## Books

### Weekly School Review

Table `b0370_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Session date** (`session_on`, date)
- **Present** (`present_flag`, bool)
- **Window end** (`window_end`, datetime)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Weekly School Review record 1 · Amina Ali Pioneerroom · Pioneerroom · 2270.00
- Weekly School Review record 2 · Yusuf Akter Pioneerroom · Pioneerroom · 2294.00
- Weekly School Review record 3 · Noor Ali Pioneerroom · Pioneerroom · 2318.00
- Weekly School Review record 4 · Farid Akter Pioneerroom · Pioneerroom · 2342.00

### Accounts · Weekly School Review

Table `b0370_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Active** (`active_student`, bool)
- **Account** (`account_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Weekly School Review party 1 · Hana Ali Pioneerroom · Pioneerroom · 2281.00
- Weekly School Review party 2 · Imran Akter Pioneerroom · Pioneerroom · 2305.00
- Weekly School Review party 3 · Sadia Ali Pioneerroom · Pioneerroom · 2329.00
- Weekly School Review party 4 · Rahim Akter Pioneerroom · Pioneerroom · 2353.00

### Money · Pioneerroom

Table `b0370_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Weekly School Review cash 1 · Lamia Ali Pioneerroom · Pioneerroom · 2292.00
- Weekly School Review cash 2 · Kabir Akter Pioneerroom · Pioneerroom · 2316.00
- Weekly School Review cash 3 · Nusrat Ali Pioneerroom · Pioneerroom · 2340.00
- Weekly School Review cash 4 · Tariq Akter Pioneerroom · Pioneerroom · 2364.00

### Crew · Mumbai

Table `b0370_crew`.

- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)

Sample rows already loaded:

- Weekly School Review crew 1 · Amina Ali Pioneerroom · Pioneerroom · 2303.00
- Weekly School Review crew 2 · Yusuf Akter Pioneerroom · Pioneerroom · 2327.00
- Weekly School Review crew 3 · Noor Ali Pioneerroom · Pioneerroom · 2351.00
- Weekly School Review crew 4 · Farid Akter Pioneerroom · Pioneerroom · 2375.00

### Suppliers · Weekly School Review

Table `b0370_supply`.

- **Ships from** (`warehouse_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Weekly School Review supply 1 · Hana Ali Pioneerroom · Pioneerroom · 2314.00
- Weekly School Review supply 2 · Imran Akter Pioneerroom · Pioneerroom · 2338.00
- Weekly School Review supply 3 · Sadia Ali Pioneerroom · Pioneerroom · 2362.00
- Weekly School Review supply 4 · Rahim Akter Pioneerroom · Pioneerroom · 2386.00

### Diary · Pioneerroom

Table `b0370_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Weekly School Review diary 1 · Lamia Ali Pioneerroom · Pioneerroom · 2325.00
- Weekly School Review diary 2 · Kabir Akter Pioneerroom · Pioneerroom · 2349.00
- Weekly School Review diary 3 · Nusrat Ali Pioneerroom · Pioneerroom · 2373.00
- Weekly School Review diary 4 · Tariq Akter Pioneerroom · Pioneerroom · 2397.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pioneerroom Owner | admin@example.com | password | Every book, settings, and users |
| Amina Ali Pioneerroom | manager@weekly-school-review.test | password | Money, crew, and suppliers |
| Yusuf Akter Pioneerroom | staff@weekly-school-review.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Weekly School Review**. The first sample already there is “Weekly School Review record 1 · Amina Ali Pioneerroom · Pioneerroom”.
3. The lead checks **Money · Pioneerroom** and marks what was paid.
4. Crew changes go on **Crew · Mumbai**. Supplier changes go on **Suppliers · Weekly School Review**.
5. The day closes with a line on **Diary · Pioneerroom**.
6. Settings is where the owner changes the logo, the India tax, or the INR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pioneerroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pioneerroom uses it for the desk assistant: draft a reply, summarize **Diary · Pioneerroom**, or turn a education note into a customer message in the language of India.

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

Pioneerroom uses it when a INR document has to print in the script Mumbai actually uses. An invoice prefix `PION-0370`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Weekly School Review stay readable in the local script. A post, a knowledge article, or a record title from **Weekly School Review** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pioneerroom in Mumbai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in INR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for India and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

