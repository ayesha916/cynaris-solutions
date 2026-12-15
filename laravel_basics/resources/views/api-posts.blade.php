
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laravel REST API Integration
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h1 class="text-2xl font-bold mb-4">API Login</h1>

                <form id="loginForm" class="space-y-3">
                    <input type="email" id="email" placeholder="Email"
                        required class="border p-2 w-full rounded">

                    <input type="password" id="password" placeholder="Password"
                        required class="border p-2 w-full rounded">

                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded">
                        Login to API
                    </button>
                </form>

                <p id="message" class="mt-3"></p>

                <hr class="my-6">

                <h2 class="text-xl font-bold mb-3">Create New Post</h2>

                <form id="createPostForm" class="space-y-3">
                    <input type="text" id="postTitle"
                        placeholder="Enter post title" required
                        class="border p-2 w-full rounded">

                    <textarea id="postDescription"
                        placeholder="Enter post description" required
                        class="border p-2 w-full rounded"></textarea>

                    <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded">
                        Create Post
                    </button>
                </form>

                <p id="createMessage" class="mt-3"></p>

                <hr class="my-6">

                <h2 class="text-xl font-bold mb-3">All Posts</h2>

                <button id="loadPosts"
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                    Load Posts
                </button>

                <div id="postsContainer" class="mt-4">
                    Please login first.
                </div>

            </div>
        </div>
    </div>

    <script>
        const loginForm = document.getElementById('loginForm');
        const message = document.getElementById('message');
        const container = document.getElementById('postsContainer');

        loginForm.addEventListener('submit', async function(event) {
            event.preventDefault();

            try {
                await window.apiLogin(
                    document.getElementById('email').value,
                    document.getElementById('password').value
                );

                message.textContent = 'API login successful!';
                message.className = 'mt-3 text-green-600';

            } catch (error) {
                message.textContent = error.message;
                message.className = 'mt-3 text-red-600';
            }
        });

        async function loadPosts() {
            try {
                const posts = await window.getPosts();
                container.innerHTML = '';

                posts.data.forEach(post => {
                    const item = document.createElement('div');
                    item.className = 'border p-3 mb-3 rounded';

                    const title = document.createElement('h3');
                    title.textContent = post.title;

                    const description = document.createElement('p');
                    description.textContent = post.description;

                    item.append(title, description);
                    container.appendChild(item);
                });

                if (posts.data.length === 0) {
                    container.textContent = 'No posts available.';
                }
            } catch (error) {
                container.textContent = 'Error loading posts: ' + error.message;
            }
        }

        document.getElementById('loadPosts').addEventListener('click', loadPosts);

        document.getElementById('createPostForm').addEventListener('submit', async function(event) {
            event.preventDefault();

            const createMessage = document.getElementById('createMessage');

            try {
                await window.createPost(
                    document.getElementById('postTitle').value,
                    document.getElementById('postDescription').value
                );

                createMessage.textContent = 'Post created successfully!';
                createMessage.className = 'mt-3 text-green-600';

                this.reset();
                await loadPosts();

            } catch (error) {
                createMessage.textContent = error.message;
                createMessage.className = 'mt-3 text-red-600';
            }
        });
    </script>
</x-app-layout>
