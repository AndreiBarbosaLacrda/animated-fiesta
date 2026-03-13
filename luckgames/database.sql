CREATE TABLE games (
id_games INT PRIMARY KEY AUTO_INCREMENT ,
game_name VARCHAR(50),
price DECIMAL(10,2),
quantity INT,
buyers_id INT 
);
 
CREATE TABLE buyers (
id_buyers INT PRIMARY KEY AUTO_INCREMENT ,
name_buyer VARCHAR(50) NOT NULL,
preferences VARCHAR(60) NOT NULL,
loyalclient BOOLEAN NOT NULL,
timeclient TIME
);
 
CREATE TABLE registers (
Id_register INT PRIMARY KEY AUTO_INCREMENT,
quantity INT NOT NULL,
FOREIGN KEY (id_games) REFERENCES games(id_games),
FOREIGN KEY (id_buyers) REFERENCES buyers(id_buyers)
);

INSERT INTO games (game_name, price, quantity, buyers_id) VALUES
('Super Racer', 29.99,  50, 1),
('Mystery Manor', 19.50, 100, 2),
('Space Odyssey', 49.99,  25, 3),
('Puzzle Quest',  9.99, 200, 1);


INSERT INTO buyers (name_buyer, preferences, loyalclient, timeclient) VALUES
('Alice Smith',    'racing, action',    TRUE,  '08:30:00'),
('Bob Johnson',    'mystery, puzzle',    FALSE, '14:15:00'),
('Carol Davis',    'sci‑fi, strategy',   TRUE,  '19:00:00'),
('David Martinez', 'family, casual',     FALSE, '12:45:00');


INSERT INTO registers (quantity, id_games, id_buyers) VALUES
(1, 1, 1),  
(2, 4, 2),   
(1, 3, 3),   
(3, 2, 4);   
