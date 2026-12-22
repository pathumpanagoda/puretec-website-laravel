@php
  $currentDownloadType = 'none';
  if (isset($service)) {
    if (filled($service->downloadFile)) {
      $currentDownloadType = 'file';
    } elseif (filled($service->downloadUrl)) {
      $currentDownloadType = 'url';
    }
  }
@endphp

<div class="admin-form-field">
  <label class="input-label">Application Download (Optional)</label>

  <div class="admin-download-tabs" role="radiogroup" aria-label="Download Type">
    <label class="admin-download-tab {{ $currentDownloadType === 'none' ? 'active' : '' }}">
      <input type="radio" name="download_type" value="none" {{ $currentDownloadType === 'none' ? 'checked' : '' }}>
      <i class="fas fa-ban"></i>
      <span>No Download</span>
    </label>
    <label class="admin-download-tab {{ $currentDownloadType === 'file' ? 'active' : '' }}">
      <input type="radio" name="download_type" value="file" {{ $currentDownloadType === 'file' ? 'checked' : '' }}>
      <i class="fas fa-file-arrow-up"></i>
      <span>Upload App (.exe)</span>
    </label>
    <label class="admin-download-tab {{ $currentDownloadType === 'url' ? 'active' : '' }}">
      <input type="radio" name="download_type" value="url" {{ $currentDownloadType === 'url' ? 'checked' : '' }}>
      <i class="fas fa-link"></i>
      <span>Download Link</span>
    </label>
  </div>

  <!-- Upload .exe File Panel -->
  <div id="download-panel-file" class="admin-download-panel" style="display: {{ $currentDownloadType === 'file' ? 'block' : 'none' }};">
    @if(isset($service) && filled($service->downloadFile))
      <div class="admin-file-chip" id="existing-app-chip">
        <div class="admin-file-chip-info">
          <i class="fas fa-desktop" style="color: var(--accent-gold);"></i>
          <div>
            <div class="admin-file-chip-name">{{ $service->downloadFileName ?: basename($service->downloadFile) }}</div>
            <div class="admin-file-chip-meta">Currently uploaded file (leave empty below to keep)</div>
          </div>
        </div>
        <a href="{{ route('free-services.download', $service->id) }}" class="btn btn-ghost" style="padding: 6px 12px; font-size: 0.78rem;">
          <i class="fas fa-download"></i> Test
        </a>
      </div>
    @endif

    <div class="admin-upload-area" id="app-upload-trigger" style="padding: var(--space-xl);">
      <i class="fas fa-file-code" style="font-size: 2rem; color: var(--accent-gold); opacity: 0.85; margin-bottom: 10px;"></i>
      <p style="color: var(--text-primary); font-weight: 600; margin-bottom: 4px;">
        Click to select application file
      </p>
      <p style="font-size: 0.8rem; color: var(--text-tertiary);">
        Supports .exe, .msi, or .zip (Max {{ round(config('puretec.uploads.app_max_size_kb') / 1024) }} MB)
      </p>
    </div>
    <input type="file" id="app-file-input" name="app_file" accept=".exe,.msi,.zip" style="display: none;">

    <div class="admin-file-chip" id="selected-app-chip" style="display: none; margin-top: 12px;">
      <div class="admin-file-chip-info">
        <i class="fas fa-file-circle-check" style="color: #4ade80;"></i>
        <div>
          <div class="admin-file-chip-name" id="selected-app-name"></div>
          <div class="admin-file-chip-meta" id="selected-app-size"></div>
        </div>
      </div>
      <button type="button" class="admin-delete-btn" id="clear-app-file-btn">Remove</button>
    </div>
  </div>

  <!-- External Download URL Panel -->
  <div id="download-panel-url" class="admin-download-panel" style="display: {{ $currentDownloadType === 'url' ? 'block' : 'none' }};">
    <input
      type="url"
      name="downloadUrl"
      id="download-url-input"
      class="input-field"
      value="{{ isset($service) ? $service->downloadUrl : '' }}"
      placeholder="https://example.com/downloads/app-setup.exe"
    >
    <p style="font-size: 0.78rem; color: var(--text-tertiary); margin-top: 8px;">
      Enter a direct download URL, Google Drive link, or GitHub Releases link.
    </p>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const tabs = document.querySelectorAll('.admin-download-tab');
  const radios = document.querySelectorAll('input[name="download_type"]');
  const filePanel = document.getElementById('download-panel-file');
  const urlPanel = document.getElementById('download-panel-url');
  const appUploadTrigger = document.getElementById('app-upload-trigger');
  const appFileInput = document.getElementById('app-file-input');
  const selectedAppChip = document.getElementById('selected-app-chip');
  const selectedAppName = document.getElementById('selected-app-name');
  const selectedAppSize = document.getElementById('selected-app-size');
  const clearAppFileBtn = document.getElementById('clear-app-file-btn');

  let selectedAppFile = null;
  window.getSelectedAppFile = () => selectedAppFile;

  function formatFileSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
  }

  function syncDownloadMode(mode) {
    tabs.forEach(tab => {
      const input = tab.querySelector('input[type="radio"]');
      tab.classList.toggle('active', input.value === mode);
    });
    filePanel.style.display = mode === 'file' ? 'block' : 'none';
    urlPanel.style.display = mode === 'url' ? 'block' : 'none';
  }

  radios.forEach(radio => {
    radio.addEventListener('change', () => syncDownloadMode(radio.value));
  });

  appUploadTrigger.addEventListener('click', () => appFileInput.click());

  appFileInput.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (!file) return;
    selectedAppFile = file;
    selectedAppName.textContent = file.name;
    selectedAppSize.textContent = formatFileSize(file.size);
    selectedAppChip.style.display = 'flex';
    appFileInput.value = '';
  });

  clearAppFileBtn.addEventListener('click', () => {
    selectedAppFile = null;
    selectedAppChip.style.display = 'none';
    selectedAppName.textContent = '';
    selectedAppSize.textContent = '';
  });
});
</script>
@endpush
