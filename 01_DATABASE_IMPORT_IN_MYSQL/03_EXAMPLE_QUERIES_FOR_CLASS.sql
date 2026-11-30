USE club_management;
-- Employees and their roles
SELECT e.id,e.name,r.name AS role,e.hourly_rate
FROM employees e JOIN roles r ON e.role_id=r.id;

-- Reservations with customer, section, and assigned staff
SELECT r.id,c.name AS customer,s.name AS section,e.name AS employee,
       r.event_date,r.guests,r.status
FROM reservations r
JOIN customers c ON r.customer_id=c.id
JOIN sections s ON r.section_id=s.id
LEFT JOIN employees e ON r.employee_id=e.id
ORDER BY r.event_date;

-- Total quoted charge per reservation
SELECT r.id,c.name,r.section_price,
       COALESCE(SUM(rb.quantity*rb.unit_price),0) AS bottles_total,
       r.section_price+COALESCE(SUM(rb.quantity*rb.unit_price),0) AS quoted_total
FROM reservations r JOIN customers c ON c.id=r.customer_id
LEFT JOIN reservation_bottles rb ON rb.reservation_id=r.id
GROUP BY r.id,c.name,r.section_price;

-- Unbooked sections for today's date
SELECT s.* FROM sections s WHERE NOT EXISTS (
 SELECT 1 FROM reservations r WHERE r.section_id=s.id
 AND r.event_date=CURRENT_DATE AND r.status<>'Cancelled'
);

-- Employee counts by role, including roles with no employees
SELECT r.name,COUNT(e.id) AS employee_count FROM roles r
LEFT JOIN employees e ON e.role_id=r.id GROUP BY r.id,r.name;
