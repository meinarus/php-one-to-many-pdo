CREATE TABLE customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR (50),
    first_name VARCHAR (50),
    last_name VARCHAR (50),
    membership_status VARCHAR (50),
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE rental_sessions (
    session_id INT AUTO_INCREMENT PRIMARY KEY,
    pc_number VARCHAR (50),
    hours_rented INT,
    customer_id INT,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
