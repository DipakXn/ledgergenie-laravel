<div>
    <livewire:media-library-browser
        :picker="true"
        :images-only="true"
        :collection="$collection"
        :state-path="$statePath"
        :wire:key="$statePath ? 'library-path-'.md5($statePath) : 'library-collection-'.$collection"
    />
</div>
