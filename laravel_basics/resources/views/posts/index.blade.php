@extends('layouts.portfolio')

@section('title', 'My Blog | Portfolio CMS')

@section('content')
<style>
body { background:#f4f5fb; font-family:Inter,Arial,sans-serif; color:#20243a; }
.blog-wrap { max-width:1150px; margin:30px auto; padding:20px; }
.hero { background:linear-gradient(120deg,#171b45,#5145bd,#9874ed); color:white; padding:55px 45px; border-radius:24px; margin-bottom:35px; box-shadow:0 15px 35px #29245b25; }
.hero small { color:#d7d0ff; letter-spacing:3px; text-transform:uppercase; font-weight:bold; }
.hero h1 { font-size:42px; margin:15px 0; color:white; }
.hero p { color:#e5e2ff; font-size:16px; }
.btn { display:inline-block; text-decoration:none; padding:12px 20px; border-radius:10px; font-weight:bold; border:0; cursor:pointer; }
.btn-main { background:white; color:#40349e; margin-top:18px; }
.section-head { display:flex; justify-content:space-between; align-items:center; margin:25px 0; }
.section-head h2 { font-size:25px; margin:0; }
.count { background:#e9e6ff; color:#5145bd; padding:10px 16px; border-radius:30px; font-weight:bold; }
.post-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:22px; }
.post-card { background:white; border:1px solid #ececf4; border-radius:18px; padding:25px; box-shadow:0 5px 20px #25254a0b; transition:.2s; }
.post-card:hover { transform:translateY(-5px); box-shadow:0 12px 28px #25254a18; }
.post-icon { width:45px; height:45px; display:grid; place-items:center; background:#eeebff; color:#594bc1; border-radius:13px; font-size:22px; font-weight:bold; }
.post-card h3 { font-size:20px; margin:18px 0 10px; }
.post-card p { color:#74788d; line-height:1.7; min-height:48px; }
.actions { display:flex; gap:9px; border-top:1px solid #eeeef4; padding-top:18px; margin-top:18px; flex-wrap:wrap; }
.view { background:#5145bd; color:white; }
.edit { background:#fff2d9; color:#986000; }
.delete { background:#ffe9eb; color:#c33d50; }
.success { background:#e2f8eb; color:#187344; padding:14px; border-radius:10px; margin-bottom:20px; }
.empty { background:white; padding:45px; text-align:center; border-radius:18px; grid-column:1/-1; }
@media(max-width:600px) { .hero {padding:30px 22px;} .hero h1 {font-size:30px;} .section-head {align-items:flex-start; gap:12px;} }
</style>

<div class="blog-wrap">
    <section class="hero">
        <small>PERSONAL BLOG & PORTFOLIO</small>
        <h1>Ideas. Stories. Creativity.</h1>
        <p>Welcome to your creative space. Publish your thoughts, manage your stories and showcase your work.</p>
        <a class="btn btn-main" href="{{ route('posts.create') }}">+ Create New Post</a>
    </section>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="section-head">
        <div>
            <h2>Latest Stories</h2>
            <p style="color:#85889b;margin-top:6px">Your published posts, all in one place.</p>
        </div>
        <span class="count">{{ $posts->total() }} Posts</span>
    </div>

    <div class="post-grid">
        @forelse($posts as $post)
            <article class="post-card">
                <div class="post-icon">{{ strtoupper(substr($post->title,0,1)) }}</div>
                <h3>{{ $post->title }}</h3>
                <p>{{ \Illuminate\Support\Str::limit($post->description,120) }}</p>
                <div class="actions">
                    <a class="btn view" href="{{ route('posts.show',$post) }}">View</a>
                    <a class="btn edit" href="{{ route('posts.edit',$post) }}">Edit</a>
                    <form action="{{ route('posts.destroy',$post) }}" method="POST" onsubmit="return confirm('Delete this post?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn delete" type="submit">Delete</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty">
                <h2>No posts yet</h2>
                <p>Create your first story to get started.</p>
                <a class="btn view" href="{{ route('posts.create') }}">Create Post</a>
            </div>
        @endforelse
    </div>

    <div style="margin-top:25px">{{ $posts->links() }}</div>
</div>
@endsection
