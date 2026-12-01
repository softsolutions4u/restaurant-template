# Restaurant Template
One-page responsive TYPO3 template for restaurants, bakeries, cafés, small businesses and startups.


# Installation Guide (Composer mode)

> ## ⚠️ Fresh installations only
>
> When the extension is set up, TYPO3 imports the demo data from `ext_tables_static+adt.sql`
> and **empties these tables first**:
> `pages`, `tt_content`, `sys_file`, `sys_file_metadata`, `sys_file_reference`, `sys_template`
> and all `tx_restauranttemplate_*` tables.
>
> - **Never install this extension into a site that already has content.**
> - This happens every time `vendor/bin/typo3 extension:setup` runs. Many deployment
>   scripts run it automatically after `composer install`.
> - TYPO3 re-imports the file whenever its content changes. Do not edit or delete
>   `ext_tables_static+adt.sql` after you start working on the site.
> - Do not install Restaurant Template into the same database as Corporate Template.
>   Both add many columns to `tt_content`, and the setup fails with "Row size too large".
>   Use a separate installation and database.

## 1. Overview

Restaurant Template is a custom TYPO3 frontend template extension with a built-in table
booking form based on the TYPO3 core form framework (EXT:form).

**Extension details**

| Property | Value |
|---|---|
| Extension Name | Restaurant Template |
| Extension Key | `restaurant_template` |
| Composer Package | `restaurant_template/restaurant_template` |
| Extension Version | 2.1.0 |
| TYPO3 Compatibility | TYPO3 13.4 LTS and 14.3 LTS (all patch releases) |
| PHP | 8.2 – 8.5 |
| Installation Method | Composer (this guide) |

## 2. Prerequisites

Before installing the extension, ensure that you have:

- A **fresh** TYPO3 13.4 LTS or 14.3 LTS Composer-based installation (no existing content).
- PHP 8.2 – 8.5.
- Composer installed.
- Shell access to the project (for `vendor/bin/typo3`).
- Access to the Restaurant Template 2.1.0 ZIP package.
- A working mail configuration if the booking form should send e-mails
  (**Admin Tools → Settings → Configure mail**).

The extension declares these mandatory TYPO3 dependencies:

- TYPO3 CMS Core
- TYPO3 CMS Backend
- TYPO3 CMS Frontend
- TYPO3 CMS Fluid
- TYPO3 CMS Fluid Styled Content
- TYPO3 CMS RTE CKEditor
- TYPO3 CMS Form

## 3. Download Restaurant Template

1. Obtain the Restaurant Template 2.1.0 ZIP package from your extension provider.
2. Download the ZIP file to your local computer.
3. Extract the package.
4. Verify that the extracted folder contains:

```text
restaurant_template/
├── Classes/
├── Configuration/
├── Initialisation/
├── Resources/
├── composer.json
├── ext_emconf.php
├── ext_localconf.php
├── ext_tables_static+adt.sql
└── ext_tables.sql
```

## 4. Install Restaurant Template

### Step 1: Navigate to your TYPO3 project

Open your terminal and navigate to the TYPO3 project root:

```bash
cd /path/to/your/typo3-project
```

### Step 2: Create the packages directory

If it does not already exist:

```bash
mkdir -p packages
```

### Step 3: Copy the extension

Copy the extracted `restaurant_template` folder into:

```text
packages/restaurant_template/
```

The resulting structure should be:

```text
typo3-project/
├── config/
├── packages/
│   └── restaurant_template/
│       ├── Classes/
│       ├── Configuration/
│       ├── Initialisation/
│       ├── Resources/
│       └── composer.json
├── public/
├── vendor/
├── composer.json
└── composer.lock
```

### Step 4: Configure the Composer path repository

Run:

```bash
composer config repositories.local path 'packages/*'
```

Or open the main project `composer.json` and add the following entry under `repositories`:

```json
{
    "type": "path",
    "url": "./packages/*"
}
```

Keep any existing Composer repositories.

### Step 5: Require the extension

Execute:

```bash
composer require restaurant_template/restaurant_template:@dev
```

Composer will register the local extension and resolve its mandatory dependencies.

## 5. Optional Extensions

The Restaurant Template supports additional integrations.

| Extension | Composer Package | TYPO3 13.4 | TYPO3 14.3 |
|---|---|---|---|
| Go Maps (map) | `clickstorm/go-maps-ext` | ^8.1 | ^8.1 |
| CS SEO (SEO fields) | `clickstorm/cs-seo` | ^9 | ^10 |

These integrations are optional. Without them, the template still works, and their content
elements simply render nothing.

> Powermail is **not** needed. Since version 2.1.0 the booking form uses the TYPO3 core
> form framework (EXT:form), which works on TYPO3 13.4 and 14.3 without extra extensions.

**Install them before running the setup in section 7.** Then the demo map record is
imported and its site set is added automatically. (If you install Go Maps later, run
`extension:setup` again to import the map record.)

To install Go Maps:

```bash
composer require clickstorm/go-maps-ext:^8.1
```

To install CS SEO:

```bash
# TYPO3 13.4
composer require clickstorm/cs-seo:^9

# TYPO3 14.3
composer require clickstorm/cs-seo:^10
```

Check package compatibility before installing optional extensions.

## 6. Verify Extension Installation

Run:

```bash
vendor/bin/typo3 extension:list
```

Confirm that `restaurant_template` appears as an active extension.

You can also check:

```bash
composer show restaurant_template/restaurant_template
```

For a local path repository, Composer may display `dev-main` as the package version. The extension's own version is defined in `ext_emconf.php`.

## 7. Set Up Database and Demo Content

Before applying database changes, create a database backup.

Example:

```bash
mariadb-dump -u USERNAME -p DATABASE_NAME > database_backup.sql
```

Then run the setup and flush the caches:

```bash
vendor/bin/typo3 extension:setup
vendor/bin/typo3 cache:flush
```

The setup:

- creates the database tables and fields of the extension,
- imports the demo pages and content,
- copies the demo images to `fileadmin/restaurant_template/`,
- writes the site configuration to `config/sites/restaurant-template/config.yaml`
  and adds the site set `restaurant-template/site`. If the TYPO3 installer already created
  a site for root page 1, that site is replaced. Its `base` (your domain) is kept, and
  its placeholder `setup.typoscript` is renamed to `setup.typoscript.bak`,
- if Go Maps is installed: imports the demo map record and adds its site set
  `clickstorm/go-maps-ext`.

**Optional check in the backend:** open **Admin Tools → Maintenance → Analyze Database
Structure** and confirm that no changes are left.
<img width="1920" height="869" alt="image" src="https://github.com/user-attachments/assets/538bc087-aef9-413e-b1a0-e75a63b11e8e" />


> **Note:** *Analyze Database Structure* only creates tables and fields. It does **not**
> import the demo content or write the site configuration. Use `extension:setup` for that.

## 8. Configure Restaurant Template TypoScript

### Recommended: site set (already done by the setup)

1. Open **Site Management → Sites**.
2. Edit the site of the root page.
   <img width="1920" height="869" alt="image" src="https://github.com/user-attachments/assets/4e7cc629-21af-4063-8fb8-cff8ad73807f" />

4. Check that **Sets** includes `Restaurant Template`.
   <img width="1920" height="869" alt="image" src="https://github.com/user-attachments/assets/e6cfcffe-8992-4f7c-9483-b14ec9a22b52" />


The site set provides TypoScript and page TSconfig (backend layouts, CKEditor preset).
It depends on `typo3/fluid-styled-content` and `typo3/form`, which are loaded automatically.

### Alternative: `sys_template` based sites

Use this only if your site does **not** use the site set.

1. Open **Site Management → TypoScript**.
2. Select the website's root page.
3. Edit the TypoScript template record.
4. On the **Advanced Options** tab, find **Include TypoScript sets** (static templates).
5. Add **Restaurant Template (restaurant_template)**. It already includes Fluid Styled
   Content and Form.
6. Save the template record.
7. Open the root page properties → **Resources** tab → **Page TSconfig** and include
   **Restaurant Template** (backend layouts and CKEditor preset).
8. Clear TYPO3 caches.

> **Do not combine both.** If the site set `restaurant-template/site` is active, do not also
> include the static TypoScript. Otherwise the TypoScript is loaded twice.

### Constants

| Constant | Default | Meaning |
|---|---|---|
| `plugin.tx_restauranttemplate.settings.homePageUid` | `2` | Page that holds the logo (also used on the 404 page) |

Change it if your home page is not page `2`. Constants are defined in
`Configuration/TypoScript/Main/constants.typoscript`, together with the template path
overrides and meta tags.

### Backend layouts

| Backend layout | Used for |
|---|---|
| `restaurant_template_default` | Home page |
| `restaurant_template_Error` | 404 page |

### Google Maps API key

If Go Maps is installed, set your own API key in **Site Management → Settings** or with the
constant `plugin.tx_gomapsext.settings.apiKey`. The demo data contains no API key.

## 9. Configure the Booking Form

The table booking form is a TYPO3 core form (EXT:form).

- **Form definition:** `Resources/Private/Forms/Booking.form.yaml`
  (fields: first name, last name, e-mail, phone, date, time, persons).
- **Content element:** "Form" on the home page.
- **Change the receiver address** (default `restaurant@test.com`) in one of two places:
  - in the form definition (finisher `EmailToReceiver`), or
  - in the content element: tab **Plugin** → **Override finisher settings**.
- The Reply-To address of the booking e-mail is the guest's address.
- TYPO3 must be able to send mails: **Admin Tools → Settings → Configure mail**.

**Editing the form in the Forms module:** forms stored in an extension folder are read-only
there. Duplicate the form in the **Forms** module and select the copy in the content element.

**Styling:** `Resources/Public/Css/form.css`. Field widths are set with the classes
`rt-field-half`, `rt-field-third` and `rt-clear` in the form definition.

**Form registration:** the form set `Configuration/Form/RestaurantTemplate/config.yaml`
allows forms from `EXT:restaurant_template/Resources/Private/Forms/`. TYPO3 14 discovers it
automatically. On TYPO3 13.4 it is registered via TypoScript (`Form.typoscript`,
`ext_localconf.php`).

## 10. Configure the Website

Open **Site Management → Sites** and verify that the site configuration written by the setup is correct.

Check:

- Site identifier (`restaurant-template`).
- Base URL (your domain).
- Root page ID.
- Language configuration.
- Error handling: the site configuration (`errorHandling`) shows page 8 for 404 errors.

### Adding a language

Languages are configured in the site configuration only. No TypoScript changes are needed.

1. **Site Management → Sites → Edit → Languages** → add the language
   (e.g. German, base `/de/`, navigation title `DE`).
2. Translate the pages and content in the **Page** module.

The language menu shows every language that is available for the current page.

## 11. Frontend Verification

Open your website in a browser.

Verify the following (these sections come from the demo content):

- Restaurant Template frontend design loads.
- Header and navigation display correctly.
- The demo sections of the one-page layout display.
- Booking form works: validation, confirmation message and e-mail to the receiver.
- Map works when Go Maps is installed (API key required).
- A non-existing URL shows the 404 page.

If the frontend displays an error, inspect the TYPO3 logs (`var/log/`) and verify the
site set or TypoScript configuration.

## 12. Troubleshooting

### Extension not appearing

Run:

```bash
composer show restaurant_template/restaurant_template
```

Check the Composer path repository and extension folder.

### `Table '...tx_restauranttemplate_...' doesn't exist`

The tables were not created yet. Run:

```bash
vendor/bin/typo3 extension:setup
vendor/bin/typo3 cache:flush
```

Or open **Admin Tools → Maintenance → Analyze Database Structure** and apply all suggestions.

### Only the menu is shown (MariaDB / MySQL 8)

After `extension:setup` the frontend shows only the menu. `pages`, `sys_file*` and
`tx_restauranttemplate_*` are filled, but `tt_content` is empty. `extension:setup` still
reports success, because TYPO3 skips failing static-data statements silently.

**Cause:** the `INSERT INTO tt_content` column list in `ext_tables_static+adt.sql` uses the
column `recursive` without quotes. `RECURSIVE` is a reserved word in MariaDB 10.2+ and MySQL 8.

**Workaround (fresh site only):**

```bash
F=packages/restaurant_template/ext_tables_static+adt.sql
sed -i '24s/, recursive,/, `recursive`,/' "$F"
mysql --force -u USER -p DBNAME < "$F" 2>&1 | grep "^ERROR" | grep -v "Duplicate entry"
vendor/bin/typo3 cache:flush
```

### "Row size too large" on `tt_content`

Restaurant Template was installed into the same database as Corporate Template. Both add many
`varchar(255)` columns to `tt_content`. Use a separate installation and database.

### Booking e-mails are not sent

- Check **Admin Tools → Settings → Configure mail** and send a test mail.
- Check the receiver address in the form definition or in the content element
  (**Plugin** → **Override finisher settings**).

### Frontend is blank or unstyled

Check:

- Go to **Admin Tools → Maintenance → Analyze Database Structure**, select the Restaurant
  Template tables it lists, and click **Apply selected changes**.
- The site configuration points to the correct root page and base URL.
- Page layout (backend layout `restaurant_template_default` on the home page).
- TYPO3 error logs.

### Demo sections are missing

The sections of the one-page layout are demo records. They are only present if
`vendor/bin/typo3 extension:setup` has run (section 7). On MariaDB / MySQL 8 see
[Only the menu is shown](#only-the-menu-is-shown-mariadb--mysql-8).

### "Contact info" and "Opening hours" are listed as unused

These content elements exist in the demo data but are not part of the backend layout and
are not rendered. The Page module lists them as "unused". This is expected.

### Clear cache

```bash
vendor/bin/typo3 cache:flush
```

## 13. Updating from 2.0.0

The demo data (`ext_tables_static+adt.sql`) changed in 2.1.0. On the next `extension:setup`
TYPO3 imports it again and **replaces pages and content**.

- Only update test or demo installations this way.
- For a site with real content, back up the database first, or copy only the changed files
  (form definition, `form.css`, TypoScript, TSconfig) and create the form content element yourself.

## 14. Installation Complete

Restaurant Template installation is complete when:

- The extension is active.
- `extension:setup` has run (database schema and demo content are available).
- The site set `restaurant-template/site` is active (or the static TypoScript is included, not both).
- Site configuration is correct.
- The booking form sends e-mails to the right receiver.
- Frontend pages render successfully.

---

## Authors
Developed and maintained by **[SoftSolutions4U](https://www.softsolutions4u.com/)**:

- Logesh (Developer)
- Manimaran (QA)

---

## Support

* Bug reports and feature requests: [Open an issue on GitHub](https://github.com/softsolutions4u/restaurant-template/issues) to report bugs, suggest improvements, or request features.
* Commercial support and custom TYPO3 development: [SoftSolutions4U](https://www.softsolutions4u.com/) provides professional assistance for businesses using TYPO3, including installation and configuration of the Restaurant Template, theme and layout customization, TYPO3 version upgrades, custom extension development, and third-party integrations.
- Contact us: <typo3support@softsolutions4u.com>

The extension is available free of charge under the license specified in
this repository. Commercial support and custom development services are
available separately.
