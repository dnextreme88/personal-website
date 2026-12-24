# Add spam protection to the contact form with spatie/laravel-honeypot, and install Resend

> **Executed 2026-12-24** on `feature/20261224-contact-form-honeypot`.
>
> - **Changed**: `composer.json`, `composer.lock`, `config/honeypot.php` (published, default values),
>   `app/Livewire/CreateContactMe.php`, `resources/views/livewire/create-contact-me.blade.php`, and
>   `tests/Feature/CreateContactMeTest.php` (new, 4 tests).
> - **Added after the original plan**: `resend/resend-laravel` 1.7, installed but not in use. See
>   [Resend](#resend-installed-not-in-use) below.
> - **Skipped**: honeypot on the Filament admin login, spam log, rate limit, CAPTCHA.
> - **Verification**: the 4 new tests pass. In the browser, two consecutive messages were sent and a filled honeypot
>   got a 403. The full suite passes on MySQL (128 tests), in a separate temporary database.
> - **Test fix**: 12 `ListSoldItemTest` tests failed on SQLite, because the sold items page uses the MySQL functions
>   `YEAR()` and `MONTH()`. The test file now defines them for SQLite. The page code did not change.

## Context

The contact page (`/contact`) is the only public form. It has no spam protection. Each submission writes a
`contact_me` row and sends an email, so a bot can fill the table and the inbox. `spatie/laravel-honeypot` adds two
hidden fields: a field that must stay empty, and an encrypted timestamp that rejects a submission sent in less than
1 second. The package is not installed. Version 4.7.3 supports PHP 8.3, Laravel 13, and Livewire 4.

## Order of work

### Phase 1: PR for the seeder branch, then stop

- The branch `chore/20261215-sold-items-seeders` is already on GitHub, with 4 commits that `master` does not have.
- Check `git status` again first. If uncommitted changes are present, stop and ask. Do not commit them.
- Create the PR to `master` with `gh pr create --assignee dnextreme88`. Contents: sold items in the seeder, one item
  type fix, and new Crossfire and Steam gift screenshots.
- **Stop.** Do no honeypot work. The user merges the PR and then tells Claude. Do not merge it.

### Phase 2: honeypot, only after the user says that the PR is merged

- Confirm the merge with `gh pr view`, then `git fetch origin`.
- Create a worktree in `.claude/worktrees/` (Git already ignores it) from the latest `origin/master`, on the new branch
  `feature/20261224-contact-form-honeypot`. Use the actual start date. The main checkout does not change.
- Prepare the worktree: copy `.env`, then run `composer install`, `npm ci`, and `npm run build`.
- Do all the changes below in the worktree. Do not commit without a request from the user.

## Changes (phase 2)

1. **Install**: `composer require spatie/laravel-honeypot`. Make sure that the lock diff has no unrelated upgrades.
   Then publish the config file, as the package docs show:
   `php artisan vendor:publish --provider="Spatie\Honeypot\HoneypotServiceProvider" --tag=honeypot-config`.
   This creates `config/honeypot.php`. Keep the default values. The repo already keeps published package config files
   (`config/livewire.php`, `config/toaster.php`).

2. **`app/Livewire/CreateContactMe.php`**
   - Add `use UsesSpamProtection;` and `public HoneypotData $extra_fields;` (snake case, as the other properties).
   - Add `mount()` with `$this->extra_fields = new HoneypotData();`.
   - Call `$this->protectAgainstSpam();` as the first line of `create_contact_me()`.
   - Replace `$this->reset();` with `$this->resetExcept('extra_fields');`. A full reset unsets the typed property,
     because it has no default value. The next message from the same page would then cause a server error. The package
     docs do not mention this.

3. **`resources/views/livewire/create-contact-me.blade.php`**
   - Add `<x-honeypot livewire-model="extra_fields" />` as the first child of the `<form>`.
   - The fields are always hidden (`display: none`), so there is no light mode or dark mode effect.

4. **`tests/Feature/CreateContactMeTest.php`** (new, Pest, `RefreshDatabase`, `Mail::fake()`)
   - The page renders the honeypot field.
   - A valid message, sent after `$this->travel(2)->seconds()`, creates one row and sends `SendEmailToMe`.
   - Two valid messages from the same component both succeed (covers the reset problem).
   - A filled honeypot field gives a 403, no row, and no email.
   - An immediate submission gives a 403, no row, and no email.

5. **Plan record**: copy this plan to `docs/plans/20261224-contact-form-honeypot.md` with an outcome banner. Add the
   entry to `docs/plans/README.md`.

## Resend (installed, not in use)

Resend will send the emails once the website is hosted live. There is no API key yet, so this step only prepares it.

- `composer require resend/resend-laravel`.
- `.env.example` has `RESEND_API_KEY=re_123456789`, the example value from the package docs.
- `CreateContactMe.php` has the example from the package docs, commented out with a TODO. The contact form still sends
  its email through `Mail::to()` and the mailer set in `MAIL_MAILER`.

To do before it goes live:

- Set a real `RESEND_API_KEY`, then either set `MAIL_MAILER=resend` or use the commented code. `config/mail.php` already
  has the `resend` mailer, so `MAIL_MAILER=resend` needs no code change.
- Resend sends only from a verified domain. `SendEmailToMe` uses the address of the visitor as the sender, so it must
  change to an address on that domain, with the visitor as the reply-to address.
- The package adds a public `POST /resend/webhook` route. Set `RESEND_WEBHOOK_SECRET` to verify its requests, or
  `RESEND_ROUTES=false` to remove it.

## Behavior to know

- Spam gets a 403, which is the package default for Livewire. Livewire shows it as an error overlay.
- `BlankPageResponder` and the `ProtectAgainstSpam` middleware do not apply to Livewire components.

## Not included

- No `HONEYPOT_*` variables in `.env` or `.env.example`, because the default values are correct.
- No honeypot on the Filament admin login, as the user decided. Filament already limits login attempts to 5 per minute
  for each IP address.
- No spam log, no rate limit, and no CAPTCHA.
- A honeypot stops simple bots only. A bot made for this site can pass it.

## Verification (phase 2)

1. **Tests**: `RefreshDatabase` empties the MySQL development database, because no `.env.testing` exists. Run the tests
   from Bash with an in-memory database:
   `DB_CONNECTION=sqlite DB_DATABASE=:memory: vendor/bin/pest tests/Feature/CreateContactMeTest.php`, then the full
   suite. First, make sure that no cached config exists (`bootstrap/cache/config.php`), because it would ignore these
   variables. If the migrations do not run on SQLite, stop and ask before a run against MySQL.
2. **Format**: run `vendor/bin/pint` on the two PHP files only.
3. **Browser**: start the app and open `/contact`. Before a submission, make sure that `MAIL_MAILER` is `log`, so that no
   real email goes out. If it is not, start the server with `MAIL_MAILER=log`.
   - Confirm that the honeypot is hidden and that the console has no errors.
   - Send two messages without a page reload. Both must show the success toast.
   - Fill the hidden field with a script and submit. The response must be a 403.
   - Delete only the test rows that this check created.
