# AI Login Designer Changelog

## 1.4.0 - 2026-12-09

A full redesign of the login page and the designer.

- Fix: Generate Design always failed because it called aigrader.com.au, which no longer answers. It now uses the LMS Labs service at lms-labs.com, and gives clear messages for missing credentials, wrong keys, no credits and network problems.
- Fix: on Moodle 5.2 and 5.3 the login page broke. Moodle's own "Welcome to Moodle" photo panel stayed on screen, the form became a card inside a card, the icons covered the start of "Enter your username", and the Bold style squeezed the form into a narrow column.
- Fix: the Elegant, Warm and Dark styles hid the logo, slogan and floating icon. Every layout now shows your brand.
- Five new layouts that work on Moodle 4.0 to 5.3: Elegant, Bold and Vibrant (brand panel beside the form) and Warm and Midnight (form card centred under your brand). All are responsive, respect reduced motion and give light brand colours dark button text.
- The brand panel is now drawn by the server from a template, so it appears with the page instead of popping in, and works without JavaScript.
- The designer page is rebuilt: pick a layout from visual cards, choose a colour with a colour picker, upload the logo and floating icon with Moodle's file manager, and see the real login page update live in a desktop or mobile preview before saving.
- The AI palette is now optional and can be removed again, and it uses the colour, layout and headline in the form.
- The plugin no longer writes into Site administration > Appearance > Additional HTML or clears every cache when you save. Upgrading removes the copies older versions left there, which were printed on every page of the site.
- Every word on the designer page now comes from the language file.
- Nothing to do after upgrading. Your colour, style, slogan, logo and icon are kept.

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
