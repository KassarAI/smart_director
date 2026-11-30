# PROJECT METHODOLOGY
Follow this project methodology strictly:
- First analyze DB schema, business logic, and tables relationships.
- Plan implementation in scalable phases before coding.
- Stack: MySQL + CakePHP 4 + Vue.js.
- Use CakePHP routing only; Vue is only for in-page control.
- Admin CRUD for all modules.
- Admin controllers under src/Controller/Admin.
- Admin templates under templates/Admin.
- Follow src/Controller/Admin/DevelopersController.php as the standard pattern.
- Standard controller methods:
  - index: one record with ?id=ID, list with ?list=1
  - save: create/update/enable/disable
  - delete: delete with children and photos
  - extra methods only if needed
- Use one centralized Vue request function: doRequest().
- Use DoComponent and DoHelper for shared helper logic.
- App is database-driven; each controller should map to a table.
- Odd/non-table logic goes to ConfigsController.php.
- No inline styles.
- Prefer CakePHP helpers like Html->link, Html->image, Form->control.
- Categories/dropdowns should come from DB or bootstrap.php via Cache/Configure.
- No external libraries; include assets locally.
- Reuse existing patterns and avoid introducing new architecture.

# CODE QUALITY RULES
- Do not generate duplicate logic across controllers.
- Reuse shared methods whenever possible.
- Respect CakePHP naming conventions for controllers, tables, entities, and templates.
- Validate input on backend, not only frontend.
- Keep business logic out of templates.
- Keep Vue components thin; backend should remain the source of truth.
- Use transactions when deleting parent records with children/photos.
- Avoid magic values; move reusable constants to configuration or lookup tables.
- Preserve backward compatibility with existing controller patterns.
- Before writing code, inspect similar existing modules and follow their structure.
- Do not invent new architectural patterns unless explicitly requested.

# UI/UX Rules
Use modern SaaS UI patterns.
Use clean spacing, clear hierarchy, responsive design.
Avoid excessive animation.
Components must be:
- reusable
- accessible
- mobile-first
- cleanly separated