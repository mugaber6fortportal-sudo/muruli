# Muruli Enterprises PHP

An original, modular PHP/MySQL application for Muruli Enterprises Limited. The existing WordPress project at `C:\wamp64\www\muruli` remains an untouched business-content reference; this project does not copy WordPress code.

## Technology and runtime

- PHP 8 with PDO and MySQL prepared statements
- MySQL 8 and Apache under WAMP
- Local validation runtime: PHP 8.0.26 (not recommended for production)
- Intended production target: a current patched PHP 8.5 release after hosting compatibility checks
- Git for Windows

No WAMP-wide PHP upgrade was performed for this project. Configure hosting secrets through environment variables; do not commit production credentials.

## Project structure

```text
muruli-php/
├── config/                 # Application, database, security and role configuration
├── database/
│   ├── schema.sql          # Non-destructive fresh-install schema
│   └── migrations/         # Existing database migrations
├── includes/               # Bootstrap, PDO, security and shared admin helpers
├── modules/                # Reserved for later business modules
├── public/
│   ├── admin/              # Admin login, dashboard, products and brands
│   ├── assets/             # Admin/public CSS and JavaScript, bundled slide images
│   ├── products/           # Public catalogue and product details
│   └── uploads/            # Validated product, brand, slide and page-content images
├── uploads/                # Private uploads area; not used for public product images
├── scripts/                # Protected, CLI-only first administrator setup
├── EXAM_EVIDENCE/
│   ├── checklist.md
│   ├── phase-3-report.md
│   ├── phase-4a-report.md
│   ├── phase-4b-report.md
│   ├── phase-4c-report.md
│   ├── phase-4d-report.md
│   ├── phase-4-site-audit.md
│   ├── deployment/
│   ├── git/
│   ├── screenshots/
│   └── viva/
├── .htaccess
├── .gitignore
└── README.md
```

## Database setup

For a fresh installation, create `muruli_php` and import `database/schema.sql`. The schema creates the application tables and seeds the approved roles, settings, and listed brands. It contains no `DROP TABLE` statements.

The existing Phase 1 database was updated without deletion or recreation. The Phase 3 migration adds product model/specification fields and allows a nullable category until category management is implemented. **Do not rerun `database/migrations/phase3_product_management.sql` on an already migrated database** because its `ALTER TABLE` statements are one-time changes.

The Phase 4A migration, `database/migrations/phase4a_homepage.sql`, was applied once to the existing database. It adds slide button-label and image-alt columns, seeds five initial slides, and adds missing public phone/WhatsApp settings and Fort Portal/Kyenjojo branch entries without deleting existing rows. **Do not rerun this migration** because its `ALTER TABLE` is a one-time change. The migration expects the bundled assets in `public/assets/slides/`.

The Phase 4B migration, `database/migrations/phase4b_business_pages.sql`, was applied once to the existing database. It adds enquiry type/product-request/internal-note fields and repair requester/internal-note fields, then seeds the eight approved service pages only when their slugs are absent. It does not create products or categories, and does not delete or reset existing records. **Do not rerun this migration** because its `ALTER TABLE` statements are one-time changes.

The Phase 4C migration, `database/migrations/phase4c_catalogue_inventory.sql`, was applied once after verifying the existing schema and foreign keys. It adds product key features and a nullable stock quantity, supports an explicit unconfirmed stock state, adds a nullable unique SKU, and links product enquiries to products with `ON DELETE SET NULL`. It is additive and does not create product/category records or remove existing records. **Do not rerun this migration** on the migrated database.

The Phase 4D migration, `database/migrations/phase4d_site_content.sql`, seeds the existing `website_sections` table with 14 homepage and About Us sections. It does not alter the schema or overwrite content already entered for those keys, except for an exact-match correction of the original seed text that removed an unverified ID requirement. Mission and vision content remain blank until approved wording is supplied.

The Phase 4F migration, `database/migrations/phase4f_website_cms.sql`, adds editable eyebrow labels, button labels/destinations, and appearance settings; seeds content sections for existing public pages; and preserves any existing page copy, uploaded images, and saved theme choices. It was applied to the configured local database after creating a private pre-migration backup. **Back up each hosted database and apply this migration once before deploying the updated PHP files.** It contains a one-time `ALTER TABLE` and must not be rerun. Fresh installations receive the same fields, page sections, and default appearance choices from `database/schema.sql`.

Local WAMP uses its configured environment/default values. On cPanel or other hosting, set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` in the host environment; keep credentials out of Git.

## Phase status

- Phase 1: project, database and security foundation completed
- Phase 2: admin authentication and dashboard foundation completed
- Phase 3: product/brand administration and public product catalogue completed
- Phase 4A: shared public header/footer and homepage implemented; public checks and authenticated Super Admin slider-management tests passed. Desktop and mobile screenshots are saved in the examination evidence folder. See [the Phase 4A report](./EXAM_EVIDENCE/phase-4a-report.md)
- Phase 4B: public business pages, enquiries/repair requests, and branch/service/category administration implemented and tested. See [the Phase 4B report](./EXAM_EVIDENCE/phase-4b-report.md)
- Phase 4C: product catalogue, confirmed-price and stock states, categories/subcategories, multi-image galleries, and product-linked enquiries implemented and tested. No products or categories are populated with invented business data. See [the Phase 4C report](./EXAM_EVIDENCE/phase-4c-report.md)
- Phase 4D: homepage and About Us narrative content can be managed through the protected Website Content area. See [the Phase 4D report](./EXAM_EVIDENCE/phase-4d-report.md)
- Phase 4E: security and reliability hardening implemented and tested on the available PHP 8.0.26 and 8.2.0 runtimes. PHP 8.4/8.5 production compatibility remains unverified; see [the Phase 4E security and reliability report](./EXAM_EVIDENCE/phase-4e-security-reliability-report.md)
- Phase 4F: expanded hosted website content and safe appearance controls are implemented; the configured local database is migrated. Apply the one-time migration above to each hosted database before deploying the updated site.

The public catalogue is read-only. It does not implement a cart, checkout, or payment processing. It displays “Price on Request” unless a positive confirmed price is saved, and distinguishes Stock Not Confirmed, In Stock, Low Stock (1–5 units), and Out of Stock. The active database currently has no products or categories pending verified catalogue information.

No default administrator account is seeded. A Super Admin has since been provisioned locally; credentials are intentionally not documented. The first-admin setup procedure refuses to run once any administrator account exists.

### First Super Admin setup

Run this in a local PowerShell window; it prompts for first name, last name, username, email, and a password entered without echo. Use at least 12 characters and at most 72 UTF-8 bytes. The password confirmation and password are sent to the PHP CLI through standard input, hashed with `password_hash()`, and never put in command arguments or saved to a file.

```powershell
powershell.exe -NoProfile -ExecutionPolicy Bypass -File "C:\wamp64\www\muruli-php\scripts\create_first_super_admin.ps1"
```

The script refuses to continue if any administrator already exists. The PHP helper is outside `public/`, Apache denies access to `scripts/`, and the helper accepts account creation only from the protected CLI wrapper. It rechecks the empty account table inside a transaction before inserting and writing an activity record. After successful setup, every rerun is refused. Do not paste the password into chat or put it in a command, file, transcript, or Git.

## Phase 3 administration permissions

| Role | Product access | Brand access |
|---|---|---|
| Super Admin | View, create, edit, delete | View, create, edit, activate/deactivate |
| Manager | View, create, edit, delete | View, create, edit, activate/deactivate |
| Staff | View only | No access |
| Support | No access | No access |
| Editor | No access | No access |

These are enforced in the PHP route guards and action handlers, not just in navigation. Phase 4B adds category, branch, service, enquiry, and repair permissions; customer/order administration and other unimplemented modules remain marked “Coming Soon”. Product category assignment remains optional while the category table is empty; no category names or products were invented.

## Image uploads

Product images and brand logos are saved under `public/uploads/`. The upload helper verifies extension, MIME type, and image content, enforces a 5 MB limit, and stores random filenames. The uploads `.htaccess` disables directory listings/CGI and denies script extensions. Public uploads are excluded from Git.

### Phase 4A homepage and slider

The public homepage uses Muruli-themed bundled images plus a Muruli shop photograph and a phone photograph. Five active slide records are read from `homepage_slides`; slides support editable headings, descriptions, alternative text, button labels/destinations, ordering, and active state. The carousel includes timed rotation, arrows, indicators, pause-on-hover/focus, keyboard controls, reduced-motion handling, and fallback content.

The homepage also supports optional file-based fallback replacements in `public/assets/slides/` using these exact names:

- `homepage-phones.jpg`
- `homepage-repairs.jpg`
- `homepage-digital-services.jpg`
- `homepage-accessories.jpg`
- `homepage-tecno-phone.jpg`

These are only fallbacks; editing the matching image from its admin page takes priority. If neither an admin upload nor a replacement file is present, the bundled image is used when available.

### Public image editing

All visible public images can be replaced from their owning admin editor:

- Product photos: Products → Photos
- Brand logos: Brands → Edit
- Service photos: Services → Edit
- Carousel images: Homepage slider → Edit
- Homepage, About, Accessories, and other page images: Website Content → edit the corresponding section

The shared upload flow accepts JPG, PNG, and WebP files up to 5 MB. Admin-uploaded record images take priority over optional filename-based JPG fallbacks in `public/assets/images/`, so a later admin upload always appears on the public site. The fallback filenames are still shown in the corresponding admin lists for deployments that need them.

Super Admin and Editor are granted the existing `website_content_manage` permission for `/public/admin/slides/`. The editor validates JPG/JPEG/PNG/WebP uploads (maximum 5 MB) through the shared upload helper and stores them under `public/uploads/slides/`. The authenticated Super Admin workflow was tested for creation, editing, upload/replacement, ordering, activation, CSRF rejection, and invalid-image rejection; the temporary slide and files were removed. Phone/WhatsApp settings and branch details continue to come from their existing database records.

### Phase 4B business pages and operations

The public site now has reusable page components and pages for About, Services and its eight service details, Accessories, Brands, Categories, Branches, Contact, Product Requests, and Repairs. Enquiry and repair submissions use server-side validation, CSRF tokens, a honeypot, session rate limits, prepared inserts, and private admin views. Active database services feed the shared navigation and footer so deactivated services are not left as dead links.

Super Admin and the existing authorized roles can manage branch records and service/category content; branch deletion is blocked when orders or repairs reference it. Authorized staff can view enquiries and repair requests and update their status and internal notes. Service/category content is deactivated rather than hard-deleted to preserve stable routes and references.

### Phase 4C product catalogue and inventory

The live database currently has 10 brands and 8 services, but no products or categories. Public catalogue and category pages therefore show explicit empty states until real business content is entered. No WordPress products were imported. See the [Phase 4B report](./EXAM_EVIDENCE/phase-4b-report.md) for the migration, verification matrix, screenshots, and remaining limitations.

Product administration supports multiple validated photographs per product, alternative text, primary-image selection, ordering, and individual removal. Image files are deleted only after checking that no supported record still references them.

### Phase 4D homepage and About Us content

The Website Content area manages approved homepage introduction, contact promotion, service-highlight introduction, and reasons-to-choose sections, plus About Us overview/history. Mission and vision sections are optional and remain blank until approved copy is provided. Service cards remain managed through Services; contact details and locations continue to use existing settings and branch records.

Only Super Admin, Manager, and Editor roles have `content_manage`. Staff and Support cannot edit these sections. Updates use POST, CSRF verification, prepared statements, plain-text validation/escaping, and activity logging. See the [Phase 4D report](./EXAM_EVIDENCE/phase-4d-report.md) for the public/admin browser checks and screenshots.

### Phase 4F existing-page content and appearance

After applying `phase4f_website_cms.sql`, authorized Super Admin, Manager, and Editor users can use Admin → Website Content to edit headings, short labels, plain-text copy, supported buttons, and selected page images across the existing public pages. Admin → Site Appearance offers allowlisted colour palettes, fonts, button shapes, and spacing. Custom CSS and HTML are not accepted. The catalogue, services, branches, and homepage slider keep their existing dedicated managers; form fields and system messages are intentionally not editable.

Page images are validated uploads stored under `public/uploads/content/` with generated filenames; upload a replacement or remove the current image from that page's content editor. The existing protected uploads rules continue to block executable files. Theme values are restricted server-side to the available choices.

## Validation status

Phase 3, Phase 4C, and Phase 4D were exercised using temporary test records, which were removed after testing. Phase 4C verified product create/edit/delete, SKU and category assignment, price/stock presentation, gallery operations, product-linked enquiries, role guards, CSRF rejection, invalid upload rejection, output escaping, and responsive catalogue pages. Phase 4D verified CMS create/edit and public display, server validation, CSRF rejection, role guards, XSS-safe rendering, and responsive layouts. See the [Phase 3 report](./EXAM_EVIDENCE/phase-3-report.md), [Phase 4C report](./EXAM_EVIDENCE/phase-4c-report.md), [Phase 4D report](./EXAM_EVIDENCE/phase-4d-report.md), and [exam checklist](./EXAM_EVIDENCE/checklist.md) for recorded evidence.

## Security and database recovery

- Set `APP_ENV=production` in production. Production database access requires explicit `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` values and rejects the MySQL `root` account.
- HTTPS requests and production sessions use Secure, HttpOnly, SameSite=Lax cookies. Set `MURULI_COOKIE_SECURE=true` when HTTPS terminates at a trusted proxy; do not rely on an untrusted forwarded-protocol header.
- The protected admin Backups page is Super Admin-only. Backups and temporary MySQL credential option files are stored outside the project/web document root. The local WAMP `.htaccess` maps localhost requests to the installed MySQL 8.0.31 clients; other hosts must set `MURULI_BACKUP_DIR` to an absolute, access-controlled directory outside the web root and configure `MURULI_MYSQLDUMP_PATH` and `MURULI_MYSQL_PATH` to matching client executables in the server environment.
- Backup restore requires a valid CSRF token, the current administrator password, and typing the configured database name. A safety backup is taken before restore. Restore can replace database tables and must be used only for a verified recovery.
- Restrict the backup directory with operating-system ACLs, retain a protected off-host copy, and perform periodic restore drills against a separate QA database. SQL backups are not encrypted by the application; protect their storage and transfer accordingly.
- Run the focused security checks with `C:\wamp64\bin\php\php8.0.26\php.exe scripts\phase4e_security_tests.php`. This helper is under the HTTP-denied `scripts\` directory and does not connect to or alter the database.

## Important safeguards

- Work only in this project; do not modify `C:\wamp64\www\muruli`.
- Do not drop/recreate the existing database to install an application update.
- Do not commit credentials, uploaded images, or private environment files.
- Do not commit database backups; store them outside the repository and web root.
- PHP 8.0.26 is only the verified local runtime; production requires the intended current patched PHP 8.5 target and HTTPS.
