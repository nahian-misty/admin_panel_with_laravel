@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>All Posts</h1>
    <a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">Create Post</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Content</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
                <tr data-post-id="{{ $post->id }}">
                    <td>{{ $post->title }}</td>
                    <td>{{ Str::limit($post->content, 50) }}</td>
                    <td>
                        <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning btn-sm">Edit</a>
                        <button class="btn btn-danger btn-sm delete-post" data-id="{{ $post->id }}">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
// Move script OUTSIDE the loop - runs once for all buttons
document.querySelectorAll('.delete-post').forEach(button => {
    button.addEventListener('click', async () => {
        if (!confirm('Delete this post?')) return;

        const id = button.getAttribute('data-id');

        try {
            const response = await fetch(`/admin/posts/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'  // Add this!
                }
            });

            if (response.ok) {
                const data = await response.json();
                // Remove the row
                button.closest('tr').remove();
                // Optional: show success message
                alert(data.message || 'Post deleted successfully!');
            } else {
                alert('Failed to delete post.');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Something went wrong.');
        }
    });
});
</script>
@endsection