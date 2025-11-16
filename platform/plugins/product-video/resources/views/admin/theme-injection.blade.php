@extends(BaseHelper::getAdminMasterLayoutTemplate())

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fas fa-puzzle-piece"></i> Product Video - Theme Integration
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle"></i> What is Theme Integration?</h5>
                        <p>
                            For the Product Video plugin to display videos on your product pages, it needs to inject code into your theme's product gallery template.
                        </p>
                        <p class="mb-0">
                            <strong>Click "Auto-Inject" below</strong> to automatically add the required code to all your themes. 
                            Backups will be created automatically.
                        </p>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Theme Name</th>
                                    <th>Gallery File</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($status as $themeName => $themeStatus)
                                    <tr>
                                        <td>
                                            <strong>{{ ucfirst($themeName) }}</strong>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                @if($themeStatus['file_exists'])
                                                    <i class="fas fa-file-code text-success"></i> File exists
                                                @else
                                                    <i class="fas fa-times-circle text-danger"></i> File not found
                                                @endif
                                            </small>
                                        </td>
                                        <td>
                                            @if($themeStatus['is_injected'])
                                                <span class="badge badge-success">
                                                    <i class="fas fa-check"></i> Integrated
                                                </span>
                                            @elseif($themeStatus['file_exists'])
                                                <span class="badge badge-warning">
                                                    <i class="fas fa-exclamation-triangle"></i> Not Integrated
                                                </span>
                                            @else
                                                <span class="badge badge-secondary">
                                                    <i class="fas fa-minus"></i> N/A
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($themeStatus['file_exists'] && !$themeStatus['is_injected'])
                                                <button class="btn btn-sm btn-primary" onclick="injectIntoTheme()">
                                                    <i class="fas fa-plus"></i> Inject
                                                </button>
                                            @elseif($themeStatus['is_injected'])
                                                <button class="btn btn-sm btn-danger" onclick="removeFromTheme()">
                                                    <i class="fas fa-trash"></i> Remove
                                                </button>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            No themes found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        <h5>Quick Actions</h5>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-primary" onclick="injectIntoTheme()">
                                <i class="fas fa-magic"></i> Auto-Inject to All Themes
                            </button>
                            <button type="button" class="btn btn-danger" onclick="removeFromTheme()">
                                <i class="fas fa-eraser"></i> Remove from All Themes
                            </button>
                            <button type="button" class="btn btn-info" onclick="checkStatus()">
                                <i class="fas fa-sync"></i> Refresh Status
                            </button>
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6><i class="fas fa-question-circle"></i> What does injection do?</h6>
                                <p class="mb-2">The injection adds this single line to your theme's product gallery file:</p>
                                <pre class="bg-dark text-light p-3 rounded"><code>@@include('plugins/product-video::frontend.product-videos')</code></pre>
                                <p class="mb-0">
                                    <small>
                                        <strong>Note:</strong> A backup file is automatically created before any changes are made. 
                                        You can always restore from the backup if needed.
                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .badge {
            font-size: 0.85rem;
            padding: 0.4rem 0.8rem;
        }
        pre {
            margin-bottom: 0;
        }
    </style>

    <script>
        function injectIntoTheme() {
            if (!confirm('This will inject video code into all theme files. Backups will be created automatically. Continue?')) {
                return;
            }

            showLoading();

            fetch('{{ route('product-videos.theme.inject') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.error === false) {
                    Botble.showSuccess(data.message || 'Injection successful!');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Botble.showError(data.message || 'Injection failed!');
                }
            })
            .catch(error => {
                hideLoading();
                Botble.showError('An error occurred: ' + error.message);
            });
        }

        function removeFromTheme() {
            if (!confirm('This will remove video code from all theme files. Backups will be created. Continue?')) {
                return;
            }

            showLoading();

            fetch('{{ route('product-videos.theme.remove') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.error === false) {
                    Botble.showSuccess(data.message || 'Removal successful!');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Botble.showError(data.message || 'Removal failed!');
                }
            })
            .catch(error => {
                hideLoading();
                Botble.showError('An error occurred: ' + error.message);
            });
        }

        function checkStatus() {
            location.reload();
        }

        function showLoading() {
            Botble.showButtonLoading();
        }

        function hideLoading() {
            Botble.hideButtonLoading();
        }
    </script>
@endsection
