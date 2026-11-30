# Verification record

## Completed in the UI preview

- Dashboard rendered sample reservations with a quoted total of $925.
- Created a fictional test customer and verified it appeared in the list.
- Edited the customer's name and verified the update appeared.
- Deleted the temporary test customer and verified the list returned to three customers.
- Tried a duplicate section/date booking and observed the rejection message.
- Tried five guests in a four-person section and observed the capacity message.

These checks used `?demo=1`, which stores fictional records in browser localStorage. They do not verify the PHP API or MySQL connection.

## Required local integration checks

PHP and MySQL were not available to the build process. No successful PHP syntax check, MySQL import, or live API integration result is claimed. Run the commands in README.md after installing or configuring your local stack. The supplied integration test checks real HTTP requests, session/CSRF behavior, CRUD operations, conflicts, and foreign-key restrictions.

Before submission, capture screenshots from normal mode after a successful database setup. Confirm that a saved record remains after refreshing the page and that it appears in MySQL Workbench.
