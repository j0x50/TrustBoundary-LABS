<?php require "home.html" ?>

<script type="module" src="/components/dynamic-navbar.js"></script>
<link rel="stylesheet" href="/css/explanation.css">

<title>TB - CSRF</title>

<dynamic-navbar></dynamic-navbar>

<section>
    <div class='lab-introduction'>
        <h1 class='lab-title'>CSRF - Cross Site Request Forgery</h1>
        <p class='lab-description'>
            CSRF (Cross-Site Request Forgery) is possible whenever a website fails to verify whether
            a state-changing request was intentionally initiated by the authenticated user. Browsers
            automatically attach credentials, such as session cookies, to requests sent to a website,
            even when those requests originate from a different site. Without proper CSRF protection,
            an attacker could trick an authenticated user into submitting an unintended request, potentially
            performing actions such as changing account details or transferring money without their knowledge
            or consent.
        </p>
    </div>

    <div id='lab-example-explanation'>
        <p>
            On this example, we will explore how an attacker could exploit CSRF on a (VERY bad) bank webapp.
            The attacker account "attacker" will create a hyperlink with the endpoint of the transfer action:
        </p>

        <h2 id='transfer-endpoint'>
            http://verybadbank.net/transfer?amount=1000&to=attacker
        </h2>

        <p>
            If the example user "robert" happens to have an open session on verybadbank.net, upon entering that
            hyperlink, he would send an http request to the server. The main issue is the fact that, if the user
            has an active session, the session cookie would automatically be sent with the request, making the
            server validate it and performing the action.
        </p>

        <pre>
            <code>
                GET /transfer?amount=1000&to=attacker HTTP/1.1

                Host: verybadbank.net
                Cookie: session=robert_session_123
                User-Agent: Mozilla/5.0
                Accept: text/html
            </code>
            <code>
                HTTP/1.1 200 OK
                Content-Type: application/json

                {
                    "status": "success",
                    "message": "Transfer completed",
                    "amount": 1000,
                    "recipient": "attacker"
                }
            </code>
        </pre>

        <p>
            To mitigate this, it is necessary to use a "CSRF token", a randomly generated and unpredictable
            string of numbers and letters associated with the user's session that is generated right before
            performing a critical action, attached to the request (as a parameter, header, in body...), and
            validated in the server before sending a response. Other measures such as "samesite=strict" and
            a properly implemented CORS policy are also essential. The following example showcases a csrf
            protected endpoint and the response an attacker would get if the csrf token was incorrect:
        </p>

        <pre>
            <code>
                GET /transfer?amount=1000&to=attacker&csrf_token=RANDOM_CSRF_TOKEN HTTP/1.1

                Host: verybadbank.net
                Cookie: session=robert_session_123
                User-Agent: Mozilla/5.0
                Accept: text/html
            </code>
            <code>
                HTTP/1.1 403 Forbidden
                Content-Type: application/json

                {
                    "status": "error",
                    "error": "csrf_validation_failed",
                    "message": "The CSRF token is invalid or missing. Request rejected.",
                    "code": 403
                }
            </code>
        </pre>

        <h1>
            Try it out:
        </h1>

        <p>
        This lab demonstrates a Cross-Site Request Forgery (CSRF) vulnerability using two locally hosted websites deployed through Docker Compose.
        </p>

        <p>
        <strong>1. Access the Banking Application</strong>
        </p>

        <p>
        Open the banking application in your browser:
        <br>
        http://&lt;computer-ip&gt;:49160
        </p>

        <p>
        Log in using the victim account credentials:
        <br>
        <strong>Username:</strong> victim
        <br>
        <strong>Password:</strong> victim_pass
        </p>

        <p>
        Once logged in, navigate to the dashboard and verify that the initial account balance is <strong>500€</strong>.
        </p>

        <p>
        <strong>2. Trigger the CSRF Attack</strong>
        </p>

        <p>
        Without logging out of the banking application, open a new browser tab and navigate to the attacker-controlled website:
        <br>
        http://&lt;computer-ip&gt;:49162
        </p>

        <p>
        The attacker website contains a hidden HTML form that automatically submits a POST request to the bank's transfer endpoint. The request instructs the application to transfer <strong>50€</strong> to the attacker's account.
        </p>

        <p>
        Since the victim is still authenticated in the banking application, the browser automatically includes the existing session credentials with the request. If the application does not implement appropriate CSRF protections, the bank processes the transfer without requiring any additional user interaction or confirmation.
        </p>

        <p>
        <strong>3. Verify the Victim's Account Balance</strong>
        </p>

        <p>
        Return to the banking application and refresh the dashboard.
        </p>

        <p>
        You should now observe that the victim's account balance has decreased from <strong>500€ to 450€</strong>, confirming that the unauthorized transfer was successfully processed.
        </p>

        <p>
        <strong>4. Verify the Attacker's Account Balance</strong>
        </p>

        <p>
        Log out of the victim account and log in using the attacker account credentials:
        <br>
        <strong>Username:</strong> attacker
        <br>
        <strong>Password:</strong> attacker_pass
        </p>

        <p>
        Navigate to the dashboard and verify that the attacker's initial balance of <strong>0€</strong> has increased to <strong>50€</strong>.
        </p>

        <p>
        <strong>5. Conclusion</strong>
        </p>

        <p>
        This lab demonstrates how Cross-Site Request Forgery (CSRF) can exploit an authenticated user's active session to perform unauthorized actions without their knowledge or consent.
        </p>

        <p>
        The vulnerability occurs when an application relies solely on the browser's automatically included session credentials without properly verifying that a request was intentionally initiated by the authenticated user.
        </p>

        <p>
        The lab is intended for educational purposes and runs entirely within the locally deployed Docker Compose environment.
        </p>


    </div>
</section>

<!-- This script removes the automatic annoying indentation on <code> snippets -->
<script>
    document.querySelectorAll('#lab-example-explanation code').forEach(codeSection => {
        const code = codeSection.innerHTML.split("\n");
        let cleanedUp = '';

        for (const line of code) {
            if (line.trim() !== '') {
                cleanedUp += `${line.trimStart()}\n`;
            }
        }

        codeSection.innerHTML = cleanedUp;
    });
</script>
