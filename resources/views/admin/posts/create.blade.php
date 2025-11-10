@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Create Post (AJAX)</h1>

    <div id="alert"></div>

    <form id="createPostForm">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" id="content" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>

<script>
document.getElementById('createPostForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    try {
        const response = await fetch('{{ route("posts.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'  // Add this line - tells Laravel it's AJAX
            },
            body: formData
        });

        if (response.ok) {
            const data = await response.json();
            document.getElementById('alert').innerHTML =
                `<div class="alert alert-success">${data.message}</div>`;
            form.reset();
        } else {
            const errorData = await response.json();
            const errors = errorData.errors ? Object.values(errorData.errors).flat().join('<br>') : errorData.message;
            document.getElementById('alert').innerHTML =
                `<div class="alert alert-danger">${errors}</div>`;
        }

    } catch (err) {
        console.error(err);
        document.getElementById('alert').innerHTML =
            `<div class="alert alert-danger">Something went wrong. Check console for details.</div>`;
    }
});
</script>
@endsection
