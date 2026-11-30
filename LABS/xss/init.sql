CREATE TABLE IF NOT EXISTS stored_xss (
    post_id SERIAL PRIMARY KEY,
    create_time TIMESTAMP DEFAULT NOW(),
    body TEXT NOT NULL
);