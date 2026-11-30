class DynamicLogin extends HTMLElement {
    connectedCallback() {
        this.innerHTML = `
            <h1>Log In</h1>

            <form action="../mvc/controllers/access-control-c.php" method="post">
                <div id="upper-form">
                    <div>
                        <label for="uname"><b>Username</b></label>
                        <input
                            id="uname"
                            class="login-input"
                            type="text"
                            name="username"
                            placeholder="Enter your username"
                            autocomplete="username"
                            required
                        >
                    </div>

                    <div>
                        <label for="psw"><b>Password</b></label>
                        <input
                            id="psw"
                            class="login-input"
                            type="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <input type="hidden" name="access_type" value="login">
                </div>

                <div id="lower-form">
                    <button type="submit">Log In</button>
                </div>
            </form>
        `;
    }
}

customElements.define('dynamic-login', DynamicLogin);
