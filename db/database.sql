CREATE TABLE roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    description VARCHAR(255),
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO roles (id, name, description)
VALUES (1, 'admin', 'System administrator with full access rights.');

CREATE TABLE permissions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    description VARCHAR(255),
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO permissions (name, description)
VALUES
    -- users
    ('create_user', 'Create user'),
    ('read_user', 'Read user'),
    ('update_user', 'Update user'),
    ('delete_user', 'Delete user'),
    -- clients
    ('create_client', ''),
    ('read_client', ''),
    ('update_client', ''),
    ('delete_client', ''),
    -- roles
    ('create_role', ''),
    ('read_role', ''),
    ('update_role', ''),
    ('delete_role', ''),
    -- trainers
    ('create_trainer', ''),
    ('read_trainer', ''),
    ('update_trainer', ''),
    ('delete_trainer', ''),
    -- taxes
    ('create_tax', ''),
    ('read_tax', ''),
    ('update_tax', ''),
    ('delete_tax', ''),
    -- currencies
    ('create_currency', ''),
    ('read_currency', ''),
    ('update_currency', ''),
    ('delete_currency', ''),
    -- inscriptions
    ('create_inscription', ''),
    ('read_inscription', ''),
    ('update_inscription', ''),
    ('delete_inscription', ''),
    -- subscriptions
    ('create_subscription', ''),
    ('read_subscription', ''),
    ('update_subscription', ''),
    ('delete_subscription', ''),
    -- document types
    ('create_document_type', ''),
    ('read_document_type', ''),
    ('update_document_type', ''),
    ('delete_document_type', ''),
    -- reports
    ('create_report', ''),
    ('read_report', ''),
    ('update_report', ''),
    ('delete_report', ''),
    -- plans
    ('create_plan', ''),
    ('read_plan', ''),
    ('update_plan', ''),
    ('delete_plan', ''),
    -- courses
    ('create_course', ''),
    ('read_course', ''),
    ('update_course', ''),
    ('delete_course', ''),
    -- orders
    ('create_order', ''),
    ('read_order', ''),
    ('update_order', ''),
    ('delete_order', ''),
    -- invoice
    ('create_invoice', ''),
    ('read_invoice', ''),
    ('update_invoice', ''),
    ('delete_invoice', ''),
    -- profile
    ('read_profile', ''),
    ('update_profile', '');


CREATE TABLE role_permissions (
    id VARCHAR(36) PRIMARY KEY,
    role_id INT UNSIGNED NOT NULL,
    permission_id INT UNSIGNED NOT NULL,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id),
    FOREIGN KEY (permission_id) REFERENCES permissions(id)
);

INSERT INTO role_permissions (id, role_id, permission_id)
VALUES
    ('8995a20c-c918-4e7d-964c-52c2bd4c5be4', 1, 1),
    ('c6d8dbe8-8302-471d-8e49-492c5af3a484', 1, 2),
    ('3f1d8ab4-faef-4d2c-814e-d2b525f9d581', 1, 3),
    ('b0e33070-dc6d-4ccc-b723-5b754c83a761', 1, 4),
    ('454d6ddb-8c0b-4d75-9d4f-bb1c9d810823', 1, 5),
    ('907511f8-6d47-4a31-bcbe-5535acbe5f40', 1, 6),
    ('e27f5934-8f6f-42b6-9dda-897ebfe9961a', 1, 7),
    ('c579a9f5-0ef8-42b3-a6e5-671cb0de2a5e', 1, 8),
    ('c8887e9f-9dbf-47ab-b2ce-7bb8d85eeddc', 1, 9),
    ('32b1b7b1-594c-441a-b0be-ff32a98511d7', 1, 10),
    ('794758ce-a7d5-4ce6-b8f7-26d16e92a0fb', 1, 11),
    ('a1426f24-c66e-49a4-b2c2-83d9da44abf2', 1, 12),
    ('4c7dda63-1f3b-4e09-bf34-8423a77dfe52', 1, 13),
    ('0ac825f5-a668-4514-ac98-d7efafdc5ced', 1, 14),
    ('69742dc6-3a96-4d46-8d9f-60bb7e983d96', 1, 15),
    ('7a7c0c55-7e89-4df9-aa93-ff6827384b59', 1, 16),
    ('716a42dd-a1eb-471b-aeb7-5b7f59dec88d', 1, 17),
    ('922a3362-9988-4805-8773-319d10208cd6', 1, 18),
    ('16600837-2335-4493-b894-6ba4ffcd4f82', 1, 19),
    ('7e765c46-2836-461d-9b25-2063a3abd13c', 1, 20),
    ('64050864-cb15-4d68-b800-a04402334aa1', 1, 21),
    ('80d418ba-f8cf-49d9-a8a9-264056cf6a45', 1, 22),
    ('66d6266c-46fb-4f39-a54f-b7c334f59863', 1, 23),
    ('cac41cd6-bbd5-40d8-b8d0-729318cbb0f3', 1, 24),
    ('f4f5d36c-abe1-4c2a-bf07-26fc4cfbc183', 1, 25),
    ('951a854f-f0bd-483c-b532-ad105245c910', 1, 26),
    ('15d89bce-bd5c-424d-8f3b-99be56e8215a', 1, 27),
    ('994e2109-0245-41dc-922d-9127e76da4bf', 1, 28),
    ('6d6a5d28-def3-4fd2-b3d2-f624ce294933', 1, 29),
    ('0e9aded5-2a08-49ae-a87f-3e7a43561f11', 1, 30),
    ('221504da-2704-4ab9-9ec4-ac2728dda4bb', 1, 31),
    ('d76732a7-994c-451e-a601-929b4a08171b', 1, 32),
    ('79d38de6-d3cb-4019-b2d5-0d6562435171', 1, 33),
    ('8f5dfb4e-35b4-4d18-a561-cfaeca6b4fe9', 1, 34),
    ('fc40211f-5541-4ce8-9432-45da13d877b8', 1, 35),
    ('5ed557e9-158a-4fec-ac75-dd6946fee65b', 1, 36),
    ('741927d3-a0e3-4ae1-9510-30c23e5c12cb', 1, 37),
    ('0d5bc096-19c5-4ac4-8625-89a234670a20', 1, 38),
    ('34417df4-515e-471b-b838-ebb7b2ddd808', 1, 39),
    ('c222fabb-35f9-41ed-ac03-d144503c668b', 1, 40),
    ('993cb4d0-c9e8-4fe4-858c-731210d433e6', 1, 41),
    ('229e6489-7922-42db-b4cd-865074132530', 1, 42),
    ('933f0d0d-ae44-4bdd-911c-04e07619238e', 1, 43),
    ('86684a03-ffaa-45e7-b0e4-91f6acae3e95', 1, 44),
    ('4535b988-2371-4693-b76d-6d78e96609d4', 1, 45),
    ('21525fef-1f9b-4327-93bd-f77ff412abeb', 1, 46),
    ('8c21ad97-7306-4e5c-82d1-27ad892f5c68', 1, 47),
    ('dbfe5c6e-b41e-4f8d-aa36-f65583ea8a79', 1, 48),
    ('f735e6d2-d638-4b1b-ab5e-be8fa3574764', 1, 49),
    ('193221f8-0f0e-41a7-abd6-3f71fae7f274', 1, 50),
    ('b3a5b73c-c925-4cef-9210-615f07766a36', 1, 51),
    ('6c6dd62b-8464-4079-ab61-937d8a077c84', 1, 52),
    ('d3c32616-2d07-4a57-8e23-df7fe3435b95', 1, 53),
    ('1a3da2ce-d0be-4fb3-81f9-dca25b0fb4a5', 1, 54),
    ('5071c86d-996a-4cf2-8ed8-1a8b176d935e', 1, 55),
    ('408cf644-f9dc-408f-a33b-afaaf9f74d45', 1, 56),
    ('50f61b75-4e59-4a29-80c3-6b75fdd8b32d', 1, 57),
    ('fa0e8f13-5fea-417c-ab4b-0a62096b74ad', 1, 58);

CREATE TABLE document_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    initials VARCHAR(10) NOT NULL,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    role_id INT UNSIGNED NOT NULL,
    active TINYINT(1) NOT NULL DEFAULT 0,
    avatar VARCHAR(50) DEFAULT '77791b4b-e6ac-47ec-a5c2-a6566a0e8e91.png',
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

ALTER TABLE roles AUTO_INCREMENT=100;

INSERT INTO users (id, firstname, lastname, email, password, role_id, active)
VALUES (1, 'John', 'Doe', 'admin@gym.org', '$2y$10$JY2XMCr.yl3DoiEC8WWzC.4UMhEnOTQrPD1g5hDupN6T3k/qUK7kq', 1, 1);

CREATE TABLE clients (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    phonenumber VARCHAR(50),
    document_type_id INT UNSIGNED NOT NULL,
    document VARCHAR(50) NOT NULL,
    country VARCHAR(50),
    state VARCHAR(50),
    city VARCHAR(50),
    address1 VARCHAR(50),
    address2 VARCHAR(50),
    birthday DATE,
    status ENUM('Active', 'Inactive') DEFAULT 'Inactive',
    email_verified TINYINT(1) DEFAULT 0,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (document_type_id) REFERENCES document_types(id)
);

CREATE TABLE trainers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phonenumber VARCHAR(50),
    document_type_id INT UNSIGNED NOT NULL,
    document VARCHAR(50) NOT NULL,
    country VARCHAR(50),
    state VARCHAR(50),
    city VARCHAR(50),
    address1 VARCHAR(50),
    address2 VARCHAR(50),
    birthday DATE,
    hidden TINYINT(1) NOT NULL DEFAULT 1,
    picture VARCHAR(100) DEFAULT '370x360.png',
    social_networks VARCHAR(2000) DEFAULT '{"facebook":"","twitter":"","instagram":"","youtube":""}',
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (document_type_id) REFERENCES document_types(id)
);

CREATE TABLE taxes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) UNIQUE NOT NULL,
    abbreviation VARCHAR(25) NOT NULL,
    country VARCHAR(255) NOT NULL,
    status TINYINT(1) NOT NULL DEFAULT 0,
    fee DECIMAL(10,4) NOT NULL,
    created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    modified TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE currencies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    code CHAR(3) NOT NULL UNIQUE,
    symbol VARCHAR(10) NOT NULL,
    decimal_places TINYINT UNSIGNED DEFAULT 2,
    exchange_rate DECIMAL(10,4) NOT NULL,
    status TINYINT(1) NOT NULL DEFAULT 0,
    hidden TINYINT(1) NOT NULL DEFAULT 0,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE item_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO item_types (name)
VALUES
    ('Plan'),
    ('Course');

CREATE TABLE payment_method_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    description VARCHAR(255),
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO payment_method_types (name, description)
VALUES
    ('BANK_TRANSFER', 'Payment vía bank transfer'),
    ('PAYMENT_GATEWAY', 'Payment through a payment gateway'),
    ('DIGITA_WALLET', 'Payment using a digital wallet');

CREATE TABLE payment_methods (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY ,
    name VARCHAR(255) NOT NULL UNIQUE,
    description VARCHAR(255),
    api_key_public_reference VARCHAR(255),
    api_key_secret_reference VARCHAR(255),
    payment_method_type_id INT UNSIGNED NOT NULL,
    bank_account_number VARCHAR(100),
    status TINYINT(1) DEFAULT 0,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (payment_method_type_id) REFERENCES payment_method_types(id)
);

INSERT INTO payment_methods (name, description, api_key_public_reference, api_key_secret_reference, payment_method_type_id, bank_account_number, status)
VALUES
    (
        'Bank Transfer',
        '',
        'BANK_TRANSFER_API_KEY_PUBLIC_REFERENCE',
        'BANK_TRANSFER_API_KEY_SECRET_REFERENCE',
        1,
        '12345678987654321',
        1
    ),
    (
        'Paypal',
        '',
        'PAYPAL_API_KEY_PUBLIC_REFERENCE',
        'PAYPAL_API_KEY_SECRET_REFERENCE',
        2,
        null,
        0
    );

CREATE TABLE plans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    item_type_id INT UNSIGNED NOT NULL,
    description TEXT,
    short_description VARCHAR(280),
    hidden TINYINT(1) NOT NULL DEFAULT 0,
    qty INT UNSIGNED NOT NULL DEFAULT 0,
    tax_id INT UNSIGNED NOT NULL,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tax_id) REFERENCES taxes(id),
    FOREIGN KEY (item_type_id) REFERENCES item_types(id)
);

CREATE TABLE courses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    item_type_id INT UNSIGNED NOT NULL,
    trainer_id INT UNSIGNED NOT NULL,
    description TEXT,
    short_description VARCHAR(280),
    total DECIMAL(16, 2) NOT NULL,
    hidden TINYINT(1) NOT NULL DEFAULT 0,
    qty INT UNSIGNED NOT NULL DEFAULT 0,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    start_time TIME NOT NULL,
    duration_minutes INT UNSIGNED NOT NULL,
    days SET('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
    tax_id INT UNSIGNED NOT NULL,
    picture VARCHAR(100) DEFAULT '370x255.png',
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (trainer_id) REFERENCES trainers(id),
    FOREIGN KEY (tax_id) REFERENCES taxes(id),
    FOREIGN KEY (item_type_id) REFERENCES item_types(id)
);

CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_id INT UNSIGNED NOT NULL,
    userid INT DEFAULT 0,
    date DATETIME DEFAULT CURRENT_TIMESTAMP,
    payment_method_id INT UNSIGNED NOT NULL,
    payment_status ENUM('Incomplete', 'Complete') NOT NULL DEFAULT 'Incomplete', -- not found in whmcs
    status ENUM('Pending', 'Active', 'Cancelled') NOT NULL DEFAULT 'Pending',
    amount DECIMAL(16, 2) DEFAULT 0.00,
    priceoverride DECIMAL(16, 2),
    currency_id INT UNSIGNED NOT NULL,
    promocode VARCHAR(100),
    invoiceid INT DEFAULT 0,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (currency_id) REFERENCES currencies(id),
    FOREIGN KEY (client_id) REFERENCES clients(id),
--     FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (payment_method_id) REFERENCES payment_methods(id)
);

CREATE TABLE billing_cycles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE ,
    months INT UNSIGNED NOT NULL,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO billing_cycles (name, months)
VALUES ('monthly', 1),
       ('semiannually', 6),
       ('annually', 12),
       ('biannually', 24);

CREATE TABLE plan_billing_cycles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    plan_id INT UNSIGNED NOT NULL,
    billing_cycle_id INT UNSIGNED NOT NULL,
    price DECIMAL(16, 2),
    status TINYINT(1) NOT NULL DEFAULT 1,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (plan_id) REFERENCES plans(id),
    FOREIGN KEY (billing_cycle_id) REFERENCES billing_cycles(id)
);

CREATE TABLE course_enrollments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    order_id INT UNSIGNED NOT NULL,
    status ENUM('Pending', 'Active', 'Terminated', 'Cancelled') NOT NULL DEFAULT 'Pending',
    registerdate DATE DEFAULT NULL,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id),
    FOREIGN KEY (course_id) REFERENCES courses(id),
    FOREIGN KEY (order_id) REFERENCES orders(id)
);

CREATE TABLE subscriptions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_id INT UNSIGNED NOT NULL,
    plan_billing_cycles_id INT UNSIGNED NOT NULL,
    order_id INT UNSIGNED NOT NULL,
    registerdate DATE DEFAULT NULL,
    status ENUM('Pending', 'Active', 'Suspended', 'Terminated', 'Cancelled') NOT NULL DEFAULT 'Pending',
    nextduedate DATE,
    nextinvoicedate DATE,
    amount DECIMAL(16,2) DEFAULT 0.00,
    autorenew INT(1) DEFAULT 0,
    terminationdate DATE,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (plan_billing_cycles_id) REFERENCES plan_billing_cycles(id),
    FOREIGN KEY (client_id) REFERENCES clients(id),
    FOREIGN KEY (order_id) REFERENCES orders(id)
);

CREATE TABLE invoices (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_id INT UNSIGNED NOT NULL,
    invoicenum TEXT NOT NULL, -- invoice code for example - RYCH-2022091356231
    date DATE DEFAULT NULL,
    duedate DATE DEFAULT NULL,
    datepaid DATE DEFAULT NULL,
    subtotal DECIMAL(16, 2),
    taxtotal DECIMAL(16, 2),
    total DECIMAL(16, 2) DEFAULT 0.00,
    currency_id INT UNSIGNED NOT NULL,
    taxrate DECIMAL(10, 4) DEFAULT 0.0000,
    status ENUM('Paid', 'Unpaid', 'Cancelled') NOT NULL DEFAULT 'Unpaid',
    paymentmethod VARCHAR(100) NOT NULL,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (currency_id) REFERENCES currencies(id),
    FOREIGN KEY (client_id) REFERENCES clients(id)
);

CREATE TABLE invoice_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_id INT UNSIGNED NOT NULL,
    client_id INT UNSIGNED NOT NULL,
    type VARCHAR(30),
    relid INT UNSIGNED NOT NULL,
    description TEXT,
    subtotal DECIMAL(16,2) DEFAULT 0.00,
    taxtotal DECIMAL(16,2) DEFAULT 0.00,
    amount DECIMAL(16,2) DEFAULT 0.00,
    taxed TINYINT(1) DEFAULT 1,  -- 1 taxes on - 0 taxes off
    duedate DATETIME,
    paymentmethod VARCHAR(255),
    notes TEXT,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (invoice_id) REFERENCES invoices(id),
    FOREIGN KEY (client_id) REFERENCES clients(id)
);

-- CREATE TABLE reports (
--     id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
--     user_id INT UNSIGNED NOT NULL,
--     title VARCHAR(100),
--     name VARCHAR(100) NOT NULL,
--     filetype VARCHAR(100) NOT NULL,
--     created DATETIME DEFAULT CURRENT_TIMESTAMP,
--     modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
--     FOREIGN KEY (user_id) REFERENCES users(id)
-- );

--  CREATE TABLE product_taxes (
--      id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
--      product_id INT UNSIGNED NOT NULL,
--      tax_id INT UNSIGNED NOT NULL,
--      created DATETIME DEFAULT CURRENT_TIMESTAMP,
--      modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
--      FOREIGN KEY (tax_id) REFERENCES taxes(id),
--      FOREIGN KEY (product_id) REFERENCES products(id)
--  );

-- CREATE TABLE course_taxes (
--     id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
--     course_id INT UNSIGNED NOT NULL,
--     tax_id INT UNSIGNED NOT NULL,
--     created DATETIME DEFAULT CURRENT_TIMESTAMP,
--     modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
--     FOREIGN KEY (course_id) REFERENCES courses(id),
--     FOREIGN KEY (tax_id) REFERENCES taxes(id)
-- );

-- CREATE TABLE plan_taxes (
--     id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
--     plan_id INT UNSIGNED NOT NULL,
--     tax_id INT UNSIGNED NOT NULL,
--     created DATETIME DEFAULT CURRENT_TIMESTAMP,
--     modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
--     FOREIGN KEY (plan_id) REFERENCES plans(id),
--     FOREIGN KEY (tax_id) REFERENCES taxes(id)
-- );

CREATE TABLE invoice_item_taxes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_item_id INT UNSIGNED NOT NULL,
    tax_id INT UNSIGNED NOT NULL,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (invoice_item_id) REFERENCES invoice_items(id),
    FOREIGN KEY (tax_id) REFERENCES taxes(id)
);

CREATE TABLE plan_billing_cycle_courses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    plan_billing_cycle_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (plan_billing_cycle_id) REFERENCES plan_billing_cycles(id),
    FOREIGN KEY (course_id) REFERENCES courses(id)
);

CREATE TABLE invoice_config (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    prefix VARCHAR(100) NOT NULL,
    increase_by INT DEFAULT 1,
    current_num INT DEFAULT 0,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO invoice_config (prefix)
VALUES ('GYM');

-- CREATE TABLE transactions (
--     id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
--     transactionid VARCHAR(100) NOT NULL,
--     date DATETIME NOT NULL,
--     payment_method_id INT UNSIGNED NOT NULL,
--     amount DECIMAL(16, 2) NOT NULL,
--     created DATETIME DEFAULT CURRENT_TIMESTAMP,
--     modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
--     FOREIGN KEY (payment_method_id) REFERENCES payment_methods(id)
-- );

-- CREATE TABLE cancel_requests (
--     id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
--     date DATE DEFAULT NULL,
--     relid INT,
--     reason TEXT,
--     item_type_id INT UNSIGNED,
--     created DATETIME DEFAULT CURRENT_TIMESTAMP,
--     modified DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
--     FOREIGN KEY (item_type_id) REFERENCES item_types(id)
-- );

CREATE TABLE services_status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    type VARCHAR(255) NOT NULL,
    status TINYINT(1) DEFAULT 0
);

INSERT INTO services_status (name, type, status)
VALUES ('email_verified', 'email', 0);

INSERT INTO services_status (name, type, status)
VALUES ('multi_course_purchase', 'inscription', 0);

INSERT INTO services_status (name, type, status)
VALUES ('multi_plan_purchase', 'subscription', 0);
