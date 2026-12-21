
const API_URL = 'http://127.0.0.1:8000/api';

// Login and save API token
export async function login(email, password) {
    const response = await fetch(`${API_URL}/login`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ email, password })
    });

    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.message || 'Login failed');
    }

    localStorage.setItem('api_token', data.token);

    return data;
}

// Get all posts
export async function getPosts() {
    const token = localStorage.getItem('api_token');

    if (!token) {
        throw new Error('Please login to access posts.');
    }

    const response = await fetch(`${API_URL}/posts`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'Authorization': `Bearer ${token}`
        }
    });

    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.message || 'Failed to load posts');
    }

    return result;
}

// Create a post
export async function createPost(title, description) {
    const response = await fetch(`${API_URL}/posts`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'Authorization': `Bearer ${localStorage.getItem('api_token')}`
        },
        body: JSON.stringify({ title, description })
    });

    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.message || 'Failed to create post');
    }

    return data;
}

// Update a post
export async function updatePost(id, title, description) {
    const response = await fetch(`${API_URL}/posts/${id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'Authorization': `Bearer ${localStorage.getItem('api_token')}`
        },
        body: JSON.stringify({ title, description })
    });

    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.message || 'Failed to update post');
    }

    return data;
}

// Delete a post
export async function deletePost(id) {
    const response = await fetch(`${API_URL}/posts/${id}`, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json',
            'Authorization': `Bearer ${localStorage.getItem('api_token')}`
        }
    });

    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.message || 'Failed to delete post');
    }

    return data;
}
