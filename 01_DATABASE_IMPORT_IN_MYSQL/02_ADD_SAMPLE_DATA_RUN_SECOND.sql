USE club_management;
-- Fictional sample data. Import once into a new database after schema.sql.
INSERT INTO roles (name) VALUES ('Bartender'),('DJ'),('Cook'),('Security'),('Host');
INSERT INTO employees (name,role_id,phone,hourly_rate,active) VALUES
 ('Jordan Reed',1,'334-555-0101',18,1),('Alex Carter',2,'334-555-0102',35,1),
 ('Morgan Lee',3,'334-555-0103',20,1),('Casey Brooks',4,'334-555-0104',22,1),('Taylor Davis',5,'334-555-0105',17,1);
INSERT INTO sections (name,capacity,price) VALUES ('Ocean VIP',8,250),('Palm Lounge',6,175),('Sunset Booth',4,125),('Coast Suite',12,400);
INSERT INTO customers (name,phone,email) VALUES ('Jamie Williams','334-555-0110','jamie@example.com'),('Chris Johnson','334-555-0111','chris@example.com'),('Sam Brown','334-555-0112','sam@example.com');
INSERT INTO bottles (name,category,price) VALUES ('Don Julio Blanco','Tequila',200),('Casamigos Reposado','Tequila',225),('Titos Vodka','Vodka',150),('Hennessy VS','Cognac',200),('Moet Imperial','Champagne',175);
INSERT INTO reservations (customer_id,section_id,employee_id,event_date,guests,status,section_price,notes) VALUES
 (1,1,5,CURRENT_DATE,6,'Booked',250,'Birthday celebration'),(2,2,1,CURRENT_DATE,4,'Checked in',175,'');
INSERT INTO reservation_bottles (reservation_id,bottle_id,quantity,unit_price) VALUES (1,1,1,200),(2,3,2,150);
