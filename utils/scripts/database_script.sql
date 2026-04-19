CREATE TABLE IF NOT EXISTS routes (
    id VARCHAR(10) PRIMARY KEY,
    short_name VARCHAR(4),
    long_name VARCHAR(80),
    type VARCHAR(2),
    color VARCHAR(6),
    text_color VARCHAR(6)
);

CREATE TABLE IF NOT EXISTS stations (
    id INTEGER PRIMARY KEY,
    name VARCHAR(25),
    latitude NUMERIC,
    length NUMERIC,
    address VARCHAR(25),
    postal_code INTEGER,
    population VARCHAR(25),
    province VARCHAR(15)
);