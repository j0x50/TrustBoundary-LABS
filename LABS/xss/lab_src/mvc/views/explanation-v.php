<?php require "home.html" ?>

<link rel="stylesheet" href="/css/explanation.css">
<script type="module" src="/components/dynamic-navbar.js"></script>

<title>TB - XSS</title>

<dynamic-navbar></dynamic-navbar>

<section>
    <div class='lab-introduction'>
        <h1 class='lab-title'>XSS - Cross-Site Scripting</h1>
        <p class='lab-description'>
            Cross-Site Scripting (XSS) occurs whenever a website fails to properly handle untrusted user 
            input before inserting it into a web page. Browsers interpret HTML and JavaScript as executable 
            content, meaning that malicious input can be executed in the context of the vulnerable website 
            rather than displayed as plain text. Without proper output encoding, sanitization, or safe DOM 
            manipulation, an attacker could inject malicious scripts that execute in the browsers of other users, 
            potentially accessing sensitive information, manipulating page content, or performing actions on behalf 
            of authenticated users.
        </p>
    </div>

    <div id='lab-example-explanation'>

        <h2>Understanding the vulnerability</h2>

        <p>
            In this example, we have an input field that allows users to enter their name. The application
            then displays the provided name somewhere else on the page:
        </p>

        <pre>
            <code>
                &lt;input id="vulnerable-input" type="text" placeholder="Your Name"&gt;
            </code>
        </pre>

        <p>
            The input is processed by the following JavaScript function. Notice how the application
            uses the <strong>innerHTML</strong> property to insert the user's input into the DOM without
            performing any validation or sanitization:
        </p>

        <pre>
            <code>
                function vulnerableJavascriptFunction() {
                    const input = document.getElementById("vulnerable-input").value;
                    const output = document.getElementById("xss-av");

                    output.innerHTML = "Your name is: " + input;
                }
            </code>
        </pre>

        <p>
            The problem lies in the use of <strong>innerHTML</strong>. This property interprets the
            provided string as HTML rather than simply displaying it as text. Consequently, if an
            attacker provides HTML markup instead of an ordinary name, the browser may interpret
            that markup as part of the document.
        </p>

        <p>
            For example, if a legitimate user enters the name "Mark", the resulting HTML would look
            something like this:
        </p>

        <pre>
            <code>
                &lt;p style='color: black;' class='xss-p' id='xss-av'&gt;
                    Your name is: Mark
                &lt;/p&gt;
            </code>
        </pre>

        <p>
            However, an attacker does not necessarily need to provide a legitimate name. Instead,
            they can attempt to inject their own HTML elements into the page.
        </p>

        <h2>HTML Injection vs. Cross-Site Scripting</h2>

        <p>
            Before demonstrating JavaScript execution, it is important to understand the distinction
            between HTML injection and XSS. HTML injection occurs when an attacker can introduce
            unintended HTML elements or modify the structure of a webpage. Although this is a security
            issue, HTML injection alone does not necessarily constitute XSS.
        </p>

        <p>
            Consider the following input:
        </p>

        <pre>
            <code>
                &lt;/p&gt;&lt;h1&gt;INJECTED HTML&lt;/h1&gt;&lt;p&gt;
            </code>
        </pre>

        <p>
            The injected closing paragraph tag terminates the original paragraph, allowing the attacker
            to introduce a new heading element into the document. The resulting HTML would resemble:
        </p>

        <pre>
            <code>
                &lt;p style='color: black;' class='xss-p' id='xss-av'&gt;
                    Your name is:
                &lt;/p&gt;

                &lt;h1&gt;INJECTED HTML&lt;/h1&gt;

                &lt;p&gt;&lt;/p&gt;
            </code>
        </pre>

        <p>
            As we can see, the attacker has successfully manipulated the structure of the webpage.
            However, to demonstrate an actual XSS vulnerability, we need to go one step further and
            introduce content that causes the browser to execute JavaScript.
        </p>

        <h2>Executing JavaScript through XSS</h2>

        <p>
            Since the application interprets user input as HTML, an attacker can attempt to introduce
            HTML elements containing JavaScript execution handlers.
        </p>

        <p>
            For example, the following input uses an image element with an invalid image source and
            an onerror event handler:
        </p>

        <pre>
            <code>
                &lt;img src=x onerror=alert(1)&gt;
            </code>
        </pre>

        <p>
            When the browser attempts to load the image and the operation fails, the onerror event
            handler executes the JavaScript associated with it. In this case, it displays a simple
            JavaScript alert containing the value 1.
        </p>

        <p>
            Because the vulnerable application inserts the input using innerHTML, the browser
            interprets the injected image element as actual HTML instead of displaying it as plain text.
            The result is JavaScript execution within the context of the vulnerable website.
        </p>

        <p>
            This is what distinguishes Cross-Site Scripting from simple HTML injection: the attacker
            has managed to execute JavaScript in the context of the application's origin.
        </p>

        <h2>Types of Cross-Site Scripting</h2>

        <p>
            XSS vulnerabilities are generally categorized into three main types: Reflected XSS,
            Stored XSS, and DOM-based XSS. Although they share the same fundamental security issue,
            they differ in how the malicious input reaches the victim's browser.
        </p>

        <h3>1. Reflected XSS</h3>

        <p>
            Reflected XSS occurs when an application receives untrusted input through an HTTP request
            and immediately includes that input in the server-generated response without properly
            encoding it.
        </p>

        <p>
            A common example would be a search functionality that displays the search term provided
            by the user. If the application reflects this value into the HTML response without proper
            output encoding, an attacker may construct a specially crafted URL that causes JavaScript
            to execute when another user visits it.
        </p>

        <p>
            The malicious input is not necessarily stored anywhere on the server. Instead, it is
            reflected directly in the response generated for the request.
        </p>

        <p>
            The typical attack scenario follows this sequence:
        </p>

        <ol>
            <li>The attacker identifies a vulnerable parameter that is reflected in the response.</li>
            <li>The attacker constructs a URL containing malicious input.</li>
            <li>The attacker convinces a victim to visit that URL.</li>
            <li>The application reflects the input into the response without proper encoding.</li>
            <li>The victim's browser interprets and executes the injected JavaScript.</li>
        </ol>

        <h3>2. Stored XSS</h3>

        <p>
            Stored XSS occurs when an application accepts malicious input and permanently or
            temporarily stores it somewhere, such as a database, before displaying it to other users
            without proper output encoding or sanitization.
        </p>

        <p>
            Consider a website with a comments section. Users can submit comments that are saved
            in the database and subsequently displayed to everyone visiting the page.
        </p>

        <p>
            If the application does not properly handle user-controlled content, an attacker could
            submit HTML containing JavaScript execution handlers instead of an ordinary comment.
            Whenever another user loads the affected page, the browser may interpret and execute
            the injected content.
        </p>

        <p>
            Unlike Reflected XSS, the attacker does not necessarily need to send a specially crafted
            URL to every victim. The malicious content is already stored in the application and can
            affect every user who accesses the vulnerable page.
        </p>

        <p>
            This makes Stored XSS particularly dangerous, especially in applications with large
            numbers of users or publicly accessible content.
        </p>

        <h3>3. DOM-based XSS</h3>

        <p>
            DOM-based XSS occurs when client-side JavaScript takes untrusted data from a source
            and passes it to a dangerous DOM operation, causing the browser to interpret that data
            as executable HTML or JavaScript.
        </p>

        <p>
            Unlike the previous examples, DOM-based XSS does not necessarily require the server
            to reflect malicious input into its HTTP response. The vulnerability can exist entirely
            within the client-side JavaScript code.
        </p>

        <p>
            Consider the following example:
        </p>

        <pre>
            <code>
                const input = window.location.hash.substring(1);

                document.getElementById("output").innerHTML = input;
            </code>
        </pre>

        <p>
            The application retrieves information from the URL fragment (the portion following #)
            and inserts it into the page using innerHTML. Because the input is controlled by the user,
            an attacker may be able to manipulate the URL fragment and introduce unintended HTML
            or executable content.
        </p>

        <p>
            The vulnerability exists because untrusted data flows from a source controlled by the user
            into a dangerous DOM sink without appropriate handling.
        </p>

        <p>
            Some common sources and sinks worth recognizing are:
        </p>

        <ul>
            <li><strong>Sources:</strong> window.location, document.URL, document.referrer and user-controlled input.</li>
            <li><strong>Sinks:</strong> innerHTML, outerHTML, document.write() and certain JavaScript execution functions.</li>
        </ul>

        <h2>Potential Impact of XSS</h2>

        <p>
            The impact of an XSS vulnerability depends on the context in which the injected JavaScript
            executes and the privileges of the affected user.
        </p>

        <p>
            Some potential consequences include:
        </p>

        <ul>
            <li><strong>Session compromise:</strong> Accessing sensitive information exposed to JavaScript, potentially including session-related data when cookies are not properly protected.</li>
            <li><strong>Account manipulation:</strong> Performing actions through the victim's authenticated session, subject to the application's permissions and security controls.</li>
            <li><strong>Phishing:</strong> Modifying legitimate website content to display fraudulent login forms or misleading information.</li>
            <li><strong>Content manipulation:</strong> Altering the appearance and functionality of a legitimate webpage.</li>
            <li><strong>Information disclosure:</strong> Accessing sensitive information available to the injected script within the page's security context.</li>
        </ul>

        <p>
            It is important to understand that XSS does not automatically grant access to the server,
            its database, or every browser credential. Its capabilities are constrained by the browser's
            security model, origin restrictions, cookie attributes, and other application defenses.
        </p>

        <h2>How to Prevent XSS</h2>

        <p>
            Preventing XSS requires ensuring that untrusted input is never unintentionally interpreted
            as executable content. There are several complementary techniques that developers should
            implement.
        </p>

        <h3>1. Use Safe DOM APIs</h3>

        <p>
            One of the simplest ways to prevent the vulnerability demonstrated earlier is to avoid
            using innerHTML when displaying plain user-provided text.
        </p>

        <p>
            Instead, developers should use textContent, which treats the supplied value as text rather
            than interpreting it as HTML.
        </p>

        <pre>
            <code>
                function secureJavascriptFunction() {
                    const input = document.getElementById("vulnerable-input").value;
                    const output = document.getElementById("xss-av");

                    output.textContent = "Your name is: " + input;
                }
            </code>
        </pre>

        <p>
            With this implementation, even if a user submits HTML or JavaScript, the browser displays
            it as ordinary text instead of interpreting it as executable markup.
        </p>

        <h3>2. Implement Context-Aware Output Encoding</h3>

        <p>
            When untrusted data needs to be included in HTML, it must be encoded appropriately for
            the context in which it is being inserted.
        </p>

        <p>
            For example, when displaying user input inside an HTML text context, characters such as
            less-than (&amp;lt;), greater-than (&amp;gt;), quotation marks, and ampersands should be
            encoded so that the browser does not interpret them as HTML syntax.
        </p>

        <p>
            It is important to understand that encoding requirements differ depending on whether
            the data is inserted into HTML text, an HTML attribute, a URL, CSS, or JavaScript.
            There is no single encoding function that is appropriate for every context.
        </p>

        <h3>3. Sanitize Untrusted HTML</h3>

        <p>
            Sometimes applications legitimately need to allow users to submit HTML, such as in
            comment editors, rich-text editors, or content management systems.
        </p>

        <p>
            In these situations, simply displaying everything as plain text may not be practical.
            Instead, developers should use a reputable HTML sanitization library, such as DOMPurify,
            configured to allow only the HTML elements and attributes required by the application.
        </p>

        <p>
            Sanitization should not be confused with input validation. Validation checks whether
            supplied data meets expected requirements, whereas sanitization removes or neutralizes
            content that could introduce unsafe markup.
        </p>

        <h3>4. Implement Content Security Policy (CSP)</h3>

        <p>
            Content Security Policy is an additional browser security mechanism that allows developers
            to define which sources of scripts and other resources are permitted to load and execute.
        </p>

        <p>
            A properly configured CSP can significantly reduce the impact of certain XSS vulnerabilities
            by restricting unauthorized script execution. For example, a policy can restrict scripts
            to trusted sources and use nonces or hashes to authorize specific inline scripts.
        </p>

        <p>
            However, CSP should be considered an additional layer of defense rather than a replacement
            for safe DOM manipulation, output encoding, or HTML sanitization.
        </p>

        <h2>Try it out:</h2>

        <p>
            This lab demonstrates a Cross-Site Scripting vulnerability through a deliberately
            vulnerable web application that inserts user-controlled input into the DOM using
            innerHTML.
        </p>

        <p>
            <strong>1. Identify the Vulnerable Input</strong>
        </p>

        <p>
            Locate the input field provided by the application. Under normal circumstances, this
            field is intended to receive a user's name and display it somewhere else on the page.
        </p>

        <p>
            Enter an ordinary value, such as <strong>Mark</strong>, and observe how the application
            displays it.
        </p>

        <p>
            This establishes the expected behavior before attempting to introduce HTML.
        </p>

        <p>
            <strong>2. Test for HTML Injection</strong>
        </p>

        <p>
            Replace the ordinary name with the following input:
        </p>

        <pre>
            <code>
                &lt;/p&gt;&lt;h1&gt;INJECTED HTML&lt;/h1&gt;&lt;p&gt;
            </code>
        </pre>

        <p>
            Submit the input and observe the resulting page. If the application is vulnerable,
            the browser should interpret the supplied HTML and introduce the heading into the
            document.
        </p>

        <p>
            This demonstrates that user-controlled input is being interpreted as HTML rather
            than displayed as plain text.
        </p>

        <p>
            <strong>3. Demonstrate JavaScript Execution</strong>
        </p>

        <p>
            Now replace the previous input with the following harmless proof-of-concept payload:
        </p>

        <pre>
            <code>
                &lt;img src=x onerror=alert(1)&gt;
            </code>
        </pre>

        <p>
            Submit the input and observe what happens. If the application is vulnerable and
            browser security policies permit the event handler to execute, a JavaScript alert
            displaying the value 1 should appear.
        </p>

        <p>
            This confirms that the application is not simply allowing HTML injection, but is
            also allowing attacker-controlled JavaScript execution in the context of the website.
        </p>

        <p>
            <strong>4. Understand the Impact</strong>
        </p>

        <p>
            Consider what would happen if the injected JavaScript were executed when another
            user visited the same page. Depending on the application's functionality and the
            affected user's privileges, an attacker could potentially manipulate the page,
            access information available to the script, or perform actions through the victim's
            authenticated session.
        </p>

        <p>
            This is why even a seemingly harmless input field can become a serious security risk
            when user-controlled data is handled incorrectly.
        </p>

        <p>
            <strong>5. Conclusion</strong>
        </p>

        <p>
            This lab demonstrates how Cross-Site Scripting vulnerabilities arise when applications
            insert untrusted user input into the DOM without properly handling it.
        </p>

        <p>
            By abusing unsafe DOM operations such as innerHTML, an attacker may be able to introduce
            unintended HTML elements and execute JavaScript in the context of the vulnerable website.
        </p>

        <p>
            The most important takeaway is that user-controlled data should never be blindly
            interpreted as executable content. Developers should prioritize safe DOM APIs,
            context-aware output encoding, and appropriate HTML sanitization, while using
            Content Security Policy as an additional defensive layer.
        </p>

        <p>
            The lab is intended for educational purposes and should be performed exclusively
            within the locally deployed testing environment.
        </p>

    </div>


</section>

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