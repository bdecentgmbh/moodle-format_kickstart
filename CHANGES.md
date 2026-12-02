# Changes

## 1.6 (2026110205)

- The "Kickstart Pro is outdated" notice is no longer hidden behind the navigation bar, and only shows on site
  administration pages and in Kickstart courses. Site admins with an outdated Kickstart Pro are no longer asked to
  buy Kickstart Pro. (R3)
- Importing a template that replaces the course content no longer deletes the course's tags. (R3)
- Managers who may manage templates find *Course templates* in Site administration when Kickstart Pro is
  installed, and site admins no longer see it twice. Without Pro, only site admins see it there. (R3)
- Deleting a template also deletes the files of its description; the upgrade deletes files that deleted
  templates left behind. (R3)
- Moodle 5.3: the course library and template list work in the dark colour mode (experimental in 5.3) and with
  the new block drawer, and there are no more deprecation notices on Moodle 5.1 to 5.3. (R3)
- On Moodle 5.3, importing a template with the "merge" target also hides or restricts the existing sections it
  merges into when the template's sections are hidden or restricted. This comes from Moodle's restore, not from
  Kickstart. (R3)
- Updating only the format no longer breaks Site administration and Kickstart courses when Kickstart Pro
  is older than 1.6. The format ignores an outdated Pro until it is updated and shows site admins a notice. (R2)
- Moodle 5.0 to 5.3 (5.3 since R3); sites on 4.5 stay on 1.5.
- New Pro setting *Apply template access restrictions to managers*, plus a *Restricted* badge.
- Failed imports now show the reason.
- Bootstrap 5 throughout; JavaScript no longer uses jQuery.

## 1.5 (2026110200)

- Moodle 4.5 to 5.2.
- Security: template access is also checked on import, not only in the list.
- Importing a template no longer fails when the site's restore defaults are locked.
- "Merge Kickstart templates into courses" no longer fails on settings that only apply when
  replacing.
- The settings for keeping current roles, enrolments and groups now work as described.
- The course library uses Moodle's full capability check and shows at least 10 courses per page.
- Section summaries are trimmed by a correct word count.
- Improved list and grid sizing; template pictures are no longer cropped.
- Accessibility: labelled view and slide buttons, headings for screen readers.
- Student and teacher instructions work with web services; the upgrade converts existing ones.
- Uninstalling removes only the course format options Kickstart created.
- Documentation for the Documentation Center and a new README.
