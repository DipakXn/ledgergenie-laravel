<?php

echo "Favicon setting test:" . PHP_EOL;
echo "setting('favicon'): " . (setting('favicon') ?: 'EMPTY') . PHP_EOL;
echo "setting('favicon_url'): " . (setting('favicon_url') ?: 'EMPTY') . PHP_EOL;
echo "setting('favicon_url', asset('favicon.ico')): " . setting('favicon_url', asset('favicon.ico')) . PHP_EOL;
