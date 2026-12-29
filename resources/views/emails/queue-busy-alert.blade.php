<p>The scheduled <code>queue:monitor</code> check reported a busy queue on {{ config('app.name') }}.</p>

<ul>
    <li><strong>Connection:</strong> {{ $connectionName }}</li>
    <li><strong>Queue:</strong> {{ $queueName }}</li>
    <li><strong>Ready jobs:</strong> {{ $size }}</li>
    <li><strong>Threshold:</strong> {{ $threshold }}</li>
    <li><strong>Environment:</strong> {{ app()->environment() }}</li>
</ul>

<p>Inspect the queue monitor in the admin panel or run <code>php artisan queue:failed</code> on the server.</p>