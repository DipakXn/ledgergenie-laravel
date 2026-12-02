@php
    $total = $assets->total();
    $from = $total === 0 ? 0 : (($assets->currentPage() - 1) * $assets->perPage()) + 1;
    $to = $total === 0 ? 0 : $from + $assets->count() - 1;
    $last = max(1, $assets->lastPage());
@endphp

<div class="ml-library">
    <style>
        .ml-library { display: grid; grid-template-columns: minmax(0, 1fr) 320px; gap: 1rem; align-items: start; }
        .ml-card, .ml-details { background: #fff; border: 1px solid rgba(15, 23, 42, 0.08); border-radius: 1rem; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04); }
        .ml-toolbar { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; justify-content: flex-end; padding: 1rem 1rem 0; }
        .ml-toolbar input, .ml-toolbar select, .ml-folder input { border: 1px solid #d6d3d1; border-radius: 0.7rem; padding: 0.45rem 0.7rem; font-size: 0.875rem; background: #fff; }
        .ml-search { min-width: 220px; }
        .ml-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(148px, 1fr)); gap: 0.85rem; padding: 1rem; }
        .ml-tile { text-align: left; border: 1px solid transparent; background: transparent; border-radius: 0.9rem; padding: 0.35rem; cursor: pointer; }
        .ml-tile.is-selected { border-color: #16a34a; box-shadow: 0 0 0 1px #16a34a; }
        .ml-thumb { position: relative; aspect-ratio: 1.15; border-radius: 0.75rem; overflow: hidden; background: #f8fafc; display: grid; place-items: center; }
        .ml-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .ml-ext { font-size: 0.8rem; font-weight: 700; color: #64748b; }
        .ml-check { position: absolute; top: 0.4rem; right: 0.4rem; width: 1.25rem; height: 1.25rem; border-radius: 999px; background: #16a34a; color: #fff; display: grid; place-items: center; font-size: 0.75rem; }
        .ml-name { margin: 0.45rem 0 0; font-size: 0.78rem; font-weight: 600; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .ml-meta { display: flex; justify-content: space-between; gap: 0.5rem; color: #64748b; font-size: 0.72rem; margin-top: 0.15rem; }
        .ml-footer { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; justify-content: space-between; padding: 0.85rem 1rem 1rem; color: #64748b; font-size: 0.8rem; }
        .ml-pages { display: flex; gap: 0.35rem; align-items: center; }
        .ml-pages button, .ml-use, .ml-danger, .ml-quiet { border: 0; border-radius: 0.6rem; padding: 0.4rem 0.7rem; cursor: pointer; }
        .ml-pages button { background: #f8fafc; color: #0f172a; }
        .ml-pages button.is-current { background: #16a34a; color: #fff; }
        .ml-details { padding: 1rem; }
        .ml-details h3 { margin: 0 0 0.75rem; font-size: 0.95rem; }
        .ml-preview { border-radius: 0.75rem; overflow: hidden; background: #0f172a; min-height: 140px; display: grid; place-items: center; margin-bottom: 0.8rem; }
        .ml-preview img { width: 100%; max-height: 220px; object-fit: contain; background: #fff; }
        .ml-k { color: #64748b; font-size: 0.75rem; margin: 0.65rem 0 0.15rem; }
        .ml-v { font-size: 0.85rem; word-break: break-word; }
        .ml-v a { color: #2e2e80; }
        .ml-warn { color: #b45309; font-size: 0.8rem; }
        .ml-error { color: #be123c; font-size: 0.8rem; }
        .ml-use { background: #16a34a; color: #fff; width: 100%; margin-top: 0.8rem; }
        .ml-danger { background: #fff1f2; color: #be123c; }
        .ml-quiet { background: #f1f5f9; color: #0f172a; }
        .ml-folder, .ml-actions { display: flex; gap: 0.4rem; align-items: center; margin-top: 0.7rem; flex-wrap: wrap; }
        .ml-empty { padding: 2rem 1rem; color: #64748b; text-align: center; }
        .ml-orphans { margin-top: 0.8rem; font-size: 0.75rem; color: #64748b; }
        @media (max-width: 960px) { .ml-library { grid-template-columns: 1fr; } }
    </style>

    <section class="ml-card">
        <div class="ml-toolbar">
            <input class="ml-search" type="search" placeholder="Search file names" wire:model.live.debounce.300ms="search">
            <select wire:model.live="type" @disabled($imagesOnly)>
                <option value="">All types</option>
                <option value="image">Images</option>
                @unless($imagesOnly)
                    <option value="pdf">PDFs</option>
                @endunless
            </select>
            <select wire:model.live="group">
                <option value="">All collections</option>
                <option value="pages">Pages</option>
                <option value="blogs">Blogs</option>
                <option value="website">Website</option>
                <option value="content">Content blocks</option>
                <option value="library">Library</option>
            </select>
            <select wire:model.live="usage">
                <option value="">Any usage</option>
                <option value="used">Used</option>
                <option value="unused">Unused</option>
                <option value="orphaned">Orphaned</option>
            </select>
            <select wire:model.live="folderId">
                <option value="">All folders</option>
                @foreach ($folders as $folder)
                    <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                @endforeach
            </select>
        </div>

        @if (! $picker)
            <form class="ml-folder" style="padding: 0.75rem 1rem 0;" wire:submit="createFolder">
                <input type="text" placeholder="New folder" wire:model="newFolderName" maxlength="80">
                <button class="ml-quiet" type="submit">Add folder</button>
                @error('newFolderName') <span class="ml-error">{{ $message }}</span> @enderror
            </form>
        @endif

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
            <span>Showing {{ $from }} to {{ $to }} of {{ $total }} results</span>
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
        <h3>Details</h3>
        @if (! $selected)
            <p class="ml-empty">Select a file to preview it.</p>
        @else
            <div class="ml-preview">
                @if ($selected->previewUrl())
                    <img src="{{ $selected->previewUrl() }}" alt="">
                @else
                    <span class="ml-ext" style="color:#fff;">{{ $selected->extensionLabel() }}</span>
                @endif
            </div>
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
            <p class="ml-v">{{ $selected->publicUrl() }}</p>
            <p class="ml-k">Uploaded</p>
            <p class="ml-v">{{ $selected->created_at?->diffForHumans() }} · {{ $selected->uploader?->name ?? 'Unknown' }}</p>
            <p class="ml-k">Usage</p>
            @if ($usageLinks === [])
                <p class="ml-v">Not used yet.</p>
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

            @if ($picker)
                <button type="button" class="ml-use" wire:click="useSelected">Use this file</button>
                @error('selectedId') <p class="ml-error">{{ $message }}</p> @enderror
            @else
                <form class="ml-actions" wire:submit="assignFolder">
                    <select wire:model="assignFolderId">
                        <option value="">No folder</option>
                        @foreach ($folders as $folder)
                            <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                        @endforeach
                    </select>
                    <button class="ml-quiet" type="submit">Move</button>
                </form>
                <p class="ml-k">Replace file</p>
                <p class="ml-v">Keeps the same public URL when the extension matches.</p>
                <form class="ml-actions" wire:submit="replaceSelected">
                    <input type="file" wire:model="replacement">
                    <button class="ml-quiet" type="submit">Replace</button>
                </form>
                @error('replacement') <p class="ml-error">{{ $message }}</p> @enderror
                @error('delete') <p class="ml-error">{{ $message }}</p> @enderror
                @if ($blockReason)
                    <p class="ml-warn">{{ $blockReason }}</p>
                @else
                    <button type="button" class="ml-danger" style="margin-top:0.8rem;" wire:click="deleteSelected" wire:confirm="Delete this file? Draft references will be removed.">Delete</button>
                @endif
            @endif
        @endif
    </aside>
</div>
