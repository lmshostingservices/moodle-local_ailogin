# AI Login Designer Changelog

## 1.3.2 - 2026-12-09

- Privacy: the plugin now tells Moodle's privacy tools what it sends when an administrator presses Generate Design (site name, slogan, main colour and style). No information about users is sent and no personal data is stored.
- Clearer message when LMS Labs credentials are missing.
- Fix: the setup check on the admin page always said "Upgrade has not run", because it compared against an old version number. It now checks against the installed code, and shows the Moodle version correctly (for example 4.5).
- The design style list uses the plugin's own style names, and the Generate confirmation comes from the language file.
- Nothing to do after upgrading.

## 1.3.1 - 2026-12-07

- Code-quality release: passes Moodle's plugin checks (coding style, documentation comments, stylesheet). No changes to features or settings.
- The admin page is now drawn from a Moodle template (templates/admin.mustache); it looks and works exactly as before.

## 1.3.0 (2026-11-26)

- Bring your own AI: when AI Grader Central Config 1.1.0 or later has a Bring your own AI licence and text uses the site's own key or the Moodle AI subsystem, Generate Design runs on that AI with the same briefs and prompts as the LMS Labs service. No Site ID or API key is needed and no credits are used.

## 1.2.2 (2026-08-13)

- Earlier releases. See the release notes in version.php history.
