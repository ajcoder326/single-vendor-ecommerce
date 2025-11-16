@extends(BaseHelper::getAdminMasterLayoutTemplate())

@section('content')
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('hero-videos.update', $video->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">
                            <i class="fa fa-video"></i> Edit Hero Video
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Name (Internal) <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $video->name) }}" required>
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="published" {{ $video->status === 'published' ? 'selected' : '' }}>Published</option>
                                        <option value="draft" {{ $video->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="order">Order</label>
                                    <input type="number" name="order" id="order" class="form-control" value="{{ old('order', $video->order) }}">
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h5>Video Settings</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="video_type">Video Type <span class="text-danger">*</span></label>
                                    <select name="video_type" id="video_type" class="form-control" required onchange="toggleVideoFields()">
                                        <option value="upload" {{ $video->video_type === 'upload' ? 'selected' : '' }}>Upload Video</option>
                                        <option value="youtube" {{ $video->video_type === 'youtube' ? 'selected' : '' }}>YouTube</option>
                                        <option value="vimeo" {{ $video->video_type === 'vimeo' ? 'selected' : '' }}>Vimeo</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="form-group" id="video_url_field" style="display: {{ $video->video_type !== 'upload' ? 'block' : 'none' }};">
                                    <label for="video_url">Video URL</label>
                                    <input type="text" name="video_url" id="video_url" class="form-control" value="{{ old('video_url', $video->video_url) }}" placeholder="https://www.youtube.com/watch?v=... or https://vimeo.com/...">
                                </div>

                                <div class="form-group" id="video_file_field" style="display: {{ $video->video_type === 'upload' ? 'block' : 'none' }};">
                                    <label for="video_file">Video File</label>
                                    {!! Form::mediaFile('video_file', old('video_file', $video->video_file)) !!}
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="thumbnail_image">Thumbnail Image (Poster)</label>
                                    {!! Form::mediaImage('thumbnail_image', old('thumbnail_image', $video->thumbnail_image)) !!}
                                    <small class="text-muted d-block mt-2">Displayed before video loads</small>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="overlay_opacity">Overlay Opacity (%)</label>
                                    <input type="number" name="overlay_opacity" id="overlay_opacity" class="form-control" value="{{ old('overlay_opacity', $video->overlay_opacity) }}" min="0" max="100">
                                    <small class="text-muted">0 = transparent, 100 = black</small>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="text_color">Text Color</label>
                                    <input type="color" name="text_color" id="text_color" class="form-control" value="{{ old('text_color', $video->text_color) }}">
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h5>Content Overlay</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">Title</label>
                                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $video->title) }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="subtitle">Subtitle</label>
                                    <input type="text" name="subtitle" id="subtitle" class="form-control" value="{{ old('subtitle', $video->subtitle) }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $video->description) }}</textarea>
                        </div>

                        <h5>Call-to-Action Button</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="button_text">Button Text</label>
                                    <input type="text" name="button_text" id="button_text" class="form-control" value="{{ old('button_text', $video->button_text) }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="button_url">Button URL</label>
                                    <input type="text" name="button_url" id="button_url" class="form-control" value="{{ old('button_url', $video->button_url) }}">
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="button_target">Target</label>
                                    <select name="button_target" id="button_target" class="form-control">
                                        <option value="_self" {{ $video->button_target === '_self' ? 'selected' : '' }}>Same Tab</option>
                                        <option value="_blank" {{ $video->button_target === '_blank' ? 'selected' : '' }}>New Tab</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Update Hero Video
                        </button>
                        <a href="{{ route('hero-videos.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('footer')
<script>
function toggleVideoFields() {
    const videoType = document.getElementById('video_type').value;
    const urlField = document.getElementById('video_url_field');
    const fileField = document.getElementById('video_file_field');

    if (videoType === 'upload') {
        urlField.style.display = 'none';
        fileField.style.display = 'block';
    } else {
        urlField.style.display = 'block';
        fileField.style.display = 'none';
    }
}
</script>
@endpush
