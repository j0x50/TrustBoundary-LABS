<?php require "home.html"; ?>

<script type="module" src="/components/dynamic-navbar.js"></script>
<link rel="stylesheet" href="/css/dashboard.css">

<title>Dashboard</title>

<dynamic-navbar></dynamic-navbar>

<section>
    <div id="dashboard">

        <div class="dashboard-header">
            <div>
                <p class="dashboard-label">ACCOUNT OVERVIEW</p>
                <h2>Money Transfer</h2>
                <p class="dashboard-subtitle">
                    Transfer funds to another account.
                </p>
            </div>
            <div class="account-icon">👤</div>
        </div>

        <div class="balance-card">
            <p>Available balance</p>
            <h1>€<?php echo number_format((float)$balance, 2); ?></h1>
            <span>Current account balance</span>
        </div>

        <div class="transfer-form-container">

            <h3>Transfer money</h3>
            <p class="form-subtitle">Enter the recipient and amount below.</p>

            <form action="/index?action=transfer" method="POST">

                <div class="form-group">
                    <label for="recipient_id">Recipient user ID</label>
                    <input
                        type="text"
                        id="recipient_id"
                        name="recipient_id"
                        placeholder="e.g. 12"
                        min="1"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="amount">Amount (€)</label>
                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        placeholder="e.g. 25.00"
                        min="0.01"
                        step="0.01"
                        required
                    >
                </div>

                <button type="submit" class="transfer-button">
                    ↗ Transfer money
                </button>

            </form>

        </div>

    </div>

</section>
