@extends(BaseHelper::getAdminMasterLayoutTemplate())

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fa fa-video"></i> Hero Videos
                    </h4>
                    <div class="card-tools">
                        <a href="{{ route('hero-videos.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Create New
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($videos->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th width="50">Order</th>
                                        <th>Name</th>
                                        <th>Title</th>
                                        <th>Video Type</th>
                                        <th>Status</th>
                                        <th width="150">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($videos as $video)
                                        <tr>
                                            <td>{{ $video->order }}</td>
                                            <td>{{ $video->name }}</td>
                                            <td>{{ $video->title }}</td>
                                            <td>
                                                <span class="badge badge-info">{{ strtoupper($video->video_type) }}</span>
                                            </td>
                                            <td>
                                                @if($video->status === 'published')
                                                    <span class="badge badge-success">Published</span>
                                                @else
                                                    <span class="badge badge-secondary">Draft</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('hero-videos.edit', $video->id) }}" class="btn btn-sm btn-primary">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                <form action="{{ route('hero-videos.destroy', $video->id) }}" method="POST" style="display: inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            No hero videos found. <a href="{{ route('hero-videos.create') }}">Create your first hero video</a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5><i class="fa fa-code"></i> How to Use</h5>
                </div>
                <div class="card-body">
                    <p>Use this shortcode to display hero videos anywhere:</p>
                    <pre class="bg-dark text-light p-3 rounded"><code>[hero-video height="100vh" autoplay="true"][/hero-video]</code></pre>
                    <p class="mb-0"><small><strong>Note:</strong> You can adjust the height parameter (e.g., 500px, 80vh, etc.)</small></p>
                </div>
            </div>
        </div>
    </div>
@endsection
