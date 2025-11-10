@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Edit Post</h1>

    <div id="alert"></div>

    <form id="update-post-form" action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" value="{{ $post->title }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="5" required>{{ $post->content }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script>
document.querySelector('#update-post-form').addEventListener('submit', async function(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);
    const url = form.getAttribute('action');

    try {
        const response = await fetch(url, {
            method: 'POST', // Laravel needs POST for _method override
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'  // Add this!
            },
            body: formData
        });

        if (response.ok) {
            const data = await response.json();
            // Show success message
            document.getElementById('alert').innerHTML =
                `<div class="alert alert-success">${data.message}</div>`;
            
            // Optional: redirect after 2 seconds
            setTimeout(function() {
                window.location.href = '{{ route("posts.index") }}';
            }, 2000);
        } else {
            const errorData = await response.json();
            const errors = errorData.errors ? Object.values(errorData.errors).flat().join('<br>') : errorData.message;
            document.getElementById('alert').innerHTML =
                `<div class="alert alert-danger">${errors}</div>`;
        }

    } catch (error) {
        console.error('Error:', error);
        document.getElementById('alert').innerHTML =
            `<div class="alert alert-danger">Something went wrong. Check console for details.</div>`;
    }
});
</script>
@endsection