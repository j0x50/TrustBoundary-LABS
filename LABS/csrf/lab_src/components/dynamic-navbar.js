class DynamicNavBar extends HTMLElement {
    constructor() {
        super();
        this.attachShadow({ mode: 'open' });
        this.pages = {};
        this.collapsed = true;
        this.hamburger = '';
        this.hiddenMenu = '';
        this.normalMenu = '';
    }

    attachEventListeners() {
        window.addEventListener('resize', () => {
            if (window.innerWidth < 1280) {
                this.hamburger.style.display = 'flex';
                this.normalMenu.style.display = 'none';

            } else {
                this.normalMenu.style.display = 'flex';
                this.hamburger.style.display = 'none';
                this.hiddenMenu.style.display = 'none';
                this.collapsed = true;
            }
        });
        
        this.hamburger.addEventListener('click', () => {
            this.collapsed = !this.collapsed;
            this.hiddenMenu.style.display = this.collapsed ? 'none' : 'flex';
        });
    }

    async loadPages() {
        try {
            const response = await fetch('../mvc/models/navbar-links.php');

            if (!response.ok) {
                throw new Error('Failed to fetch navbar links');
            }

            this.pages = await response.json();

            this.render();

        } catch (error) {
            console.error('Error loading navbar pages:', error);
        }
    }

    async connectedCallback() {
        let hamburgerEnabled = Boolean();

        if (window.innerWidth < 1280) {
            hamburgerEnabled = true;
        } else {console.log('H Enabled !');
            hamburgerEnabled = false;
        }

        this.loadPages();
        this.render(hamburgerEnabled);
        this.hamburger = this.shadowRoot.getElementById('hamburger');
        this.hiddenMenu = this.shadowRoot.getElementById('hidden-menu');
        this.normalMenu = this.shadowRoot.getElementById('normal-menu');
        this.attachEventListeners();
    }

    render(hamburgerEnabled) {
        let headerLinks = ``;

        Object.entries(this.pages).forEach(([title, url]) => {
            headerLinks += `<a href="${url}">${title}</a>\n`;
        });

        this.shadowRoot.innerHTML = `
        <style>
        header {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;

            flex: 1;
            height: var(--header-height);
            margin: 0;
            padding: 0 5vw;

            background-color: var(--color-secondary);
        } 

        .header-right {
            display: inherit;
            gap: 2.5vw;

            margin: 0;
            padding: 0;
        } 

        header h1 {
            margin: 0;
            padding: 0;

            color: var(--color-cream);
        } 

        header a {
            margin: 0;
            padding: 0;

            text-decoration: none;
            color: var(--color-cream);
        }

        #hamburger {
            display: ${hamburgerEnabled ? 'flex' : 'none'};
            flex-direction: column;
            gap: 0.5em;
        }

        #hamburger div {
            width: 2em;
            height: 0.25em;
            background-color: var(--color-white);
        }

        #normal-menu {
            display: ${hamburgerEnabled ? 'none' : 'flex'};
            flex-direction: row;
            gap: 3em;
        }

        #hidden-menu {
            display: ${this.collapsed ? 'none' : 'flex'};
            flex-direction: column;
            position: fixed;
            right: 0;
            gap: 1em;

            flex: 1;
            width: fit-content;
            padding: 1em;

            background-color: var(--color-white);
        } 

        #hidden-menu a {
            text-decoration: none;
            color: black;
        
        }
        </style>

        <header>
            <div class="header-left">
                <a href="/index">
                    <h1>TrustBoundary-CSRF</h1>
                </a>
            </div>
            <nav class="header-right">
                <div id='hamburger'>
                    <div></div>
                    <div></div>
                    <div></div>
                </div>
                <div id='normal-menu'>
                    ${headerLinks}
                </div>
            </nav>
        </header>
        <div id='hidden-menu'>
            ${headerLinks}
        </div>
        `;
    }
}
customElements.define('dynamic-navbar', DynamicNavBar);