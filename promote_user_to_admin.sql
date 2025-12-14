-- Promote user 'ramon' to admin
UPDATE users SET role = 'admin' WHERE username = 'ramon';

-- Or promote any user by ID (change the ID number)
-- UPDATE users SET role = 'admin' WHERE id = 2;

-- View all users and their roles
SELECT id, username, email, role FROM users;
