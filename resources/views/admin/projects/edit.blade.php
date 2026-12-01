@extends('admin.template')
@section('title', 'Edit Project')
@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-4">Edit Project</h5>

                <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    @include('admin.projects._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection