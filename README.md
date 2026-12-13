# User Subscription Manager

Version 1.0.0 — MikeFairbanks — 2026-12-02

An ACP extension for removing a selected user's topic subscriptions, forum subscriptions, or both. It displays current counts, requires confirmation, and records actual removals in the administrator log. It does not delete topics, forums, posts or user accounts.

## Requirements

- phpBB >= 3.3.19 and < 3.4.0
- PHP >= 8.1.0
- Tested: phpBB 3.3.19, PHP 8.5.13, MySQL 8.4.13, Ubuntu 24.04 LTS.

Other combinations within the declared requirements have not been tested. The extension is English-language and requires the ACP user-management permission. Founder and anonymous-account restrictions apply.

## Installation

1. Back up the board files and database.
2. Extract the archive into the board's `ext/` directory so that `ext/dcsol/usersubscriptions/composer.json` exists.
3. Ensure files and directories are readable by the web server (typically 644 and 755 respectively).
4. In ACP > Customise > Manage extensions, enable User Subscription Manager.

## Usage

In ACP > Users and Groups > Manage users, select a user and locate User subscriptions on the overview page. Choose topics, forums, or both, submit and confirm. Cancellation leaves subscriptions unchanged. Unavailable options are disabled; requests with nothing to remove are rejected. Removed subscriptions are not automatically recoverable; users may subscribe again.

## Migration from 0.4.2-dev

The legacy package uses `mikedavis/usersubscriptions`; this release uses `dcsol/usersubscriptions`. Back up the board and retain the original files outside the webroot. Disable the legacy extension, install and enable the new package as above, and verify operation and existing subscription counts. Then use Delete data for the disabled legacy extension and remove only `ext/mikedavis/usersubscriptions`. Do not enable both versions together. The migration and lifecycle were tested on the stated environment. The legacy release is retained separately for older installations; its intended ranges are phpBB 3.2.1–3.3.19 and PHP 5.6.0–8.5.13, not an exhaustive compatibility certification.

## Future updates and removal

For updates within the dcsol package, disable the extension, replace its files with the new version, and re-enable it. Do not select Delete data during a routine update. For removal, disable it, select Delete data, and remove `ext/dcsol/usersubscriptions`. Removing the extension does not restore previously removed subscriptions or remove existing subscriptions.

## License

GNU General Public License version 2 only; see license.txt.
