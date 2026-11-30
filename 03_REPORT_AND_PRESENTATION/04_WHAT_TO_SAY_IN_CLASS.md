# Short class demonstration

1. Introduction: My project is South Beach Club Manager. It organizes section reservations, bottle service, and employees for a club.
2. Technology: The frontend uses HTML, CSS, and JavaScript. The backend uses PHP with PDO. MySQL stores the records. The project uses no application framework.
3. Database: Show the seven tables in Workbench. Explain that a foreign key connects a reservation to its customer and section. Explain that reservation_bottles resolves the many-to-many relationship between reservations and bottles.
4. Create: Add a fictional customer, then make a reservation using an open section and an appropriate guest count.
5. Read: Find the reservation in the list. Show the matching data in Workbench.
6. Update: Change its status to Checked in. Add a bottle selection and show the revised quote total.
7. Validation: Try booking the same section for the same date. Explain the rejection. Try a guest count above capacity.
8. Delete: Delete only your temporary reservation. Its bottle selections are deleted automatically. Then delete your temporary customer.
9. Conclusion: The database stores related records separately, while the frontend lets staff manage them through forms.

## Questions you should be able to answer

- CRUD means Create, Read, Update, Delete.
- A primary key identifies one row. A foreign key refers to a row in another table.
- A JOIN combines related tables, such as a customer name with a reservation.
- Prepared statements separate query values from SQL text.
- The database connection settings live in config.php, which is excluded from GitHub.
- Quoted prices are stored on bookings and bottle selections so catalog price changes do not alter an existing quote.
- Preview mode uses browser storage. The normal application uses MySQL through PHP.
