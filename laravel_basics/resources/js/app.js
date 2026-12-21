import Alpine from 'alpinejs';
import { getPosts, login, createPost } from './api.js';

window.Alpine = Alpine;
window.getPosts = getPosts;
window.apiLogin = login;
window.createPost = createPost;

Alpine.start();