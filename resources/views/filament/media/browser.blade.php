@php
    $total = $assets->total();
    $from = $total === 0 ? 0 : (($assets->currentPage() - 1) * $assets->perPage()) + 1;
    $to = $total === 0 ? 0 : $from + $assets->count() - 1;
    $last = max(1, $assets->lastPage());
    $acceptTypes = 'image/jpeg,image/png,image/gif,image/webp,application/pdf';
@endphp

<div class="ml-library">
    <style>
        .ml-library {
            display: grid;
            grid-template-columns: minmax(0, 1fr) min(360px, 32vw);
            gap: 1.25rem;
            align-items: start;
        }
        .ml-card, .ml-details {
            background: #fff;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }
        .ml-filters {
            padding: 1rem 1rem 0.75rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
        }
        .ml-filters-row {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 0.65rem 0.75rem;
            align-items: end;
        }
        .ml-filter-field { display: flex; flex-direction: column; gap: 0.25rem; min-width: 0; }
        .ml-filter-field.is-wide { grid-column: span 2; }
        @media (min-width: 720px) {
            .ml-filter-field.is-wide { grid-column: span 2; min-width: 200px; }
        }
        .ml-filter-label {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
        }
        .ml-filters input, .ml-filters select, .ml-details-panel input[type="file"] {
            border: 1px solid #d6d3d1;
            border-radius: 0.5rem;
            padding: 0.5rem 0.65rem;
            font-size: 0.875rem;
            background: #fff;
            color: #0f172a;
            width: 100%;
            min-height: 2.25rem;
        }
        .ml-filters input:focus, .ml-filters select:focus, .ml-details-panel input[type="file"]:focus {
            outline: 2px solid rgba(22, 163, 74, 0.35);
            outline-offset: 0;
            border-color: #16a34a;
        }
        .ml-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(148px, 1fr));
            gap: 0.85rem;
            padding: 1rem;
        }
        .ml-tile {
            text-align: left;
            border: 1px solid transparent;
            background: transparent;
            border-radius: 0.65rem;
            padding: 0.35rem;
            cursor: pointer;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .ml-tile:hover { background: #f8fafc; }
        .ml-tile.is-selected {
            border-color: #16a34a;
            box-shadow: 0 0 0 1px #16a34a;
            background: #f0fdf4;
        }
        .ml-thumb {
            position: relative;
            aspect-ratio: 1;
            border-radius: 0.5rem;
            overflow: hidden;
            background: #f1f5f9;
            display: grid;
            place-items: center;
            border: 1px solid rgba(15, 23, 42, 0.06);
        }
        .ml-thumb img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 0.25rem;
        }
        .ml-ext { font-size: 0.8rem; font-weight: 700; color: #64748b; }
        .ml-check {
            position: absolute;
            top: 0.35rem;
            right: 0.35rem;
            width: 1.2rem;
            height: 1.2rem;
            border-radius: 999px;
            background: #16a34a;
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 0.7rem;
            box-shadow: 0 1px 2px rgba(0,0,0,0.15);
        }
        .ml-name {
            margin: 0.45rem 0 0;
            font-size: 0.78rem;
            font-weight: 600;
            color: #0f172a;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .ml-meta {
            display: flex;
            justify-content: space-between;
            gap: 0.5rem;
            color: #64748b;
            font-size: 0.72rem;
            margin-top: 0.15rem;
        }
        .ml-footer {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
            justify-content: space-between;
            padding: 0.85rem 1rem 1rem;
            border-top: 1px solid rgba(15, 23, 42, 0.06);
            color: #64748b;
            font-size: 0.8rem;
        }
        .ml-footer select { border: 1px solid #d6d3d1; border-radius: 0.5rem; padding: 0.35rem 0.5rem; }
        .ml-pages { display: flex; gap: 0.35rem; align-items: center; flex-wrap: wrap; }
        .ml-pages button, .ml-use, .ml-danger, .ml-quiet, .ml-primary {
            border: 0;
            border-radius: 0.5rem;
            padding: 0.45rem 0.75rem;
            cursor: pointer;
            font-size: 0.8125rem;
            font-weight: 500;
        }
        .ml-pages button { background: #f8fafc; color: #0f172a; border: 1px solid #e2e8f0; }
        .ml-pages button:disabled { opacity: 0.45; cursor: not-allowed; }
        .ml-pages button.is-current { background: #16a34a; color: #fff; border-color: #16a34a; }
        .ml-details {
            padding: 0;
            position: sticky;
            top: 4.5rem;
            max-height: calc(100vh - 6rem);
            overflow-y: auto;
        }
        .ml-details-header {
            padding: 1rem 1rem 0.75rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
        }
        .ml-details-header h3 {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 600;
            color: #0f172a;
        }
        .ml-details-panel { padding: 1rem; }
        .ml-section { margin-bottom: 1rem; }
        .ml-section:last-child { margin-bottom: 0; }
        .ml-section-title {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin: 0 0 0.5rem;
        }
        .ml-preview {
            border-radius: 0.5rem;
            overflow: hidden;
            background: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.08);
            min-height: 120px;
            display: grid;
            place-items: center;
        }
        .ml-preview img {
            width: 100%;
            max-height: min(420px, 50vh);
            object-fit: contain;
            background: #fff;
        }
        .ml-k { color: #64748b; font-size: 0.72rem; margin: 0.5rem 0 0.15rem; font-weight: 500; }
        .ml-v { font-size: 0.85rem; word-break: break-word; color: #0f172a; margin: 0; }
        .ml-v a { color: #2e2e80; text-decoration: underline; text-underline-offset: 2px; }
        .ml-url-wrap {
            display: flex;
            gap: 0.35rem;
            align-items: flex-start;
            flex-wrap: wrap;
        }
        .ml-url-wrap .ml-v { flex: 1; font-size: 0.78rem; color: #475569; }
        .ml-copy {
            flex-shrink: 0;
            background: #f1f5f9;
            color: #0f172a;
            border: 1px solid #e2e8f0;
            border-radius: 0.4rem;
            padding: 0.25rem 0.5rem;
            font-size: 0.72rem;
            cursor: pointer;
        }
        .ml-copy:hover { background: #e2e8f0; }
        .ml-warn { color: #b45309; font-size: 0.78rem; margin-left: 0.35rem; }
        .ml-error { color: #be123c; font-size: 0.8rem; margin-top: 0.35rem; }
        .ml-muted { color: #64748b; font-size: 0.8rem; }
        .ml-use { background: #16a34a; color: #fff; width: 100%; }
        .ml-danger { background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; width: 100%; margin-top: 0.5rem; }
        .ml-danger:hover { background: #ffe4e6; }
        .ml-quiet { background: #f1f5f9; color: #0f172a; border: 1px solid #e2e8f0; }
        .ml-quiet:hover:not(:disabled) { background: #e2e8f0; }
        .ml-quiet:disabled { opacity: 0.5; cursor: not-allowed; }
        .ml-primary { background: #16a34a; color: #fff; }
        .ml-primary:hover:not(:disabled) { background: #15803d; }
        .ml-primary:disabled { opacity: 0.5; cursor: not-allowed; }
        .ml-actions { display: flex; flex-direction: column; gap: 0.5rem; }
        .ml-actions-row { display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap; }
        .ml-empty { padding: 2rem 1rem; color: #64748b; text-align: center; font-size: 0.875rem; }
        .ml-orphans {
            margin: 0 1rem 1rem;
            padding: 0.75rem;
            font-size: 0.75rem;
            color: #64748b;
            background: #f8fafc;
            border-radius: 0.5rem;
        }
        .ml-replace-hint { font-size: 0.78rem; color: #64748b; margin: 0 0 0.5rem; }
        .ml-uploading { font-size: 0.78rem; color: #16a34a; }
        @media (max-width: 960px) {
            .ml-library { grid-template-columns: 1fr; }
            .ml-details { position: static; max-height: none; }
            .ml-filter-field.is-wide { grid-column: span 1; }
        }
    </style>

    <section class="ml-card">
        <div class="ml-filters">
            <div class="ml-filters-row">
                <div class="ml-filter-field is-wide">
                    <span class="ml-filter-label">Search</span>
                    <input type="search" placeholder="File names…" wire:model.live.debounce.300ms="search" aria-label="Search file names">
                </div>
                <div class="ml-filter-field">
                    <span class="ml-filter-label">Type</span>
                    <select wire:model.live="type" @disabled($imagesOnly) aria-label="File type">
                        <option value="">All types</option>
                        <option value="image">Images</option>
                        @unless($imagesOnly)
                            <option value="pdf">PDFs</option>
                        @endunless
                    </select>
                </div>
                <div class="ml-filter-field">
                    <span class="ml-filter-label">Collection</span>
                    <select wire:model.live="group" aria-label="Collection">
                        <option value="">All collections</option>
                        <option value="pages">Pages</option>
                        <option value="blogs">Blogs</option>
                        <option value="website">Website</option>
                        <option value="content">Content blocks</option>
                        <option value="library">Library</option>
                    </select>
                </div>
                <div class="ml-filter-field">
                    <span class="ml-filter-label">Usage</span>
                    <select wire:model.live="usage" aria-label="Usage">
                        <option value="">Any usage</option>
                        <option value="used">Used</option>
                        <option value="unused">Unused</option>
                        <option value="orphaned">Orphaned</option>
                    </select>
                </div>
                <div class="ml-filter-field">
                    <span class="ml-filter-label">Folder</span>
                    <select wire:model.live="folderId" aria-label="Folder">
                        <option value="">All folders</option>
                        @foreach ($folders as $folder)
                            <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        @if ($assets->isEmpty())
            <p class="ml-empty">No files match this view.</p>
        @else
            <div class="ml-grid">
                @foreach ($assets as $asset)
                    <button type="button" wire:click="select({{ $asset->id }})" class="ml-tile {{ $selected && $selected->id === $asset->id ? 'is-selected' : '' }}">
                        <span class="ml-thumb">
                            @if ($asset->previewUrl())
                                <img src="{{ $asset->previewUrl() }}" alt="">
                            @else
                                <span class="ml-ext">{{ $asset->extensionLabel() }}</span>
                            @endif
                            @if ($selected && $selected->id === $asset->id)
                                <span class="ml-check">✓</span>
                            @endif
                        </span>
                        <p class="ml-name" title="{{ $asset->original_name }}">{{ $asset->original_name }}</p>
                        <p class="ml-meta"><span>{{ $asset->humanSize() }}</span><span>{{ $asset->extensionLabel() }}</span></p>
                    </button>
                @endforeach
            </div>
        @endif

        <div class="ml-footer">
            <span>Showing {{ $from }}–{{ $to }} of {{ $total }}</span>
            <label>
                Per page
                <select wire:model.live="perPage">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </label>
            <div class="ml-pages">
                <button type="button" wire:click="previousPage" @disabled($assets->currentPage() <= 1)>‹</button>
                @for ($i = 1; $i <= $last; $i++)
                    @if ($i === 1 || $i === $last || abs($i - $assets->currentPage()) < 2)
                        <button type="button" wire:click="goToPage({{ $i }})" class="{{ $i === $assets->currentPage() ? 'is-current' : '' }}">{{ $i }}</button>
                    @endif
                @endfor
                <button type="button" wire:click="nextPage" @disabled($assets->currentPage() >= $last)>›</button>
            </div>
        </div>

        @if ($orphanPaths !== [])
            <div class="ml-orphans">
                <strong>Unreferenced content-block files</strong>
                <ul>
                    @foreach ($orphanPaths as $path)
                        <li>{{ $path }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>

    <aside class="ml-details">
        <div class="ml-details-header">
            <h3>File details</h3>
        </div>
        <div class="ml-details-panel">
            @if (! $selected)
                <p class="ml-empty" style="padding:1.5rem 0;">Select a file to preview it.</p>
            @else
                <div class="ml-section">
                    <p class="ml-section-title">Preview</p>
                    <div class="ml-preview">
                        @if ($selected->isImage())
                            <img src="{{ $selected->publicUrl() }}" alt="{{ $selected->original_name }}">
                        @else
                            <span class="ml-ext">{{ $selected->extensionLabel() }}</span>
                        @endif
                    </div>
                </div>

                <div class="ml-section">
                    <p class="ml-section-title">File info</p>
                    <p class="ml-v"><strong>{{ $selected->original_name }}</strong></p>
                    <p class="ml-k">Size</p>
                    <p class="ml-v">{{ $selected->humanSize() }}</p>
                    <p class="ml-k">Type</p>
                    <p class="ml-v">{{ $selected->mime_type }}</p>
                    @if ($selected->width && $selected->height)
                        <p class="ml-k">Dimensions</p>
                        <p class="ml-v">{{ $selected->width }} × {{ $selected->height }}</p>
                    @endif
                    <p class="ml-k">Public URL</p>
                    <div class="ml-url-wrap">
                        <p class="ml-v" id="ml-public-url-{{ $selected->id }}">{{ $selected->publicUrl() }}</p>
                        <button type="button" class="ml-copy" data-copy-target="ml-public-url-{{ $selected->id }}">Copy</button>
                    </div>
                    <p class="ml-k">Uploaded</p>
                    <p class="ml-v">{{ $selected->created_at?->diffForHumans() }} · {{ $selected->uploader?->name ?? 'Unknown' }}</p>
                </div>

                <div class="ml-section">
                    <p class="ml-section-title">Usage</p>
                    @if ($usageLinks === [])
                        <p class="ml-v ml-muted">Not used yet.</p>
                    @else
                        @foreach ($usageLinks as $link)
                            <p class="ml-v">
                                <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                                @if ($link['published'])
                                    <span class="ml-warn">Published</span>
                                @endif
                            </p>
                        @endforeach
                    @endif
                </div>

                @if ($picker)
                    <div class="ml-section">
                        <button type="button" class="ml-use" wire:click="useSelected">Use this file</button>
                        @error('selectedId') <p class="ml-error">{{ $message }}</p> @enderror
                    </div>
                @else
                    <div class="ml-section">
                        <p class="ml-section-title">Actions</p>
                        <p class="ml-replace-hint">Replace keeps the same public URL when the extension matches.</p>
                        <div class="ml-actions">
                            <input type="file" wire:model="replacement" accept="{{ $acceptTypes }}" aria-label="Replacement file">
                            <span class="ml-uploading" wire:loading wire:target="replacement">Uploading file…</span>
                            <div class="ml-actions-row">
                                <button
                                    type="button"
                                    class="ml-primary"
                                    wire:click="replaceSelected"
                                    wire:loading.attr="disabled"
                                    wire:target="replacement, replaceSelected"
                                    @disabled(! $replacement)
                                >
                                    Replace file
                                </button>
                            </div>
                        </div>
                        @error('replacement') <p class="ml-error">{{ $message }}</p> @enderror
                        @error('delete') <p class="ml-error">{{ $message }}</p> @enderror
                        @if ($blockReason)
                            <p class="ml-warn" style="display:block;margin-top:0.5rem;">{{ $blockReason }}</p>
                        @else
                            <button type="button" class="ml-danger" wire:click="deleteSelected" wire:confirm="Delete this file? Draft references will be removed.">Delete file</button>
                        @endif
                    </div>
                @endif
            @endif
        </div>
    </aside>

    <script>
        document.addEventListener('click', function (event) {
            const button = event.target.closest('.ml-copy');
            if (!button) {
                return;
            }
            const targetId = button.getAttribute('data-copy-target');
            const node = targetId ? document.getElementById(targetId) : null;
            if (!node) {
                return;
            }
            const text = node.textContent.trim();
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function () {
                    button.textContent = 'Copied';
                    setTimeout(function () { button.textContent = 'Copy'; }, 1500);
                });
            }
        });
    </script>
</div>