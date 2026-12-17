# Mocco

## Website suspension

The site suspension gate is controlled by `$siteSuspended` in
[`includes/suspension_gate.php`](includes/suspension_gate.php).

- Set it to `true` to show the suspension screen and block the homepage and the
  admin, student, and teacher index and login routes.
- Set it to `false` to restore access to those pages.

The change takes effect on the next request; no database update is required.
