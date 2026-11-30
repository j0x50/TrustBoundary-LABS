class RealtimePosts extends HTMLElement {
    constructor() {
        super();
        this.posts = [];
    }

    async retrievePosts() {
        const response = await fetch("/index.php?action=print_posts", {
            method: "POST"
        });

        const data = await response.json();

        this.posts = data;
    }

    async removePost(postId) {
        await fetch(`/index.php?action=remove_post&post_id=${postId}`, {
            method: 'POST'
        });

        this.render();
    }

    async addPost(params) {
        await fetch("/index.php?action=add_post", {
            method: "POST",
            body: params
        });

        this.render();
    }

    renderPosts() {
        this.innerHTML = "";

        let postsHTML = '';

        for (let post of this.posts) {
            console.log(post);

            const newElement = `
            <div class="post">
                <div id="post-top">
                    <h3>Post number: ${post['post_id']}</h3>
                    <p>${post['create_time']}</p>
                    <p id="post-body">${post['body']}</p>
                </div>
                <div id="post-bot">
                    <button data-post-id="${post['post_id']}">Remove</button>
                </div>
            </div>
            `;

            postsHTML += `${newElement}\n`;
        }

        this.innerHTML = postsHTML;

        this.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const postId = e.target.dataset.postId;
                this.removePost(postId);
            });
        });
    }

    async connectedCallback() {
        this.render();
    }

    async render() {
        await this.retrievePosts();
        this.renderPosts();
        printDom();
    }
}

customElements.define('realtime-posts', RealtimePosts);