<!DOCTYPE html>
<html>
<head>
    <title>Upload Diagnostic Test</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .test-box { background: #f5f5f5; padding: 20px; margin: 20px 0; border-radius: 8px; }
        .success { color: #22c55e; font-weight: bold; }
        .error { color: #ef4444; font-weight: bold; }
        .info { color: #3b82f6; }
        pre { background: #1e293b; color: #fff; padding: 15px; border-radius: 6px; overflow-x: auto; }
        button { background: #3b82f6; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
        button:hover { background: #2563eb; }
        input[type="file"] { margin: 10px 0; }
    </style>
</head>
<body>
    <h1>🔧 Upload Diagnostic Test</h1>
    <p>This page helps diagnose file upload issues in your Laravel application.</p>

    @if(session('result'))
        <div class="test-box">
            <h2>Test Results:</h2>
            <pre>{{ print_r(session('result'), true) }}</pre>
        </div>
    @endif

    <div class="test-box">
        <h2>System Information</h2>
        <ul>
            <li><strong>PHP Version:</strong> {{ PHP_VERSION }}</li>
            <li><strong>Laravel Version:</strong> {{ app()->version() }}</li>
            <li><strong>upload_max_filesize:</strong> {{ ini_get('upload_max_filesize') }}</li>
            <li><strong>post_max_size:</strong> {{ ini_get('post_max_size') }}</li>
            <li><strong>max_file_uploads:</strong> {{ ini_get('max_file_uploads') }}</li>
            <li><strong>file_uploads:</strong> {{ ini_get('file_uploads') ? 'Enabled' : 'Disabled' }}</li>
            <li><strong>upload_tmp_dir:</strong> {{ ini_get('upload_tmp_dir') ?: 'Default System Temp' }}</li>
            <li><strong>memory_limit:</strong> {{ ini_get('memory_limit') }}</li>
        </ul>
    </div>

    <div class="test-box">
        <h2>Directory Permissions</h2>
        <ul>
            <li>
                <strong>public/uploads/Setting:</strong> 
                @if(is_dir(public_path('uploads/Setting')))
                    <span class="success">✓ Exists</span>
                    @if(is_writable(public_path('uploads/Setting')))
                        <span class="success">✓ Writable</span>
                    @else
                        <span class="error">✗ NOT Writable</span>
                    @endif
                @else
                    <span class="error">✗ Does NOT exist</span>
                @endif
            </li>
            <li>
                <strong>storage/app/public/profile_photos:</strong>
                @if(is_dir(storage_path('app/public/profile_photos')))
                    <span class="success">✓ Exists</span>
                    @if(is_writable(storage_path('app/public/profile_photos')))
                        <span class="success">✓ Writable</span>
                    @else
                        <span class="error">✗ NOT Writable</span>
                    @endif
                @else
                    <span class="error">✗ Does NOT exist</span>
                @endif
            </li>
            <li>
                <strong>public/storage symlink:</strong>
                @if(is_link(public_path('storage')))
                    <span class="success">✓ Symlink exists</span>
                @elseif(is_dir(public_path('storage')))
                    <span class="info">Directory exists (not symlink)</span>
                @else
                    <span class="error">✗ Does NOT exist</span>
                @endif
            </li>
        </ul>
    </div>

    <div class="test-box">
        <h2>Test File Upload</h2>
        <form action="{{ route('super_admin.test.upload.process') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <p>Upload a test image to check if the system can handle uploads:</p>
            <input type="file" name="test_file" accept="image/*" required>
            <br><br>
            <button type="submit">Run Upload Test</button>
        </form>
    </div>

    <div class="test-box">
        <a href="{{ route('super_admin.dashboard') }}" style="color: #3b82f6; text-decoration: none;">← Back to Dashboard</a>
    </div>
</body>
</html>
