<?php require "home.html" ?>

<link rel="stylesheet" href="/css/labs.css">
<script src="/js/purify.min.js"></script>
<script src="/js/functions.js"></script>
<script src="/js/stored-xss.js"></script>
<script type="module" src="/components/realtime-posts.js"></script>
<script type="module" src="/components/realtime-dom.js"></script>
<script type="module" src="/components/vulnerable-input.js"></script>
<script type="module" src="/components/dynamic-navbar.js"></script>

<title>Stored XSS</title>

<dynamic-navbar></dynamic-navbar>

<section>
    <div class="example-container">

        <div class="input-panel">

            <div class="input-panel-top">
                <h1 class="panel-title">Stored XSS</h1>

                <vulnerable-input id="input-box"></vulnerable-input>
            </div>

            <div class="input-panel-bottom">
                <realtime-posts id="posts"></realtime-posts>

                <div id="more-info">
                    <div>
                        <a href="https://owasp.org/www-community/attacks/xss/">
                            More information
                        </a>
                    </div>

                    <div>
                        <a href="https://owasp.org/www-community/attacks/xss/">
                            More payloads
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <div class="vertical-separator"></div>

        <div class="realtime-panel">
            <h1 class="panel-title">Realtime DOM</h1>

            <realtime-dom></realtime-dom>
        </div>

    </div>
</section>

<script>
    const moreInfo = document.getElementById('more-info');
    const realtimePanel = document.querySelector('.realtime-panel');
    const inputBottom = document.querySelector('.input-panel-bottom');

    function moveLinks() {
        if (window.innerWidth <= 768) {
            realtimePanel.appendChild(moreInfo);
        } else {
            inputBottom.appendChild(moreInfo);
        }
    }

    window.addEventListener('load', moveLinks);
    window.addEventListener('resize', moveLinks);
</script>
