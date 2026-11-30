CREATE TABLE IF NOT EXISTS users (
    user_id     SERIAL PRIMARY KEY,
    username    VARCHAR(50) UNIQUE NOT NULL,
    password    VARCHAR(255) NOT NULL,
    balance     NUMERIC(12, 2) NOT NULL DEFAULT 0.00
);

CREATE TABLE IF NOT EXISTS transactions (
    transaction_id SERIAL PRIMARY KEY,
    sender_id      INTEGER NOT NULL REFERENCES users(user_id),
    receiver_id    INTEGER NOT NULL REFERENCES users(user_id),
    amount         NUMERIC(12, 2) NOT NULL CHECK (amount > 0),
    create_time    TIMESTAMP DEFAULT NOW(),

    CHECK (sender_id <> receiver_id)
);

INSERT INTO users (username, password, balance) VALUES
    ('attacker', 'attacker_pass', 00.00),
    ('victim', 'victim_pass',  500.00)
ON CONFLICT (username) DO NOTHING;