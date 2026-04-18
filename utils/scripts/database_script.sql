DROP TABLE routes;
CREATE TABLE IF NOT EXISTS routes (
    id VARCHAR(10) PRIMARY KEY,
    short_name VARCHAR(4),
    long_name VARCHAR(80),
    type VARCHAR(2),
    color VARCHAR(6),
    text_color VARCHAR(6)
);